<?php

namespace Database\Factories;

use App\Models\Complaint;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplaintFactory extends Factory
{
    protected $model = Complaint::class;

    public function definition()
    {
        return [
            'nama_lengkap' => $this->faker->name,
            'email' => $this->faker->safeEmail,
            'whatsapp' => '081234567890',
            'isi_aduan' => $this->faker->sentence(8),
            'status' => 'menunggu',
        ];
    }

    public function dijawab()
    {
        return $this->state(function () {
            return ['status' => 'dijawab', 'jawaban' => 'Terima kasih atas laporannya.', 'dijawab_pada' => now()];
        });
    }
}
