<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_langkah',
        'judul',
        'deskripsi',
        'estimasi_waktu',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }

    public function getLangkahAttribute()
    {
        return $this->nomor_langkah;
    }

    public function getEstimasiAttribute()
    {
        return $this->estimasi_waktu;
    }
}
