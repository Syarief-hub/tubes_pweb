<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_pelanggan',
        'no_meja',
        'kode_unik',
        'metode_bayar',
        'bukti_transfer',
        'total_tagihan',
        'total_dibayar',
        'status',
    ];

    // Satu pesanan punya banyak item detail pesanan
    public function details(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }
}
