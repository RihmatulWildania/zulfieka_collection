<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'session_id',
        'varian_produk_id',
        'qty'
    ];

    public function varianProduk()
    {
        return $this->belongsTo(
            VarianProduk::class
        );
    }
}