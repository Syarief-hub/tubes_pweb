<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'nama_pelanggan',
        'no_meja',
        'kode_unik',
        'metode_bayar',
        'catatan_dapur',
        'bukti_transfer',
        'total_tagihan',
        'total_dibayar',
        'status',
    ];

    // One to Many
    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }
}