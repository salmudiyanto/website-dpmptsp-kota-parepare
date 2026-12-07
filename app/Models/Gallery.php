<?php

namespace App\Models;

use App\Models\Concerns\DimilikiPembuat;
use App\Models\Concerns\MemilikiGambarUnggahan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Album galeri dokumentasi: berisi beberapa foto dan video (tabel gallery_media).
 * Foto urutan pertama adalah sampul dan path-nya disalin ke kolom "gambar".
 */
class Gallery extends Model
{
    use HasFactory, MemilikiGambarUnggahan, DimilikiPembuat;

    /** Pilihan kategori di form admin (dropdown) */
    const KATEGORI = ['Pelayanan', 'Pendampingan', 'Kegiatan', 'Teknis'];

    /** Batas isi per album */
    const MAKS_FOTO = 20;
    const MAKS_VIDEO = 3;

    /** Ukuran maksimal video dalam KB (50 MB) dan panjang maksimal caption */
    const MAKS_VIDEO_KB = 51200;
    const MAKS_CAPTION = 5000;

    /** Folder di public/uploads */
    const FOLDER_FOTO = 'galeri';
    const FOLDER_VIDEO = 'galeri-video';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'caption',
        'gambar',
        'tanggal_kegiatan',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'tanggal_kegiatan' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        // Slug otomatis dari judul bila belum diisi
        static::creating(function (Gallery $album) {
            if (trim((string) $album->slug) === '') {
                $album->slug = self::buatSlugUnik($album->judul);
            }
        });
    }

    /**
     * Buat slug dari judul yang belum dipakai album lain.
     *
     * @param  string  $judul
     * @param  int|null  $kecualiId  id album yang sedang diubah (boleh memakai slugnya sendiri)
     * @return string
     */
    public static function buatSlugUnik($judul, $kecualiId = null)
    {
        $dasar = substr(Str::slug((string) $judul), 0, 180);
        if ($dasar === '') {
            $dasar = 'album';
        }

        $slug = $dasar;
        $no = 2;
        while (self::slugDipakai($slug, $kecualiId)) {
            $slug = $dasar . '-' . $no;
            $no++;
        }

        return $slug;
    }

    private static function slugDipakai($slug, $kecualiId)
    {
        $query = self::where('slug', $slug);
        if ($kecualiId !== null) {
            $query->where('id', '!=', $kecualiId);
        }

        return $query->exists();
    }

    /** Urutan album: kolom urutan, lalu kegiatan terbaru */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc')->orderBy('tanggal_kegiatan', 'desc')->orderBy('id', 'desc');
    }

    // Relasi tanpa urutan agar bisa dipakai withCount(); gunakan fotoUrut()/videoUrut() untuk daftar terurut
    public function media()
    {
        return $this->hasMany(GalleryMedia::class, 'gallery_id');
    }

    public function fotoMedia()
    {
        return $this->media()->where('jenis', GalleryMedia::FOTO);
    }

    public function videoMedia()
    {
        return $this->media()->where('jenis', GalleryMedia::VIDEO);
    }

    public function fotoUrut()
    {
        return $this->fotoMedia()->orderBy('urutan')->orderBy('id');
    }

    public function videoUrut()
    {
        return $this->videoMedia()->orderBy('urutan')->orderBy('id');
    }

    /**
     * Daftar foto album. Album yang punya kolom gambar tetapi belum punya baris foto
     * (mis. dibuat seeder atau perintah lama) otomatis dibuatkan foto pertamanya.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function daftarFoto()
    {
        $foto = $this->fotoUrut()->get();

        if ($foto->isEmpty() && trim((string) $this->gambar) !== '') {
            $this->media()->create(['jenis' => GalleryMedia::FOTO, 'berkas' => $this->gambar, 'urutan' => 1]);
            $foto = $this->fotoUrut()->get();
        }

        return $foto;
    }

    /** Rapikan nomor urut foto (1, 2, 3, ...) lalu salin path foto pertama ke kolom gambar (sampul) */
    public function rapikanDanSinkronkanSampul()
    {
        $no = 1;
        foreach ($this->fotoUrut()->get() as $foto) {
            if ((int) $foto->urutan !== $no) {
                $foto->update(['urutan' => $no]);
            }
            $no++;
        }

        $no = 1;
        foreach ($this->videoUrut()->get() as $video) {
            if ((int) $video->urutan !== $no) {
                $video->update(['urutan' => $no]);
            }
            $no++;
        }

        $pertama = $this->fotoUrut()->first();
        if ($pertama && $this->gambar !== $pertama->berkas) {
            $this->forceFill(['gambar' => $pertama->berkas])->save();
        }
    }

    /**
     * Caption dipecah per paragraf (dipisah baris kosong). Hasilnya teks biasa; tampilkan dengan e().
     *
     * @return array
     */
    public function paragrafCaption()
    {
        $teks = trim(str_replace("\r\n", "\n", (string) $this->caption));
        if ($teks === '') {
            return [];
        }

        $hasil = [];
        foreach (preg_split('/\n{2,}/', $teks) as $p) {
            if (trim($p) !== '') {
                $hasil[] = trim($p);
            }
        }

        return $hasil;
    }

    /** Ringkasan caption untuk meta description */
    public function ringkasCaption($maks = 160)
    {
        $teks = trim(preg_replace('/\s+/', ' ', (string) $this->caption));

        return $teks === '' ? $this->judul : Str::limit($teks, $maks);
    }
}
