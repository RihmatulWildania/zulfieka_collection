<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('user.home');
    }

    public function produk(Request $request)
    {
        $produk = Produk::with([
            'kategori',
            'varians'
        ]);

        if ($request->filled('search')) {
            $produk->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('ukuran')) {
            $produk->whereHas('varians', function ($query) use ($request) {
                $query->where('ukuran', $request->ukuran);
            });
        }

        if ($request->filled('warna')) {
            $produk->whereHas('varians', function ($query) use ($request) {
                $query->where('warna', $request->warna);
            });
        }

        $produk = $produk->latest()->get();

        return view(
            'user.produk_public',
            compact('produk')
        );
    }

    public function detailProduk($id)
    {
        $produk = Produk::with([
            'kategori',
            'varians'
        ])->findOrFail($id);

        return view(
            'user.detail_produk',
            compact('produk')
        );
    }
}