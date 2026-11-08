<?php

namespace Database\Factories;

use App\Models\PermitStep;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermitStepFactory extends Factory
{
    protected $model = PermitStep::class;

    public function definition()
    {
        return [
            'nomor_langkah' => (string) $this->faker->numberBetween(1, 9),
            'judul' => $this->faker->sentence(3),
            'deskripsi' => $this->faker->sentence,
            'estimasi_waktu' => '1 hari',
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
