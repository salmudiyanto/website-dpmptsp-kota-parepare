<?php

namespace Database\Factories;

use App\Models\PermitRequirement;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermitRequirementFactory extends Factory
{
    protected $model = PermitRequirement::class;

    public function definition()
    {
        return [
            'permit_type_id' => \Database\Factories\PermitTypeFactory::new(),
            'nama_syarat' => $this->faker->sentence(4),
            'is_wajib' => true,
            'urutan' => 1,
        ];
    }
}
