<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteSettingFactory extends Factory
{
    protected $model = SiteSetting::class;

    public function definition()
    {
        return [
            'group' => 'umum',
            'key' => $this->faker->unique()->slug,
            'value' => $this->faker->word,
            'type' => 'text',
            'label' => $this->faker->words(2, true),
        ];
    }
}
