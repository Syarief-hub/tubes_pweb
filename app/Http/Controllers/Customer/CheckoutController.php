<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        // 1. Mengambil keranjang dari Session
        $cart = session()->get('cart', []);

        // Memeriksa apakah ada konfirmasi checkout
        $confirmation = session('checkout_confirmation');
        if ($confirmation) {
            return view('customer.checkout');
        }

        // Memeriksa apakah keranjang kosong
        if (empty($cart)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Keranjang masih kosong.');
        }

        // 2. Mengambil ID menu dari Session
        $menuIds = array_keys($cart);

        // 3. Mengambil data menu terbaru dari database
        $menus = Menu::whereIn('id', $menuIds)->get();

        // Memeriksa apakah ada menu yang sudah dihapus didatabase
        $foundIds = $menus->pluck('id')
            ->map(fn($id) => (string) $id)
            ->all();

        $missingIds = array_diff(
            array_map('strval', $menuIds),
            $foundIds
        );

        if (!empty($missingIds)) {
            foreach ($missingIds as $id) {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Ada menu yang sudah tidak tersedia. Periksa kembali keranjang.');
        }

        // 4. Memeriksa ketersediaan menu
        if ($menus->contains(fn($menu) => !$menu->is_available)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Ada menu yang sudah habis. Periksa kembali keranjang.');
        }

        // 5. Menghitung subtotal setiap menu
        $cartItems = $menus
            ->map(function ($menu) use ($cart) {

                $menu->qty = (int) ($cart[$menu->id]['qty'] ?? 0);

                $menu->subtotal = $menu->harga * $menu->qty;

                return $menu;
            })
            ->filter(fn($menu) => $menu->qty > 0)
            ->values();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Keranjang tidak memiliki item yang valid.');
        }

        // 6. Menghitung total item dan subtotal
        $totalItems = $cartItems->sum('qty');
        $totalPrice = $cartItems->sum('subtotal');

        // 7. Menghitung pajak
        $pajak = (int) round($totalPrice * 0.10);

        // 8. Menghitung total pembayaran
        $grandTotal = $totalPrice + $pajak;

        // 10. Membuat kode nominal transfer jika belum tersedia
        if (!session()->has('kode_nominal_transfer')) {

            session()->put(
                'kode_nominal_transfer',
                random_int(100, 999)
            );
        }

        // Mengambil kode nominal dari Session
        $kodeNominalTransfer = (int) session('kode_nominal_transfer');

        // Menghitung total transfer
        $totalTransfer = $grandTotal + $kodeNominalTransfer;

        // 9. Mengambil data Session lainnya
        $noMeja = session('no_meja');
        $cartNote = session('cart_note', '');

        // 12. Memastikan nomor meja tersedia
        if (blank($noMeja)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Nomor meja tidak ditemukan. Silakan akses melalui QR Code meja.');
        }

        // 10. Mengirim data ke View Checkout
        return view('customer.checkout', compact(
            'cartItems',
            'totalItems',
            'totalPrice',
            'pajak',
            'grandTotal',
            'kodeNominalTransfer',
            'totalTransfer',
            'noMeja',
            'cartNote'
        ));
    }


    public function store(Request $request)
    {
        // 1. Validasi data pelanggan dan pembayaran
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'metode_bayar' => ['required', 'in:tunai,non-tunai'],
            'bukti_transfer' => [
                'required_if:metode_bayar,non-tunai',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        // 2. Mengambil data dari Session
        $cart = session()->get('cart', []);
        $noMeja = session('no_meja');
        $cartNote = session('cart_note');

        // Memastikan keranjang tidak kosong
        if (empty($cart)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Memastikan nomor meja tersedia
        if (blank($noMeja)) {
            return redirect()
                ->route('customer.cart')
                ->with('error', 'Nomor meja tidak ditemukan.');
        }

        // 3. Memastikan kode nominal tersedia untuk non-tunai
        $kodeNominalTransfer = 0;

        if ($validated['metode_bayar'] === 'non-tunai') {

            $kodeNominalTransfer = (int) session('kode_nominal_transfer', 0);

            if (
                $kodeNominalTransfer < 100 ||
                $kodeNominalTransfer > 999
            ) {
                return redirect()
                    ->route('customer.checkout')
                    ->with('error', 'Kode nominal transfer tidak tersedia. Silakan periksa kembali tagihan.');
            }
        }

        // Membersihkan catatan
        $cartNote = is_string($cartNote)
            ? trim($cartNote)
            : null;

        $cartNote = $cartNote === '' ? null : $cartNote;

        // Menyiapkan path bukti transfer
        $buktiTransferPath = null;

        try {
            // 4. Mengunggah bukti transfer jika non-tunai
            if ($validated['metode_bayar'] === 'non-tunai') {

                $buktiTransferPath = $request
                    ->file('bukti_transfer')
                    ->store('bukti-transfer', 'public');

                if (!$buktiTransferPath) {
                    throw new \RuntimeException(
                        'Gagal menyimpan bukti transfer.'
                    );
                }
            }

            // 5. Menyimpan pesanan dan detail pesanan
            // dalam satu database transaction
            $pesanan = DB::transaction(function () use (
                $cart,
                $noMeja,
                $cartNote,
                $validated,
                $kodeNominalTransfer,
                $buktiTransferPath
            ) {

                // Mengambil ID menu
                $menuIds = array_map('intval', array_keys($cart));

                // Mengambil dan mengunci menu dari database
                $menus = Menu::whereIn('id', $menuIds)
                    ->get()
                    ->keyBy('id');

                $totalPrice = 0;
                $totalItems = 0;
                $detailItems = [];

                // Memeriksa setiap menu dalam keranjang
                foreach ($cart as $menuId => $cartItem) {

                    if (!is_array($cartItem)) {
                        throw ValidationException::withMessages([
                            'cart' => 'Data keranjang tidak valid.',
                        ]);
                    }

                    $menu = $menus->get((int) $menuId);

                    // Memastikan menu masih tersedia di database
                    if (!$menu) {
                        throw ValidationException::withMessages([
                            'cart' => 'Ada menu yang sudah tidak ditemukan.',
                        ]);
                    }

                    // Mengambil dan memvalidasi jumlah
                    $qty = filter_var(
                        $cartItem['qty'] ?? null,
                        FILTER_VALIDATE_INT
                    );

                    if ($qty === false || $qty < 1) {
                        throw ValidationException::withMessages([
                            'cart' => 'Jumlah menu tidak valid.',
                        ]);
                    }

                    // Memeriksa ketersediaan menu
                    if (!$menu->is_available) {
                        throw ValidationException::withMessages([
                            'cart' => "Menu {$menu->nama_menu} sedang habis.",
                        ]);
                    }

                    // Mengambil harga terbaru dari database
                    $harga = (int) $menu->harga;

                    $subtotal = $harga * $qty;

                    $totalPrice += $subtotal;
                    $totalItems += $qty;

                    // Menyiapkan data detail pesanan
                    $detailItems[] = [
                        'menu_id' => $menu->id,
                        'qty' => $qty,
                        'harga_satuan' => $harga,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($totalItems < 1 || $totalPrice < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Tidak ada menu yang valid untuk dipesan.',
                    ]);
                }

                // Menghitung pajak
                $tax = (int) round($totalPrice * 0.10);

                // Total tagihan dasar
                $grandTotal = $totalPrice + $tax;

                // Menambahkan kode nominal khusus non-tunai
                $totalTagihan = $grandTotal;

                if ($validated['metode_bayar'] === 'non-tunai') {
                    $totalTagihan += $kodeNominalTransfer;
                }

                // Membuat kode unik pesanan
                $kodeUnik = $this->generateKodeUnik();

                // Menentukan status awal
                $status = $validated['metode_bayar'] === 'tunai'
                    ? 'menunggu_pembayaran'
                    : 'menunggu_validasi';

                // Membuat pesanan utama
                $pesanan = Pesanan::create([
                    'nama_pelanggan' => $validated['nama_pelanggan'],
                    'no_meja' => (string) $noMeja,
                    'kode_unik' => $kodeUnik,
                    'metode_bayar' => $validated['metode_bayar'],
                    'catatan_dapur' => $cartNote,
                    'bukti_transfer' => $buktiTransferPath,
                    'total_tagihan' => $totalTagihan,
                    'total_dibayar' => null,
                    'status' => $status,
                ]);

                // Menyimpan seluruh detail menu
                foreach ($detailItems as $detail) {
                    $pesanan->detailPesanans()->create($detail);
                }

                return $pesanan;
            });
        } catch (ValidationException $e) {

            // Menghapus file jika transaksi database gagal
            if ($buktiTransferPath) {
                Storage::disk('public')->delete($buktiTransferPath);
            }

            throw $e;
        } catch (Throwable $e) {

            // Membersihkan file jika terjadi kegagalan
            if ($buktiTransferPath) {
                Storage::disk('public')->delete($buktiTransferPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Pesanan gagal disimpan. Silakan coba kembali.');
        }


        // FITUR BARU
        // Menyimpan ID pesanan ke riwayat session
        $orderIds = session()->get('customer_order_ids', []);

        if (!is_array($orderIds)) {
            $orderIds = [];
        }

        $orderIds[] = $pesanan->id;

        session()->put(
            'customer_order_ids',
            array_values(array_unique($orderIds))
        );

        // Riwayat berlaku 12 jam sejak pesanan terakhir
        session()->put(
            'history_exp',
            now()->addHours(12)->timestamp
        );

        

        // 6. Membersihkan Session setelah transaksi berhasil
        session()->forget([
            'cart',
            'cart_note',
            'kode_nominal_transfer',
        ]);

        // 7. Mengarahkan pelanggan ke modal konfirmasi
        return redirect()
            ->route('customer.checkout')
            ->with('checkout_confirmation', [
                'kode_unik' => $pesanan->kode_unik,
                'nama_pelanggan' => $pesanan->nama_pelanggan,
                'no_meja' => $pesanan->no_meja,
                'total_tagihan' => $pesanan->total_tagihan,
                'metode_bayar' => $pesanan->metode_bayar,
                'status' => $pesanan->status,
                'waktu_pesanan' => $pesanan->created_at->format('d/m/Y H:i'),
            ]);
    }

    // Membuat kode unik pesanan
    private function generateKodeUnik(): string
    {
        do {
            $kode = 'RQR-' . Str::upper(Str::random(8));
        } while (
            Pesanan::where('kode_unik', $kode)->exists()
        );

        return $kode;
    }
}
