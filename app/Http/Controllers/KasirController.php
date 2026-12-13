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

    // Bukti transfer benar: PATCH /kasir/{pesanan}/konfirmasi
    public function konfirmasi(Pesanan $pesanan)
    {
        return $this->prosesValidasi($pesanan, 'diproses', 'dikonfirmasi');
    }

    // Bukti transfer salah: PATCH /kasir/{pesanan}/tolak
    public function tolak(Pesanan $pesanan)
    {
        // Pelanggan harus upload bukti ulang
        return $this->prosesValidasi($pesanan, 'menunggu_pembayaran', 'ditolak');
    }

    // Halaman edit: GET /kasir/{pesanan}/edit?kategori=..
    public function edit(Request $request, Pesanan $pesanan)
    {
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
        $kodeTransfer = $this->kodeTransfer($pesanan);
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
            'kodeTransfer' => $kodeTransfer,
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
        $kodeTransfer = $this->kodeTransfer($pesanan);

        if ($detail->qty > 1) {
            // Masih lebih dari 1: kurangi satu
            $this->ubahQty($detail, $detail->qty - 1);
        } else {
            // Tinggal 1: hapus barisnya
            $detail->delete();
        }

        $this->hitungUlang($pesanan, $kodeTransfer);

        return back();
    }

    public function hapusItem(Pesanan $pesanan, DetailPesanan $detail)
    {
        if ($detail->pesanan_id != $pesanan->id) {
            abort(404);
        }

        if (!$this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        $kodeTransfer = $this->kodeTransfer($pesanan);

        $detail->delete();

        $this->hitungUlang($pesanan, $kodeTransfer);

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

        // Ambil kode transfer SEBELUM item diubah
        $kodeTransfer = $this->kodeTransfer($pesanan);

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

        $this->hitungUlang($pesanan, $kodeTransfer);

        return back();
    }

    // Terima uang tunai: PATCH /kasir/{pesanan}/bayar-tunai
    public function bayarTunai(Request $request, Pesanan $pesanan)
    {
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
    private function kodeTransfer(Pesanan $pesanan)
    {
        return substr((string)$pesanan->total_tagihan, -3);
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
    private function hitungUlang(Pesanan $pesanan, $kodeTransfer)
    {
        // Segarkan data details terbaru dari database
        $pesanan->load('details');
        
        $totalBaru = $pesanan->details->sum('subtotal');
        
        // Sesuaikan kembali total tagihan utama di database
        $pesanan->update([
            'total_tagihan' => $totalBaru
        ]);
    }
}
