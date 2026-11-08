<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;

class GalleryTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/galleries';
    }

    protected function modelClass()
    {
        return Gallery::class;
    }

    protected function tabel()
    {
        return 'galleries';
    }

    protected function kolomJudul()
    {
        return 'judul';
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
        return ['judul', 'kategori', 'gambar'];
    }

    protected function dataValid()
    {
        return [
            'judul' => 'Kegiatan Uji',
            'kategori' => 'Pelayanan',
            'gambar' => 'images/galeri/uji.jpg',
            'urutan' => 1,
        ];
    }

    public function test_galeri_tanpa_gambar_valid_tidak_bisa_disimpan_tanpa_path()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => '']))->assertSessionHasErrors('gambar');
    }
}
