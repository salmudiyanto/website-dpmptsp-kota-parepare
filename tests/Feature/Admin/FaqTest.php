<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;

class FaqTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/faqs';
    }

    protected function modelClass()
    {
        return Faq::class;
    }

    protected function tabel()
    {
        return 'faqs';
    }

    protected function kolomJudul()
    {
        return 'pertanyaan';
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
        return ['pertanyaan', 'jawaban'];
    }

    protected function dataValid()
    {
        return [
            'pertanyaan' => 'Bagaimana cara mendaftar?',
            'jawaban' => 'Lewat OSS.',
            'urutan' => 1,
        ];
    }
}
