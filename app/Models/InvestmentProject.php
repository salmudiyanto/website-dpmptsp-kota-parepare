<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'judul',
        'sektor',
        'nilai_investasi',
        'lokasi',
        'status',
        'gambar',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'highlight',
        'skema_kerjasama',
        'file_prospektus',
        'lat',
        'lng',
        'warna_marker',
        'tampil_di_peta',
        'is_featured',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'tampil_di_peta' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
    ];

    protected $appends = [
        'nama',
        'nilai',
        'warna',
    ];

    public function getNamaAttribute()
    {
        return $this->judul;
    }

    public function getNilaiAttribute()
    {
        return $this->nilai_investasi;
    }

    public function getWarnaAttribute()
    {
        return $this->warna_marker;
    }

    public function getDeskripsiAttribute()
    {
        return $this->deskripsi_singkat ?: $this->deskripsi_lengkap;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_active', 1)->where('is_featured', 1)->orderBy('urutan', 'asc');
    }

    public function scopeForMap($query)
    {
        return $query->where('is_active', 1)->where('tampil_di_peta', 1)->whereNotNull('lat')->whereNotNull('lng');
    }
}
