<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('urutan', 'asc')->get();
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.form', ['gallery' => new Gallery()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'gambar' => 'required|string|max:255',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        Gallery::create($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto dokumentasi galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', ['gallery' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'gambar' => 'required|string|max:255',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto dokumentasi galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto dokumentasi galeri berhasil dihapus.');
    }
}

