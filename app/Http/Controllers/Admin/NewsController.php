<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\NewsArticle;

class NewsController extends Controller
{
    public function index()
    {
        $articles = NewsArticle::orderBy('published_at', 'desc')->paginate(15);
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
            'kategori' => 'required|string|max:50',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:100',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['judul']);
        $validated['penulis'] = ($validated['penulis'] ?? null) ?: 'Humas DPMPTSP';
        $validated['published_at'] = ($validated['published_at'] ?? null) ?: now();
        $validated['is_featured'] = $request->has('is_featured');

        // If featured, optionally unfeature others
        if ($validated['is_featured']) {
            NewsArticle::where('is_featured', 1)->update(['is_featured' => 0]);
        }

        NewsArticle::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil diterbitkan.');
    }

    public function edit(NewsArticle $news)
    {
        return view('admin.news.form', ['article' => $news]);
    }

    public function update(Request $request, NewsArticle $news)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'required|string|max:200|unique:news_articles,slug,' . $news->id,
            'kategori' => 'required|string|max:50',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'required|string|max:255',
            'penulis' => 'nullable|string|max:100',
            'published_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ]);

        $validated['is_featured'] = $request->has('is_featured');
        if ($validated['is_featured']) {
            NewsArticle::where('id', '!=', $news->id)->where('is_featured', 1)->update(['is_featured' => 0]);
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil diperbarui.');
    }

    public function destroy(NewsArticle $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'Warta berita berhasil dihapus.');
    }
}

