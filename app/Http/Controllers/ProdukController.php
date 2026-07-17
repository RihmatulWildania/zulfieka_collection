<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::with('kategori');

        if ($request->filled('search')) {
            $produk->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        return view('admin.produk', [
            'produk' => $produk->paginate(10)->withQueryString()
        ]);
    }

    public function create()
    {
        $kategori = Kategori::all();

        return view(
            'admin.produk_create',
            compact('kategori')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_produk' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                ->store('produk', 'public');

        }

        Produk::create([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug(
                $request->nama_produk . '-' . time()
            ),
            'gambar_utama' => $gambar,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'status' => 'aktif'
        ]);

        return redirect()->route('produk.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan.'
            );
    }

    public function edit(int $id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();

        return view(
            'admin.produk_edit',
            compact('produk', 'kategori')
        );
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_produk' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string'
        ]);

        $produk = Produk::findOrFail($id);

        $gambar = $produk->gambar_utama;

        if ($request->hasFile('gambar')) {

            if ($produk->gambar_utama) {

                Storage::disk('public')
                    ->delete($produk->gambar_utama);

            }

            $gambar = $request->file('gambar')
                ->store('produk', 'public');

        }

        $produk->update([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'slug' => Str::slug(
                $request->nama_produk . '-' . $id
            ),
            'gambar_utama' => $gambar,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('produk.index')
            ->with(
                'success',
                'Produk berhasil diperbarui.'
            );
    }
    public function destroy(int $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar_utama) {
            Storage::disk('public')
                ->delete($produk->gambar_utama);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function laporan()
    {
        $produk = Produk::with([
            'kategori',
            'varians'
        ])->get();

        return view(
            'admin.laporan_stok',
            compact('produk')
        );
    }

    public function exportPdf()
    {
        $produk = Produk::with([
            'kategori',
            'varians'
        ])->get();

        $pdf = Pdf::loadView(
            'admin.laporan_pdf',
            compact('produk')
        );

        return $pdf->download(
            'laporan_stok.pdf'
        );
    }
}
