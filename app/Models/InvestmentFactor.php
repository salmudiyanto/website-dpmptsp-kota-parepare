<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentFactor extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_label',
        'judul',
        'deskripsi',
        'icon',
        'badges',
        'is_highlight_full',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'badges' => 'array',
        'is_highlight_full' => 'boolean',
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }

    public function getNomorAttribute()
    {
        return $this->nomor_label;
    }
}
