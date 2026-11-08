<?php

namespace Database\Factories;

use App\Models\Download;
use Illuminate\Database\Eloquent\Factories\Factory;

class DownloadFactory extends Factory
{
    protected $model = Download::class;

    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(3),
            'kategori' => 'Formulir',
            'nomor_regulasi' => null,
            'tipe_file' => 'PDF',
            'ukuran_file' => '1 MB',
            'file_path' => '#',
            'unduh_count' => 0,
            'tanggal_publikasi' => now()->toDateString(),
            'is_active' => true,
        ];
    }

    public function nonaktif()
    {
        return $this->state(function () {
            return ['is_active' => false];
        });
    }

    public function regulasi()
    {
        return $this->state(function () {
            return ['kategori' => 'Regulasi Daerah', 'nomor_regulasi' => 'Perda No. 1 Tahun 2024'];
        });
    }
}
