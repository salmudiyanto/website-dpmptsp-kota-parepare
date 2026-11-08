<?php

namespace Tests\Feature\Admin;

use App\Models\PermitStep;

class PermitStepTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/permit-steps';
    }

    protected function modelClass()
    {
        return PermitStep::class;
    }

    protected function tabel()
    {
        return 'permit_steps';
    }

    protected function kolomJudul()
    {
        return 'judul';
    }

    protected function role()
    {
        return 'perizinan';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function fieldWajib()
    {
        return ['nomor_langkah', 'judul', 'deskripsi', 'estimasi_waktu'];
    }

    protected function dataValid()
    {
        return [
            'nomor_langkah' => '1',
            'judul' => 'Daftar OSS',
            'deskripsi' => 'Daftar akun',
            'estimasi_waktu' => '1 hari',
            'urutan' => 1,
        ];
    }

    public function test_alur_tampil_berurutan_di_index()
    {
        $this->bikin(['judul' => 'KeduaXyz', 'urutan' => 2]);
        $this->bikin(['judul' => 'PertamaXyz', 'urutan' => 1]);

        $html = $this->get($this->url())->getContent();
        $this->assertLessThan(strpos($html, 'KeduaXyz'), strpos($html, 'PertamaXyz'));
    }
}
