<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    // Status pesanan yang itemnya masih boleh diubah kasir
    private const STATUS_BISA_DIEDIT = ['menunggu_validasi', 'menunggu_pembayaran'];

    // Halaman antrean: GET /kasir
    public function index()
    {
        // Antrean 1: transfer yang menunggu dicek buktinya
        $pesanans = Pesanan::with('details.menu')->where('status', 'menunggu_validasi')->get();

        // Antrean 2: tunai yang belum bayar
        $tunais = Pesanan::with('details.menu')->where('metode_bayar', 'tunai')
            ->where('status', 'menunggu_pembayaran')
            ->get();

        return view('kasir.index', [
            'pesanans' => $pesanans,
            'tunais' => $tunais,
        ]);
    }

    // Halaman riwayat: GET /kasir/riwayat?tanggal=..&cari=..
    public function riwayat(Request $request){
    $status = match ($request->status) {
        'selesai' => 'selesai',
        'batal', 'ditolak' => 'batal',
        default => 'diproses',
    };
    
    // Tanggal kosong = tampilkan semua tanggal.
    $tanggal = $request->filled('tanggal') ? $request->tanggal : null;

    $query = Pesanan::with('details.menu', 'kasir')
        ->where('status', $status);

    if ($status !== 'diproses' && $tanggal) {
        $query->whereDate('created_at', $tanggal);
    }

    if ($request->filled('cari')) {
        $query->where(function ($q) use ($request) {
            $q->where('kode_unik', 'like', '%' . $request->cari . '%')
                ->orWhere('nama_pelanggan', 'like', '%' . $request->cari . '%');
        });
    }

    // Diproses: yang paling lama menunggu di atas (seperti antrean dapur)
    // Selesai/Ditolak: yang terakhir diubah di atas
    $pesanans = $status === 'diproses'
        ? $query->oldest()->get()
        : $query->latest('updated_at')->get();

    return view('kasir.riwayat', compact('pesanans', 'tanggal', 'status'));
}

    // Bukti transfer benar: PATCH /kasir/{pesanan}/konfirmasi
    public function konfirmasi(Pesanan $pesanan){
        return $this->prosesValidasi($pesanan, 'diproses', 'dikonfirmasi');
    }

    // Bukti transfer salah: PATCH /kasir/{pesanan}/tolak
    public function tolak(Pesanan $pesanan){
        // Bukti salah: pesanan dibatalkan & tercatat di riwayat, pelanggan pesan ulang
        // (belum ada fitur upload ulang bukti transfer di sisi pelanggan)
        return $this->prosesValidasi($pesanan, 'batal', 'ditolak');
    }

    // Halaman edit: GET /kasir/{pesanan}/edit?kategori=..
    public function edit(Request $request, Pesanan $pesanan){
        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (!$this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        // Tab kategori: kalau ada ?kategori=, tampilkan menu kategori itu saja
        if ($request->kategori) {
            $menus = Menu::where('category_id', $request->kategori)->get();
        } else {
            $menus = Menu::all();
        }

        $categories = Category::all();

        // Jumlah tiap menu di pesanan ini, contoh: [menu_id 2 => qty 1]
        $jumlah = $pesanan->details->pluck('qty', 'menu_id');

        // Hitung ringkasan
        $totalItem = $pesanan->details->sum('subtotal');
        $pajak = $this->pajak($totalItem);
        
        // $kodeTransfer = $this->kodeTransfer($pesanan);
        $totalBaru = $pesanan->total_tagihan;
        $dibayar = $pesanan->total_dibayar; // null = belum bayar (tunai)

        $selisih = null;
        if ($dibayar !== null) {
            $selisih = $dibayar - $totalBaru;
        }

        return view('kasir.edit', [
            'pesanan' => $pesanan,
            'menus' => $menus,
            'categories' => $categories,
            'jumlah' => $jumlah,
            'totalItem' => $totalItem,
            'pajak' => $pajak,
            'totalBaru' => $totalBaru,
            'dibayar' => $dibayar,
            'selisih' => $selisih,
        ]);
    }

    // Kurangi qty: PATCH /kasir/{pesanan}/item/{detail}
    public function kurangItem(Pesanan $pesanan, DetailPesanan $detail)
    {
        // Pengaman: item harus milik pesanan ini
        if ($detail->pesanan_id != $pesanan->id) {
            abort(404);
        }

        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (!$this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        // Ambil kode transfer SEBELUM item diubah
        // $kodeTransfer = $this->kodeTransfer($pesanan);

        if ($detail->qty > 1) {
            // Masih lebih dari 1: kurangi satu
            $this->ubahQty($detail, $detail->qty - 1);
        } else {
            // Tinggal 1: hapus barisnya
            $detail->delete();
        }

        $this->hitungUlang($pesanan);

        return back();
    }

    // Tambah 1 porsi: POST /kasir/{pesanan}/item
    public function tambahItem(Request $request, Pesanan $pesanan)
    {
        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (!$this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $menu = Menu::find($request->menu_id);

        if (!$menu->is_available) {
            return back()->with('pesan', 'Menu sedang tidak tersedia.');
        }

        // // Ambil kode transfer SEBELUM item diubah
        // $kodeTransfer = $this->kodeTransfer($pesanan);

        // Sudah ada di pesanan? Cari barisnya
        $detail = $pesanan->details()->where('menu_id', $menu->id)->first();

        if ($detail) {
            // Sudah ada: qty +1, pakai harga lama
            $this->ubahQty($detail, $detail->qty + 1);
        } else {
            // Belum ada: buat baris baru qty 1
            $pesanan->details()->create([
                'menu_id' => $menu->id,
                'qty' => 1,
                'harga_satuan' => $menu->harga,
                'subtotal' => $menu->harga,
            ]);
        }

        $this->hitungUlang($pesanan);

        return back();
    }

    // Terima uang tunai: PATCH /kasir/{pesanan}/bayar-tunai
    public function bayarTunai(Request $request, Pesanan $pesanan){

        // Pengaman: hanya pesanan tunai yang belum bayar
        if ($pesanan->metode_bayar != 'tunai' || $pesanan->status != 'menunggu_pembayaran') {
            return redirect('/kasir')->with('pesan', 'Pesanan ini tidak bisa dibayar tunai.');
        }

        $request->validate([
            'uang_diterima' => 'required|integer|min:' . $pesanan->total_tagihan,
        ], [
            'uang_diterima.min' => 'Uang diterima kurang dari total tagihan.',
        ]);

        $kembalian = $request->uang_diterima - $pesanan->total_tagihan;

        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->where('metode_bayar', 'tunai')
            ->where('status', 'menunggu_pembayaran')
            ->update([
                'total_dibayar' => $pesanan->total_tagihan,
                'status' => 'diproses',
                'kasir_id' => Auth::id(),
            ]);

        if ($updated === 0) {
            return redirect('/kasir')->with(
                'error',
                'Pesanan sudah dibayar atau diproses oleh kasir lain.'
            );
        }

        return redirect('/kasir')->with('pesan',
            'Pesanan ' . $pesanan->kode_unik . ' lunas. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    // Pelanggan tunai pergi sebelum membayar: PATCH /kasir/{pesanan}/tolak-tunai
    public function tolakTunai(Pesanan $pesanan)
    {
        // Hanya pesanan tunai yang belum dibayar
        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->where('metode_bayar', 'tunai')
            ->where('status', 'menunggu_pembayaran')
            ->update([
                'status' => 'batal',
                'kasir_id' => Auth::id(), // tercatat siapa yang menolak
            ]);

        if ($updated === 0) {
            return back()->with('error', 'Pesanan ini sudah dibayar atau diproses kasir lain.');
        }

        return redirect()->route('kasir.index')
            ->with('pesan', 'Pesanan ' . $pesanan->kode_unik . ' ditolak.');
    }

    // Batalkan validasi yang tidak sengaja: PATCH /kasir/{pesanan}/undo
    public function undo(Pesanan $pesanan){
        
        // Status sebelum divalidasi: tunai = belum bayar, transfer = menunggu dicek
        $statusAwal = $pesanan->metode_bayar == 'tunai' ? 'menunggu_pembayaran' : 'menunggu_validasi';

        // Hanya pesanan diproses/batal. Yang sudah selesai tidak bisa di-undo
        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->whereIn('status', ['diproses', 'batal'])
            ->update([
                'status' => $statusAwal,
                'total_dibayar' => null,
                'kasir_id' => null,
            ]);

        if ($updated === 0) {
            return back()->with('error', 'Pesanan ini tidak bisa di-undo.');
        }

        return redirect()->route('kasir.index')
            ->with('pesan', 'Pesanan ' . $pesanan->kode_unik . ' dikembalikan ke antrean.');
    }

    // ==========================================
    // PRIVATE HELPER FUNCTIONS
    // ==========================================

    // Validasi penanganan bukti transfer bank / non-tunai
    private function prosesValidasi(Pesanan $pesanan, string $statusBaru, string $kata)
    {
        if ($pesanan->status != 'menunggu_validasi') {
            return redirect('/kasir')->with('error', 'Status pesanan tidak valid untuk aksi ini.');
        }

        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->where('status', 'menunggu_validasi')
            ->update([
                'status' => $statusBaru,
                'kasir_id' => Auth::id(),
            ]);

        if ($updated === 0) {
            return redirect('/kasir')->with('error', 'Pesanan gagal diperbarui, mungkin telah diubah kasir lain.');
        }

        return redirect('/kasir')->with('pesan', 'Pesanan ' . $pesanan->kode_unik . ' berhasil ' . $kata . '.');
    }

    // Cek apakah status pesanan saat ini masuk ke dalam daftar yang diizinkan untuk diedit
    private function bisaDiedit(Pesanan $pesanan): bool
    {
        return in_array($pesanan->status, self::STATUS_BISA_DIEDIT);
    }

    // Mendapatkan kode/angka transfer unik (misal 3 digit terakhir dari total tagihan asal) jika diperlukan
    // private function kodeTransfer(Pesanan $pesanan)
    // {
    //     // Tunai tidak punya kode transfer
    //     if ($pesanan->metode_bayar != 'non-tunai') {
    //         return 0;
    //     }

    //     // Rumus checkout: total tagihan = total item + pajak + kode transfer
    //     // Jadi: kode transfer = total tagihan - total item - pajak
    //     $totalItem = $pesanan->details->sum('subtotal');

    //     // max(0, ..): pesanan lama (sebelum ada pajak) bisa menghasilkan angka minus
    //     return max(0, $pesanan->total_tagihan - $totalItem - $this->pajak($totalItem));
    // }

    // Pajak 10%, rumus yang sama dengan CheckoutController
    private function pajak($totalItem)
    {
        return (int) round($totalItem * 0.10);
    }

    // Memperbarui kuantitas dan kalkulasi subtotal dari baris item detail pesanan
    private function ubahQty(DetailPesanan $detail, int $qty)
    {
        $detail->update([
            'qty' => $qty,
            'subtotal' => $detail->harga_satuan * $qty,
        ]);
    }

    // Fungsi hitung ulang total_tagihan pada pesanan utama setelah terjadi perubahan item
    private function hitungUlang(Pesanan $pesanan)
    {
        // Segarkan data details terbaru dari database
        $pesanan->load('details');
        
        $totalItem = $pesanan->details->sum('subtotal');
        
        // Total baru = total item + pajak 10%
        $pesanan->update([
            'total_tagihan' => $totalItem + $this->pajak($totalItem)
        ]);
    }

    // Tandai pesanan selesai: PATCH /kasir/{pesanan}/selesai
    public function selesai(Pesanan $pesanan)
    {
        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->where('status', 'diproses') // pengaman: hanya dari diproses
            ->update([
                'status' => 'selesai',
                'kasir_id' => Auth::id(),
            ]);

        if ($updated === 0) {
            return back()->with('error', 'Pesanan ini tidak sedang diproses.');
        }

        return back()->with('pesan', 'Pesanan ' . $pesanan->kode_unik . ' selesai.');
    }
}