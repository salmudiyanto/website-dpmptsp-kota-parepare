<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Gallery;

class GalleryController extends Controller
{
    const FOLDER_GAMBAR = 'galeri';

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
            'kategori' => ['required', Rule::in(Gallery::KATEGORI)],
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ], $this->pesan());

        $validated['gambar'] = GambarUnggah::simpan($request->file('gambar'), self::FOLDER_GAMBAR);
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
            // Kategori lama di luar daftar tetap boleh dipertahankan saat ubah
            'kategori' => ['required', Rule::in(array_merge(Gallery::KATEGORI, [$gallery->kategori]))],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ], $this->pesan());

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = GambarUnggah::simpan($request->file('gambar'), self::FOLDER_GAMBAR);
            GambarUnggah::hapus($gallery->gambar, self::FOLDER_GAMBAR);
        } else {
            unset($validated['gambar']);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto dokumentasi galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        GambarUnggah::hapus($gallery->gambar, self::FOLDER_GAMBAR);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto dokumentasi galeri berhasil dihapus.');
    }

    private function pesan()
    {
        return [
            'gambar.required' => 'Foto wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
            'gambar.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
