<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    // Kolom yang boleh diisi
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
        'kasir_id',
    ];

    /**
     * Satu pesanan punya banyak detail item pesanan.
     */
    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'pesanan_id');
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}
