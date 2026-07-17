<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function produk()
    {
        $produk = Produk::all();

        return view(
            'produk_publik',
            compact('produk')
        );
    }
}
