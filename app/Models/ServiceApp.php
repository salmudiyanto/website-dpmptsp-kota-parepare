<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceApp extends Model
{
    use HasFactory;

    /**
     * Pilihan kategori aplikasi layanan (dipakai form admin, validasi, dan filter halaman publik).
     */
    const KATEGORI = [
        'Perizinan',
        'Investasi',
        'Pengaduan',
        'Konsultasi',
    ];

    /**
     * Pilihan lencana (badge) aplikasi layanan.
     */
    const BADGE = [
        'Wajib Usaha',
        'Non-Berusaha',
        'Izin Daerah',
        'Tata Bangunan',
        'Katalog Investasi',
        'Pengaduan Resmi',
        'Bantuan Langsung',
    ];

    protected $fillable = [
        'nama',
        'pengelola',
        'kategori',
        'badge',
        'deskripsi',
        'gambar',
        'url',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    protected $appends = [
        'gambar_url',
    ];

    public function getGambarUrlAttribute()
    {
        $gambar = $this->gambar;
        if (empty($gambar)) {
            return asset('images/aplikasi/oss-rba.svg');
        }

        if (strpos($gambar, 'http://') === 0 || strpos($gambar, 'https://') === 0) {
            return $gambar;
        }

        $v = $this->updated_at ? $this->updated_at->timestamp : time();
        return asset(ltrim($gambar, '/')) . '?v=' . $v;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }
}

