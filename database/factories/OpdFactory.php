<?php

namespace Database\Factories;

use App\Models\Opd;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpdFactory extends Factory
{
    protected $model = Opd::class;

    public function definition()
    {
        return [
            'nama_dinas' => 'Dinas ' . $this->faker->unique()->words(3, true),
            'alamat_dinas' => $this->faker->address,
            'nama_operator' => $this->faker->name,
        ];
    }
}
