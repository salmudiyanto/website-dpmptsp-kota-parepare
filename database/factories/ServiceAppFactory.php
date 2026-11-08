<?php

namespace Database\Factories;

use App\Models\ServiceApp;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceAppFactory extends Factory
{
    protected $model = ServiceApp::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->unique()->words(2, true),
            'pengelola' => 'Kementerian Investasi',
            'kategori' => 'Perizinan',
            'badge' => null,
            'deskripsi' => $this->faker->sentence,
            'gambar' => 'images/aplikasi/oss-rba.svg',
            'url' => 'https://example.go.id',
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
