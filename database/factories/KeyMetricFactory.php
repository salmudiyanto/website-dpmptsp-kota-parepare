<?php

namespace Database\Factories;

use App\Models\KeyMetric;
use Illuminate\Database\Eloquent\Factories\Factory;

class KeyMetricFactory extends Factory
{
    protected $model = KeyMetric::class;

    public function definition()
    {
        return [
            'label' => $this->faker->words(2, true),
            'prefix' => null,
            'nilai' => (string) $this->faker->numberBetween(1, 999),
            'suffix' => null,
            'deskripsi' => $this->faker->sentence,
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
