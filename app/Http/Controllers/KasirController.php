<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class KasirController extends Controller{

    // Status pesanan yang itemnya masih boleh diubah kasir.
    // Kalau alurmu mengizinkan edit saat 'diproses', tambahkan di sini.
    private const STATUS_BISA_DIEDIT = ['menunggu_validasi', 'menunggu_pembayaran'];

    // Halaman antrean: GET /kasir
    public function index(){

        // Antrean 1: transfer yang menunggu dicek buktinya
        // with(): sekalian ambil item + menunya, untuk ditampilkan di modal validasi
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
    public function konfirmasi(Pesanan $pesanan){
        return $this->prosesValidasi($pesanan, 'diproses', 'dikonfirmasi');
    }

    // Bukti transfer salah: PATCH /kasir/{pesanan}/tolak
    public function tolak(Pesanan $pesanan){
        // Pelanggan harus upload bukti ulang
        return $this->prosesValidasi($pesanan, 'menunggu_pembayaran', 'ditolak');
    }

    // Halaman edit: GET /kasir/{pesanan}/edit?kategori=..
    public function edit(Request $request, Pesanan $pesanan){
        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (! $this->bisaDiedit($pesanan)) {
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
        // Dipakai untuk badge "×1" di kartu menu
        $jumlah = $pesanan->details->pluck('qty', 'menu_id');

        // Hitung ringkasan
        $totalItem = $pesanan->details->sum('subtotal');
        $kodeTransfer = $this->kodeTransfer($pesanan);
        // total_tagihan selalu diperbarui oleh hitungUlang(), jadi tidak perlu dihitung lagi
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
    public function kurangItem(Pesanan $pesanan, DetailPesanan $detail){
        // Pengaman: item harus milik pesanan ini
        if ($detail->pesanan_id != $pesanan->id) {
            abort(404);
        }

        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (! $this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        // Ambil kode transfer SEBELUM item diubah (lihat kodeTransfer())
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

    // Tambah 1 porsi: POST /kasir/{pesanan}/item
    public function tambahItem(Request $request, Pesanan $pesanan){
        // Pengaman: pesanan yang sudah diproses/selesai tidak bisa diubah
        if (! $this->bisaDiedit($pesanan)) {
            return redirect('/kasir')->with('pesan', 'Pesanan ini sudah tidak bisa diubah.');
        }

        $request->validate([
            'menu_id' => 'required|exists:menus,id',
        ]);

        $menu = Menu::find($request->menu_id);

        if (! $menu->is_available) {
            return back()->with('pesan', 'Menu sedang tidak tersedia.');
        }

        // Ambil kode transfer SEBELUM item diubah (lihat kodeTransfer())
        $kodeTransfer = $this->kodeTransfer($pesanan);

        // Sudah ada di pesanan? Cari barisnya
        $detail = $pesanan->details()->where('menu_id', $menu->id)->first();

        if ($detail) {
            // Sudah ada: qty +1, pakai harga lama
            $this->ubahQty($detail, $detail->qty + 1);
        } else {
            // Belum ada: buat baris baru qty 1, harga dari tabel menus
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
    public function bayarTunai(Request $request, Pesanan $pesanan){
        // Pengaman: hanya pesanan tunai yang belum bayar
        if ($pesanan->metode_bayar != 'tunai' || $pesanan->status != 'menunggu_pembayaran') {
            return redirect('/kasir')->with('pesan', 'Pesanan ini tidak bisa dibayar tunai.');
        }

        // Uang minimal sebesar total tagihan
        $request->validate([
            'uang_diterima' => 'required|integer|min:' . $pesanan->total_tagihan,
        ], [
            'uang_diterima.min' => 'Uang diterima kurang dari total tagihan.',
        ]);

        $kembalian = $request->uang_diterima - $pesanan->total_tagihan;

        // Lunas: dibayar = tagihan, lanjut ke dapur
        $pesanan->update([
            'total_dibayar' => $pesanan->total_tagihan,
            'status' => 'diproses',
        ]);

        return redirect('/kasir')->with('pesan',
            'Pesanan ' . $pesanan->kode_unik . ' lunas. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
    }

    // Konfirmasi & tolak bukti transfer: alurnya sama,
    // yang beda hanya status tujuan dan kata di pesannya
    private function prosesValidasi(Pesanan $pesanan, string $statusBaru, string $kata){
        // Pengaman: hanya pesanan yang menunggu validasi
        if ($pesanan->status != 'menunggu_validasi') {
            return redirect('/kasir')->with('pesan', 'Pesanan tidak bisa ' . $kata . '.');
        }

        $pesanan->update(['status' => $statusBaru]);

        return redirect('/kasir')->with('pesan', 'Pesanan ' . $pesanan->kode_unik . ' ' . $kata . '.');
    }

    // Apakah item pesanan ini masih boleh diubah?
    private function bisaDiedit(Pesanan $pesanan){
        return in_array($pesanan->status, self::STATUS_BISA_DIEDIT);
    }

    // Ubah qty satu item, subtotal ikut dihitung dari harga lama
    private function ubahQty(DetailPesanan $detail, int $qty){
        $detail->update([
            'qty' => $qty,
            'subtotal' => $detail->harga_satuan * $qty,
        ]);
    }

    // 3 digit kode transfer: hanya non-tunai. Tunai = 0.
    // Kode = total_tagihan - jumlah subtotal item. Cara ini tetap benar
    // walau harga menu bukan kelipatan 1.000 (beda dengan total_tagihan % 1000).
    // PENTING: panggil SEBELUM item diubah, karena total_tagihan baru
    // diperbarui belakangan oleh hitungUlang().
    private function kodeTransfer(Pesanan $pesanan){
        if ($pesanan->metode_bayar != 'non-tunai') {
            return 0;
        }

        return (int) ($pesanan->total_tagihan - $pesanan->details()->sum('subtotal'));
    }

    // Total tagihan = jumlah subtotal semua item + kode transfer
    private function hitungUlang(Pesanan $pesanan, int $kodeTransfer){
        $totalItem = $pesanan->details()->sum('subtotal');

        $pesanan->update(['total_tagihan' => $totalItem + $kodeTransfer]);
    }
}