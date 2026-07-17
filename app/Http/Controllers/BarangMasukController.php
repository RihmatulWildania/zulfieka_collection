<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\VarianProduk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $varians = VarianProduk::with('produk')->get();

        return view(
            'admin.barang_masuk',
            compact('varians')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'varian_produk_id' => 'required|exists:varian_produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $varian = VarianProduk::findOrFail($request->varian_produk_id);

        BarangMasuk::create([
            'varian_produk_id' => $request->varian_produk_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
        ]);

        $varian->increment('stok', $request->jumlah);

        return redirect()
            ->route('barang-masuk.index')
            ->with(
                'success',
                'Barang masuk berhasil ditambahkan.'
            );
    }

    public function riwayat(Request $request)
    {
        $data = BarangMasuk::with(
            'varianProduk.produk'
        );

        if ($request->filled('tanggal')) {
            $data->whereDate('tanggal', $request->tanggal);
        }

        $data = $data
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.riwayat_barang_masuk',
            compact('data')
        );
    }
}