<?php

namespace Tests\Feature\Admin;

use App\Models\InvestmentFactor;

class InvestmentFactorTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/investment-factors';
    }

    protected function modelClass()
    {
        return InvestmentFactor::class;
    }

    protected function tabel()
    {
        return 'investment_factors';
    }

    protected function kolomJudul()
    {
        return 'judul';
    }

    protected function role()
    {
        return 'penanaman_modal';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function fieldWajib()
    {
        return ['nomor_label', 'judul', 'deskripsi', 'icon'];
    }

    protected function dataValid()
    {
        return [
            'nomor_label' => '01',
            'judul' => 'Lokasi Strategis',
            'deskripsi' => 'Dekat pelabuhan',
            'icon' => 'sparkles',
            'badges_raw' => "Pelabuhan\nLogistik",
            'urutan' => 1,
        ];
    }

    public function test_badges_dipecah_menjadi_daftar()
    {
        $this->post($this->url(), $this->dataValid());
        $faktor = \App\Models\InvestmentFactor::first();
        $this->assertContains('Pelabuhan', (array) $faktor->badges);
        $this->assertContains('Logistik', (array) $faktor->badges);
    }
}
