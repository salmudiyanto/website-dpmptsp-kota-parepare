<?php

namespace Database\Factories;

use App\Models\InvestmentProject;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvestmentProjectFactory extends Factory
{
    protected $model = InvestmentProject::class;

    public function definition()
    {
        return [
            'slug' => $this->faker->unique()->slug,
            'judul' => $this->faker->sentence(3),
            'sektor' => 'Pariwisata',
            'nilai_investasi' => 'Rp 10 Miliar',
            'lokasi' => 'Parepare',
            'status' => 'Ready to Offer',
            'gambar' => null,
            'deskripsi_singkat' => $this->faker->sentence,
            'deskripsi_lengkap' => $this->faker->paragraph,
            'lat' => -4.0104,
            'lng' => 119.6251,
            'warna_marker' => '#0B57D0',
            'tampil_di_peta' => true,
            'is_featured' => false,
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

    public function unggulan()
    {
        return $this->state(function () {
            return ['is_featured' => true];
        });
    }

    public function tanpaKoordinat()
    {
        return $this->state(function () {
            return ['lat' => null, 'lng' => null];
        });
    }
}
