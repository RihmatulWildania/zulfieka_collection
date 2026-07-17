<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VarianProduk extends Model
{
    protected $fillable = [
        'produk_id',
        'ukuran',
        'warna',
        'sku',
        'stok'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function orderItems()
    {
        return $this->hasMany(
            OrderItem::class
        );
    }
}