<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $fillable = [
        'varian_produk_id',
        'jumlah',
        'tanggal'
    ];

    public function varianProduk()
    {
        return $this->belongsTo(
            VarianProduk::class
        );
    }
}