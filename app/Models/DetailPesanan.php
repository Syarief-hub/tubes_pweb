<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanans';

    // Kolom yang boleh diisi
    protected $fillable = [
        'pesanan_id',
        'menu_id',
        'qty',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * Hubungan ke data Pesanan (Banyak item detail dimiliki oleh satu pesanan).
     */
    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    /**
     * Hubungan ke data Menu (Satu item detail merujuk ke satu menu makanan/minuman).
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}
