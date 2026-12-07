<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu foto atau video di dalam album galeri */
class GalleryMedia extends Model
{
    const FOTO = 'foto';
    const VIDEO = 'video';

    protected $table = 'gallery_media';

    protected $fillable = [
        'gallery_id',
        'jenis',
        'berkas',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function album()
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }

    /** Alamat file; URL http(s) lama dikembalikan apa adanya */
    public function getUrlAttribute()
    {
        $berkas = trim((string) $this->berkas);
        if ($berkas === '') {
            return null;
        }

        if (strpos($berkas, 'http://') === 0 || strpos($berkas, 'https://') === 0) {
            return $berkas;
        }

        return asset(ltrim($berkas, '/'));
    }

    /** Nama folder di public/uploads untuk jenis media ini */
    public function folder()
    {
        return $this->jenis === self::VIDEO ? Gallery::FOLDER_VIDEO : Gallery::FOLDER_FOTO;
    }
}
