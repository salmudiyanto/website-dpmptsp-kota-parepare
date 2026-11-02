<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'judul',
        'kategori',
        'ringkasan',
        'konten',
        'gambar',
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
}
