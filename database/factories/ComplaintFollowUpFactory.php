<?php

namespace Database\Factories;

use App\Models\ComplaintFollowUp;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplaintFollowUpFactory extends Factory
{
    protected $model = ComplaintFollowUp::class;

    public function definition()
    {
        return [
            'tanggal_masuk' => now()->subDays(10)->toDateString(),
            'nama' => $this->faker->name,
            'jenis_izin' => 'Izin Mendirikan Bangunan',
            'jenis_pengaduan' => 'Pelayanan',
            'isi_pengaduan' => $this->faker->sentence(8),
            'tindak_lanjut' => null,
            'instansi' => null,
            'kanal' => 'Website',
            'tanggal_selesai' => null,
            'status' => 'proses',
        ];
    }

    public function selesai()
    {
        return $this->state(function () {
            return [
                'status' => 'selesai',
                'tindak_lanjut' => 'Sudah ditindaklanjuti.',
                'instansi' => 'Dinas Pekerjaan Umum',
                'tanggal_selesai' => now()->subDays(2)->toDateString(),
            ];
        });
    }

    public function tidakDapat()
    {
        return $this->state(function () {
            return ['status' => 'tidak_dapat_ditindaklanjuti', 'tindak_lanjut' => 'Di luar kewenangan dinas.'];
        });
    }
}
