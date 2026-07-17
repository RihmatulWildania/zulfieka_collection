<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\VarianProduk;

class VarianProdukController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil keyword pencarian dan bersihkan dari spasi berlebih
        $search = trim($request->input('search'));

        // 2. Siapkan query dengan Eager Loading relasi produk
        $query = VarianProduk::with('produk');

        // 3. Logika Filter Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                // Pencarian pada nama_produk melalui relasi
                $q->whereHas('produk', function ($qProduk) use ($search) {
                    $qProduk->where('nama_produk', 'like', "%{$search}%");
                })
                // Atau pencarian pada kolom-kolom di tabel varian_produk
                ->orWhere('sku', 'like', "%{$search}%")
                ->orWhere('ukuran', 'like', "%{$search}%")
                ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        // 4. Lakukan paginate dan ikat query string (termasuk 'search') agar pagination tidak reset
        $varians = $query->latest()
                         ->paginate(10)
                         ->withQueryString();

        return view('admin.varian_produk', compact('varians'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();

        return view('admin.varian_produk_create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'ukuran'    => 'required|string|max:50',
            'warna'     => 'required|string|max:50',
            'sku'       => 'required|string|max:100|unique:varian_produks,sku',
            'stok'      => 'required|integer|min:0'
        ]);

        VarianProduk::create([
            'produk_id' => $request->produk_id,
            'ukuran'    => $request->ukuran,
            'warna'     => $request->warna,
            'sku'       => $request->sku,
            'stok'      => $request->stok
        ]);

        return redirect()->route('varian-produk.index')
            ->with('success', 'Varian berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $varian = VarianProduk::findOrFail($id);
        $produk = Produk::orderBy('nama_produk')->get();

        return view('admin.varian_produk_edit', compact('varian', 'produk'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'ukuran'    => 'required|string|max:50',
            'warna'     => 'required|string|max:50',
            'sku'       => 'required|string|max:100|unique:varian_produks,sku,' . $id,
            'stok'      => 'required|integer|min:0'
        ]);

        $varian = VarianProduk::findOrFail($id);

        $varian->update([
            'produk_id' => $request->produk_id,
            'ukuran'    => $request->ukuran,
            'warna'     => $request->warna,
            'sku'       => $request->sku,
            'stok'      => $request->stok
        ]);

        return redirect()->route('varian-produk.index')
            ->with('success', 'Varian berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $varian = VarianProduk::findOrFail($id);

        // Validasi jika varian sudah dipakai di transaksi
        if ($varian->barangMasuk()->exists() || $varian->barangKeluar()->exists()) {
            return redirect()->route('varian-produk.index')
                ->with('error', 'Varian tidak dapat dihapus karena sudah memiliki transaksi.');
        }

        $varian->delete();

        return redirect()->route('varian-produk.index')
            ->with('success', 'Varian berhasil dihapus.');
    }
}