<?php

namespace Database\Factories;

use App\Models\InvestmentFactor;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvestmentFactorFactory extends Factory
{
    protected $model = InvestmentFactor::class;

    public function definition()
    {
        return [
            'nomor_label' => '01',
            'judul' => $this->faker->sentence(3),
            'deskripsi' => $this->faker->sentence,
            'icon' => 'sparkles',
            'badges' => ['Strategis'],
            'is_highlight_full' => false,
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
