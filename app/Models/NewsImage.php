<?php

namespace App\Models;

use App\Models\Concerns\MemilikiGambarUnggahan;
use Illuminate\Database\Eloquent\Model;

class NewsImage extends Model
{
    use MemilikiGambarUnggahan;

    protected $fillable = [
        'news_article_id',
        'gambar',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function berita()
    {
        return $this->belongsTo(NewsArticle::class, 'news_article_id');
    }
}
