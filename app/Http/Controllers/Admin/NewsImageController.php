<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use App\Models\NewsImage;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;

/**
 * Kelola gambar berita (maksimal 10). Setiap request unggah hanya menerima satu file;
 * pengiriman beberapa file dilakukan bergantian oleh browser. Semua respons berupa JSON.
 */
class NewsImageController extends Controller
{
    /** Unggah satu gambar ke urutan terakhir */
    public function store(Request $request, NewsArticle $news)
    {
        $this->pastikanBoleh($request, $news);

        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.required' => 'Pilih satu gambar untuk diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $jumlah = $news->daftarGambar()->count();
        if ($jumlah >= NewsArticle::MAKS_GAMBAR) {
            return response()->json(['message' => 'Maksimal ' . NewsArticle::MAKS_GAMBAR . ' gambar per berita.'], 422);
        }

        $news->gambarBerita()->create([
            'gambar' => GambarUnggah::simpan($request->file('gambar'), NewsController::FOLDER_GAMBAR),
            'urutan' => $jumlah + 1,
        ]);
        $news->rapikanDanSinkronkanSampul();

        return $this->respons($news, 201);
    }

    /** Hapus satu gambar (gambar terakhir tidak boleh dihapus) */
    public function destroy(Request $request, NewsArticle $news, NewsImage $image)
    {
        $this->pastikanBoleh($request, $news);
        $this->pastikanMilikBerita($news, $image);

        if ($news->daftarGambar()->count() <= 1) {
            return response()->json(['message' => 'Berita harus punya minimal satu gambar (sampul).'], 422);
        }

        GambarUnggah::hapus($image->gambar, NewsController::FOLDER_GAMBAR);
        $image->delete();
        $news->rapikanDanSinkronkanSampul();

        return $this->respons($news);
    }

    /** Geser satu gambar: arah "naik" atau "turun" */
    public function pindah(Request $request, NewsArticle $news, NewsImage $image)
    {
        $this->pastikanBoleh($request, $news);
        $this->pastikanMilikBerita($news, $image);

        $arah = $request->validate(['arah' => 'required|in:naik,turun'])['arah'];

        $urutan = $news->daftarGambar()->values();
        $posisi = $urutan->search(function ($item) use ($image) {
            return $item->id === $image->id;
        });
        $tujuan = $arah === 'naik' ? $posisi - 1 : $posisi + 1;

        if ($tujuan >= 0 && $tujuan < $urutan->count()) {
            $a = $urutan[$posisi];
            $b = $urutan[$tujuan];
            $nomorA = $a->urutan;
            $a->update(['urutan' => $b->urutan]);
            $b->update(['urutan' => $nomorA]);
            $news->rapikanDanSinkronkanSampul();
        }

        return $this->respons($news);
    }

    private function pastikanBoleh(Request $request, NewsArticle $news)
    {
        abort_unless($news->bolehDikelolaOleh($request->user()), 403);
    }

    private function pastikanMilikBerita(NewsArticle $news, NewsImage $image)
    {
        abort_unless((int) $image->news_article_id === (int) $news->id, 404);
    }

    private function respons(NewsArticle $news, $status = 200)
    {
        $gambar = $news->fresh()->daftarGambar()->values()->map(function ($item, $i) {
            return [
                'id' => $item->id,
                'url' => $item->gambar_url,
                'urutan' => $i + 1,
                'sampul' => $i === 0,
            ];
        });

        return response()->json([
            'images' => $gambar,
            'jumlah' => $gambar->count(),
            'maks' => NewsArticle::MAKS_GAMBAR,
        ], $status);
    }
}
