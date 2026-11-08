<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(3),
            'tipe_media' => 'gambar',
            'media_path' => 'uploads/pengumuman/contoh.jpg',
            'youtube_url' => null,
            'tautan_url' => null,
            'tautan_label' => 'Lihat Selengkapnya',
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
