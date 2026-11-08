<?php

namespace Database\Factories;

use App\Models\NewsArticle;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsArticleFactory extends Factory
{
    protected $model = NewsArticle::class;

    public function definition()
    {
        return [
            'slug' => $this->faker->unique()->slug,
            'judul' => $this->faker->sentence(5),
            'kategori' => 'Berita',
            'ringkasan' => $this->faker->sentence,
            'konten' => $this->faker->paragraph,
            'gambar' => null,
            'penulis' => 'Humas DPMPTSP',
            'is_featured' => false,
            'views_count' => 0,
            'published_at' => now()->subDay(),
            'status' => 'published',
        ];
    }

    public function draft()
    {
        return $this->state(function () {
            return ['status' => 'draft'];
        });
    }
}
