<?php

namespace App\Models;

use App\Models\Concerns\MemilikiGambarUnggahan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory, MemilikiGambarUnggahan;

    /** Pilihan kategori di form admin (dropdown) */
    const KATEGORI = ['Pelayanan', 'Pendampingan', 'Kegiatan', 'Teknis'];

    protected $fillable = [
        'judul',
        'kategori',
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

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }
}

