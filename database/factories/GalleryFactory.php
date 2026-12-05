<?php

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\GalleryMedia;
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

    /** Album selalu punya foto pertama (sampul) dari kolom gambar */
    public function configure()
    {
        return $this->afterCreating(function (Gallery $album) {
            if (trim((string) $album->gambar) !== '' && !$album->media()->exists()) {
                $album->media()->create(['jenis' => GalleryMedia::FOTO, 'berkas' => $album->gambar, 'urutan' => 1]);
            }
        });
    }

    public function nonaktif()
    {
        return $this->state(function () {
            return ['is_active' => false];
        });
    }
}
