<?php

namespace App\Models;

use App\Models\Concerns\DimilikiPembuat;
use App\Models\Concerns\MemilikiGambarUnggahan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    use HasFactory, MemilikiGambarUnggahan, DimilikiPembuat;

    /** Pilihan kategori di form admin (dropdown) */
    const KATEGORI = ['Pengumuman', 'Bimtek', 'Inovasi Layanan', 'Investasi', 'Berita'];

    protected $fillable = [
        'user_id',
        'slug',
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
        'video',
        'penulis',
        'is_featured',
        'views_count',
        'published_at',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'published_at' => 'datetime',
    ];

    /**
     * Ganti spasi non-breaking (&nbsp;) menjadi spasi biasa. Editor teks bisa menghasilkan &nbsp; di setiap
     * spasi; teks seperti itu tidak bisa turun baris sehingga melebihi lebar layar.
     *
     * @param  string  $html
     * @return string
     */
    public static function rapikanSpasi($html)
    {
        return str_replace(['&nbsp;', " "], ' ', (string) $html);
    }

    /** Ukuran maksimal video per berita, dalam KB (50 MB) */
    const MAKS_VIDEO_KB = 51200;

    /** Alamat video berita (satu video per berita), atau null bila tidak ada */
    public function getVideoUrlAttribute()
    {
        $video = trim((string) $this->video);

        return $video === '' ? null : asset(ltrim($video, '/'));
    }

    /** Jumlah maksimal gambar per berita */
    const MAKS_GAMBAR = 10;

    /** Semua gambar berita, berurutan; gambar pertama adalah sampul */
    public function gambarBerita()
    {
        return $this->hasMany(NewsImage::class, 'news_article_id')->orderBy('urutan')->orderBy('id');
    }

    /**
     * Daftar gambar berita. Berita yang punya kolom gambar tetapi belum punya baris gambar
     * (mis. dibuat seeder atau perintah lama) otomatis dibuatkan gambar pertamanya.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function daftarGambar()
    {
        $gambar = $this->gambarBerita()->get();

        if ($gambar->isEmpty() && trim((string) $this->gambar) !== '') {
            $this->gambarBerita()->create(['gambar' => $this->gambar, 'urutan' => 1]);
            $gambar = $this->gambarBerita()->get();
        }

        return $gambar;
    }

    /** Rapikan nomor urut (1, 2, 3, ...) lalu salin path gambar pertama ke kolom gambar (sampul) */
    public function rapikanDanSinkronkanSampul()
    {
        $no = 1;
        foreach ($this->gambarBerita()->get() as $gambar) {
            if ((int) $gambar->urutan !== $no) {
                $gambar->update(['urutan' => $no]);
            }
            $no++;
        }

        $pertama = $this->gambarBerita()->first();
        if ($pertama && $this->gambar !== $pertama->gambar) {
            $this->forceFill(['gambar' => $pertama->gambar])->save();
        }
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderBy('published_at', 'desc');
    }

    public function scopeFeatured($query)
    {
        return $query->published()->where('is_featured', 1);
    }

    public function getTanggalAttribute()
    {
        return $this->published_at ? $this->published_at->format('d F Y') : '';
    }

    /**
     * Isi berita yang aman ditampilkan sebagai HTML.
     * Hanya tag format dasar yang diizinkan; atribut event (onclick, dll.) dan URL javascript: dibuang.
     * Isi berupa teks biasa (tanpa tag) diubah menjadi paragraf.
     *
     * @return string
     */
    public function kontenAman()
    {
        $konten = self::rapikanSpasi(trim((string) $this->konten));
        if ($konten === '') {
            return '';
        }

        if ($konten === strip_tags($konten)) {
            $paragraf = preg_split('/\r\n\r\n|\n\n|\r\r/', $konten);
            $hasil = '';
            foreach ($paragraf as $p) {
                if (trim($p) !== '') {
                    $hasil .= '<p>' . nl2br(e(trim($p))) . '</p>';
                }
            }
            return $hasil;
        }

        $izin = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><h5><blockquote><a><img><table><thead><tbody><tr><th><td>';
        $html = strip_tags($konten, $izin);
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\']?)\s*(javascript|vbscript|data):[^"\'\s>]*\2/i', '$1="#"', $html);

        return $html;
    }
}
