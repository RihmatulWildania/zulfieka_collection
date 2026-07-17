<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'slug',
        'ukuran',
        'warna',
        'stok',
        'harga',
        'gambar_utama',
        'deskripsi',
        'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function varians()
    {
        return $this->hasMany(VarianProduk::class);
    }
}