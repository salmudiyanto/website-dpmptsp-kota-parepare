<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\NewsArticle;

class NewsController extends Controller
{
    const FOLDER_GAMBAR = 'berita';

    public function index(Request $request)
    {
        $articles = NewsArticle::dapatDilihatOleh($request->user())->orderBy('published_at', 'desc')->paginate(15);
        return view('admin.news.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.news.form', ['article' => new NewsArticle()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'nullable|string|max:200|unique:news_articles,slug',
            'kategori' => ['required', Rule::in(NewsArticle::KATEGORI)],
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ], $this->pesan());

        $this->pastikanKontenTidakKosong($validated['konten']);
        $validated['konten'] = NewsArticle::rapikanSpasi($validated['konten']);

        $validated['gambar'] = GambarUnggah::simpan($request->file('gambar'), self::FOLDER_GAMBAR);
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['judul']);
        // Penulis diisi otomatis dengan nama user yang login
        $validated['penulis'] = optional($request->user())->name ?: 'Humas DPMPTSP';
        $validated['published_at'] = ($validated['published_at'] ?? null) ?: now();
        $validated['is_featured'] = $request->has('is_featured');

        // If featured, optionally unfeature others
        if ($validated['is_featured']) {
            NewsArticle::where('is_featured', 1)->update(['is_featured' => 0]);
        }

        $berita = NewsArticle::create($validated);
        // Sampul yang diunggah menjadi gambar pertama; gambar tambahan diunggah di halaman ubah
        $berita->gambarBerita()->create(['gambar' => $validated['gambar'], 'urutan' => 1]);

        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil diterbitkan.');
    }

    public function edit(Request $request, NewsArticle $news)
    {
        abort_unless($news->bolehDikelolaOleh($request->user()), 403);

        $gambarBerita = $news->daftarGambar();

        return view('admin.news.form', ['article' => $news, 'gambarBerita' => $gambarBerita]);
    }

    public function update(Request $request, NewsArticle $news)
    {
        abort_unless($news->bolehDikelolaOleh($request->user()), 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'required|string|max:200|unique:news_articles,slug,' . $news->id,
            // Kategori lama di luar daftar tetap boleh dipertahankan saat ubah
            'kategori' => ['required', Rule::in(array_merge(NewsArticle::KATEGORI, [$news->kategori]))],
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ], $this->pesan());

        $this->pastikanKontenTidakKosong($validated['konten']);
        $validated['konten'] = NewsArticle::rapikanSpasi($validated['konten']);

        $validated['is_featured'] = $request->has('is_featured');
        if ($validated['is_featured']) {
            NewsArticle::where('id', '!=', $news->id)->where('is_featured', 1)->update(['is_featured' => 0]);
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil diperbarui.');
    }

    public function destroy(Request $request, NewsArticle $news)
    {
        abort_unless($news->bolehDikelolaOleh($request->user()), 403);

        // Semua file gambar berita ikut dihapus (barisnya terhapus otomatis bersama berita)
        foreach ($news->gambarBerita()->pluck('gambar') as $path) {
            GambarUnggah::hapus($path, self::FOLDER_GAMBAR);
        }
        GambarUnggah::hapus($news->gambar, self::FOLDER_GAMBAR);
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil dihapus.');
    }

    private function pesan()
    {
        return [
            'gambar.required' => 'Gambar sampul wajib diunggah.',
            'gambar.image' => 'File sampul harus berupa gambar.',
            'gambar.mimes' => 'Gambar sampul harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar sampul gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ];
    }

    /** Editor kosong biasanya menghasilkan "<p><br></p>"; anggap itu sebagai konten kosong */
    private function pastikanKontenTidakKosong($konten)
    {
        $teks = trim(str_replace("\xC2\xA0", ' ', html_entity_decode(strip_tags($konten))));
        if ($teks === '') {
            throw ValidationException::withMessages(['konten' => 'Isi konten berita tidak boleh kosong.']);
        }
    }
}
