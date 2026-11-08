<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartnerFactory extends Factory
{
    protected $model = Partner::class;

    public function definition()
    {
        return [
            'nama' => $this->faker->company,
            'singkatan' => 'MTR',
            'logo' => null,
            'deskripsi' => $this->faker->sentence,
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
