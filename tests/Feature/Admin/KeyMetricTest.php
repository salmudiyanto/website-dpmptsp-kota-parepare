<?php

namespace Tests\Feature\Admin;

use App\Models\KeyMetric;

class KeyMetricTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/key-metrics';
    }

    protected function modelClass()
    {
        return KeyMetric::class;
    }

    protected function tabel()
    {
        return 'key_metrics';
    }

    protected function kolomJudul()
    {
        return 'label';
    }

    protected function role()
    {
        return 'superadmin';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function fieldWajib()
    {
        return ['label', 'nilai', 'deskripsi'];
    }

    protected function dataValid()
    {
        return [
            'label' => 'Izin Terbit',
            'nilai' => '120',
            'deskripsi' => 'Total izin',
            'urutan' => 1,
        ];
    }
}
