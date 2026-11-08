<?php

namespace Database\Factories;

use App\Models\NewsletterSubscriber;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsletterSubscriberFactory extends Factory
{
    protected $model = NewsletterSubscriber::class;

    public function definition()
    {
        return [
            'email' => $this->faker->unique()->safeEmail,
            'is_active' => true,
            'subscribed_at' => now(),
        ];
    }
}
