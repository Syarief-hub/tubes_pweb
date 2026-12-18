<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Semua route kasir dijaga middleware auth + role:kasir
        $this->actingAs(User::factory()->create(['role' => 'kasir']));
    }

    // Item 18000 + pajak 10% 1800 = 19800
    private function buatPesanan(string $metode = 'non-tunai'): Pesanan
    {
        $kategori = Category::create(['nama_kategori' => 'Minuman']);
        $menu = $kategori->menus()->create(['nama_menu' => 'Kopi Susu', 'harga' => 18000]);
        $tunai = $metode === 'tunai';

        $pesanan = Pesanan::create([
            'nama_pelanggan' => 'Budi',
            'no_meja' => '3',
            'kode_unik' => 'T-001',
            'metode_bayar' => $metode,
            'bukti_transfer' => $tunai ? null : 'bukti_transfer/contoh.jpg',
            'total_tagihan' => 19800,
            'total_dibayar' => null,
            'status' => $tunai ? 'menunggu_pembayaran' : 'menunggu_validasi',
        ]);

        $pesanan->details()->create([
            'menu_id' => $menu->id,
            'qty' => 1,
            'harga_satuan' => 18000,
            'subtotal' => 18000,
        ]);

        return $pesanan;
    }

    public function test_selain_kasir_ditolak_403(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get('/kasir')->assertForbidden();
    }

    public function test_index_menampilkan_pesanan_menunggu_validasi(): void
    {
        $this->buatPesanan();

        $this->get('/kasir')
            ->assertOk()
            ->assertSee('T-001')
            ->assertSee('Budi');
    }

    public function test_index_tidak_menampilkan_pesanan_diproses(): void
    {
        $this->buatPesanan()->update(['status' => 'diproses']);

        $this->get('/kasir')
            ->assertOk()
            ->assertDontSee('T-001');
    }

    public function test_konfirmasi_ubah_status_ke_diproses(): void
    {
        $pesanan = $this->buatPesanan();

        $this->patch("/kasir/{$pesanan->id}/konfirmasi")
            ->assertRedirect('/kasir');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'diproses']);
    }

    public function test_tolak_ubah_status_ke_batal(): void
    {
        $pesanan = $this->buatPesanan();

        $this->patch("/kasir/{$pesanan->id}/tolak")
            ->assertRedirect('/kasir');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'batal']);
    }

    public function test_konfirmasi_gagal_jika_status_bukan_menunggu_validasi(): void
    {
        $pesanan = $this->buatPesanan();
        $pesanan->update(['status' => 'diproses']);

        $this->patch("/kasir/{$pesanan->id}/konfirmasi")
            ->assertRedirect('/kasir')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'diproses']);
    }

    public function test_kurang_item_terakhir_menghapus_baris(): void
    {
        $pesanan = $this->buatPesanan();
        $detail = $pesanan->details->first();

        $this->patch("/kasir/{$pesanan->id}/item/{$detail->id}")
            ->assertRedirect();

        // Item habis: 0 + pajak 0
        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'total_tagihan' => 0]);
        $this->assertDatabaseMissing('detail_pesanans', ['id' => $detail->id]);
    }

    public function test_tambah_item_naikkan_total(): void
    {
        $pesanan = $this->buatPesanan();
        $menu2 = Category::first()->menus()->create(['nama_menu' => 'Americano', 'harga' => 15000]);

        $this->post("/kasir/{$pesanan->id}/item", ['menu_id' => $menu2->id])
            ->assertRedirect();

        // (18000 + 15000) + pajak 3300
        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'total_tagihan' => 36300]);
        $this->assertDatabaseHas('detail_pesanans', [
            'pesanan_id' => $pesanan->id,
            'menu_id' => $menu2->id,
            'qty' => 1,
            'subtotal' => 15000,
        ]);
    }

    public function test_bayar_tunai_lunas_dan_hitung_kembalian(): void
    {
        $pesanan = $this->buatPesanan('tunai');

        $this->patch("/kasir/{$pesanan->id}/bayar-tunai", ['uang_diterima' => 20000])
            ->assertRedirect('/kasir')
            ->assertSessionHas('pesan', 'Pesanan T-001 lunas. Kembalian: Rp 200');

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id,
            'status' => 'diproses',
            'total_dibayar' => 19800,
        ]);
    }

    public function test_bayar_tunai_ditolak_jika_uang_kurang(): void
    {
        $pesanan = $this->buatPesanan('tunai');

        $this->patch("/kasir/{$pesanan->id}/bayar-tunai", ['uang_diterima' => 10000])
            ->assertSessionHasErrors('uang_diterima');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'menunggu_pembayaran']);
    }

    public function test_undo_transfer_kembali_ke_antrean(): void
    {
        $pesanan = $this->buatPesanan();
        $pesanan->update(['status' => 'diproses']);

        $this->patch("/kasir/{$pesanan->id}/undo")->assertRedirect('/kasir');

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id, 'status' => 'menunggu_validasi', 'kasir_id' => null,
        ]);
    }

    public function test_undo_tunai_menghapus_pembayaran(): void
    {
        $pesanan = $this->buatPesanan('tunai');
        $pesanan->update(['status' => 'diproses', 'total_dibayar' => 19800]);

        $this->patch("/kasir/{$pesanan->id}/undo");

        $this->assertDatabaseHas('pesanans', [
            'id' => $pesanan->id, 'status' => 'menunggu_pembayaran', 'total_dibayar' => null,
        ]);
    }

    public function test_undo_ditolak_jika_sudah_selesai(): void
    {
        $pesanan = $this->buatPesanan();
        $pesanan->update(['status' => 'selesai']);

        $this->patch("/kasir/{$pesanan->id}/undo")->assertSessionHas('error');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'selesai']);
    }

    public function test_riwayat_kolom_aksi_hanya_di_tab_yang_punya_aksi(): void
    {
        $this->buatPesanan()->update(['status' => 'batal']);

        $this->get('/kasir/riwayat?status=batal')->assertOk()->assertSee('Aksi')->assertSee('Batalkan');
        $this->get('/kasir/riwayat?status=selesai')->assertOk()->assertDontSee('Aksi');
    }

    public function test_tolak_tunai_saat_pelanggan_pergi(): void
    {
        $pesanan = $this->buatPesanan('tunai');

        // Tombol Tolak ada di modal validasi tunai (form-nya terpisah dari form bayar)
        $this->get('/kasir')->assertOk()->assertSee("id=\"tolak-tunai-{$pesanan->id}\"", false);

        $this->patch("/kasir/{$pesanan->id}/tolak-tunai")->assertRedirect('/kasir');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'batal']);
    }

    public function test_tolak_tunai_gagal_jika_sudah_dibayar(): void
    {
        $pesanan = $this->buatPesanan('tunai');
        $pesanan->update(['status' => 'diproses']);

        $this->patch("/kasir/{$pesanan->id}/tolak-tunai")->assertSessionHas('error');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'diproses']);
    }

    public function test_tolak_tunai_bisa_dibatalkan_kembali_ke_antrean(): void
    {
        $pesanan = $this->buatPesanan('tunai');
        $this->patch("/kasir/{$pesanan->id}/tolak-tunai");

        $this->patch("/kasir/{$pesanan->id}/undo")->assertRedirect('/kasir');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'menunggu_pembayaran']);
    }
}
