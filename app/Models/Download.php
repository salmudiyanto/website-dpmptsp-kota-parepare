<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'kategori',
        'nomor_regulasi',
        'tipe_file',
        'ukuran_file',
        'file_path',
        'unduh_count',
        'tanggal_publikasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'unduh_count' => 'integer',
        'tanggal_publikasi' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('tanggal_publikasi', 'desc');
    }

    public function getTipeAttribute()
    {
        return $this->tipe_file;
    }

    public function getUkuranAttribute()
    {
        return $this->ukuran_file;
    }

    public function getTanggalAttribute()
    {
        return $this->tanggal_publikasi ? $this->tanggal_publikasi->format('d M Y') : '';
    }

    public function getFileUrlAttribute()
    {
        if (empty($this->file_path) || $this->file_path === '#') {
            return '#';
        }
        if (strpos($this->file_path, 'http') === 0) {
            return $this->file_path;
        }
        return asset($this->file_path);
    }
}
