<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryFactory extends Factory
{
    protected $model = Gallery::class;

    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(3),
            'kategori' => 'Pelayanan',
            'gambar' => 'images/galeri/contoh.jpg',
            'tanggal_kegiatan' => now()->toDateString(),
            'urutan' => 1,
            'is_active' => true,
        ];
    }

    public function nonaktif()
    {
        return $this->state(function () {
            return ['is_active' => false];
        });
    }
}
