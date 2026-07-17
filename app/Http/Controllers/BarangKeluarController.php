<?php

namespace App\Http\Controllers;

use App\Models\VarianProduk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $varians = VarianProduk::with('produk')->get();

        return view(
            'admin.barang_keluar',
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

        if ($varian->stok < $request->jumlah) {
            return back()->with(
                'error',
                'Stok tidak mencukupi.'
            );
        }

        BarangKeluar::create([
            'varian_produk_id' => $request->varian_produk_id,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
        ]);

        $varian->decrement('stok', $request->jumlah);

        return redirect()
            ->route('barang-keluar.index')
            ->with(
                'success',
                'Barang keluar berhasil ditambahkan.'
            );
    }

    public function riwayat(Request $request)
    {
        $data = BarangKeluar::with([
            'varianProduk.produk'
        ]);

        if ($request->filled('tanggal')) {
            $data->whereDate(
                'tanggal',
                $request->tanggal
            );
        }

        $data = $data
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.riwayat_barang_keluar',
            compact('data')
        );
    }
}