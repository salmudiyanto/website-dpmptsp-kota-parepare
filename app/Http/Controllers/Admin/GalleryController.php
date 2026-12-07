<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryMedia;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Album galeri dokumentasi. Album dibuat dengan satu foto sampul; foto dan video lainnya
 * dikelola di halaman ubah lewat GalleryMediaController.
 */
class GalleryController extends Controller
{
    const FOLDER_GAMBAR = Gallery::FOLDER_FOTO;

    public function index(Request $request)
    {
        $galleries = Gallery::dapatDilihatOleh($request->user())
            ->withCount(['fotoMedia', 'videoMedia'])
            ->orderBy('urutan', 'asc')
            ->get();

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
            'slug' => $this->aturanSlug(),
            'kategori' => ['required', Rule::in(Gallery::KATEGORI)],
            'caption' => 'nullable|string|max:' . Gallery::MAKS_CAPTION,
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ], $this->pesan());

        $validated['gambar'] = GambarUnggah::simpan($request->file('gambar'), self::FOLDER_GAMBAR);
        $validated['user_id'] = $request->user()->id;
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;
        // Slug kosong diisi otomatis dari judul oleh model
        $validated['slug'] = ($validated['slug'] ?? null) ?: null;

        $album = Gallery::create($validated);
        // Foto yang diunggah menjadi foto pertama (sampul); foto dan video lain ditambah di halaman ubah
        $album->media()->create(['jenis' => GalleryMedia::FOTO, 'berkas' => $validated['gambar'], 'urutan' => 1]);

        return redirect()->route('admin.galleries.edit', $album->id)
            ->with('success', 'Album berhasil dibuat. Tambahkan foto dan video lainnya di bagian "Isi Album".');
    }

    public function edit(Request $request, Gallery $gallery)
    {
        abort_unless($gallery->bolehDikelolaOleh($request->user()), 403);

        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'fotoAlbum' => $gallery->daftarFoto(),
            'videoAlbum' => $gallery->videoUrut()->get(),
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        abort_unless($gallery->bolehDikelolaOleh($request->user()), 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => $this->aturanSlug($gallery->id),
            // Kategori lama di luar daftar tetap boleh dipertahankan saat ubah
            'kategori' => ['required', Rule::in(array_merge(Gallery::KATEGORI, [$gallery->kategori]))],
            'caption' => 'nullable|string|max:' . Gallery::MAKS_CAPTION,
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer',
        ], $this->pesan());

        // Slug dikosongkan = pertahankan slug lama
        if (empty($validated['slug'])) {
            unset($validated['slug']);
        }
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $gallery->update($validated);

        return redirect()->route('admin.galleries.index')->with('success', 'Album dokumentasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        abort_unless($gallery->bolehDikelolaOleh($request->user()), 403);

        // Semua file foto dan video album ikut dihapus (barisnya terhapus otomatis bersama album)
        foreach ($gallery->media()->get() as $media) {
            GambarUnggah::hapus($media->berkas, $media->folder());
        }
        GambarUnggah::hapus($gallery->gambar, self::FOLDER_GAMBAR);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Album dokumentasi berhasil dihapus.');
    }

    private function aturanSlug($kecualiId = null)
    {
        return [
            'nullable', 'string', 'max:200',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            Rule::unique('galleries', 'slug')->ignore($kecualiId),
        ];
    }

    private function pesan()
    {
        return [
            'slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung (contoh: kegiatan-mpp-2026).',
            'slug.unique' => 'Slug sudah dipakai album lain.',
            'caption.max' => 'Caption maksimal ' . Gallery::MAKS_CAPTION . ' karakter.',
            'gambar.required' => 'Foto sampul wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
            'gambar.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }
}
