<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::query();

        if ($request->filled('search')) {
            $kategori->where(
                'nama_kategori',
                'like',
                '%' . $request->search . '%'
            );
        }

        $kategori = $kategori
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.kategori',
            compact('kategori')
        );
    }

    public function create()
    {
        return view(
            'admin.kategori_create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    public function edit(int $id)
    {
        $kategori = Kategori::findOrFail($id);

        return view(
            'admin.kategori_edit',
            compact('kategori')
        );
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id
        ]);

        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    public function destroy(int $id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }
}