<?php

namespace Database\Factories;

use App\Models\PermitType;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermitTypeFactory extends Factory
{
    protected $model = PermitType::class;

    public function definition()
    {
        return [
            'slug' => $this->faker->unique()->slug,
            'opd_id' => \Database\Factories\OpdFactory::new(),
            'nama' => $this->faker->sentence(3),
            'durasi' => '3 hari kerja',
            'biaya' => 'Rp 0,- (Gratis)',
            'dasar_hukum' => 'Perwali No. 1 Tahun 2024',
            'singkatan' => null,
            'biaya_nominal' => 0,
            'formulir_url' => null,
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
