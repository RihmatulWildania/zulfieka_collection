<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'varian_produk_id',
        'nama_produk',
        'sku',
        'ukuran',
        'warna',
        'qty',
        'harga',
        'subtotal'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(
            Order::class
        );
    }

    public function varianProduk(): BelongsTo
    {
        return $this->belongsTo(
            VarianProduk::class
        );
    }
}