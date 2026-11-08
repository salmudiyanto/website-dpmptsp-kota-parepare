<?php

namespace Tests\Feature\Admin;

use App\Models\InvestmentProject;

class InvestmentProjectTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/investment-projects';
    }

    protected function modelClass()
    {
        return InvestmentProject::class;
    }

    protected function tabel()
    {
        return 'investment_projects';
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
        return ['judul', 'sektor', 'nilai_investasi', 'lokasi', 'status', 'gambar', 'deskripsi_singkat'];
    }

    protected function dataValid()
    {
        return [
            'judul' => 'Hotel Uji',
            'slug' => 'hotel-uji',
            'sektor' => 'Pariwisata',
            'nilai_investasi' => 'Rp 5 M',
            'lokasi' => 'Parepare',
            'status' => 'Ready to Offer',
            'gambar' => 'images/uji.jpg',
            'deskripsi_singkat' => 'Ringkas',
            'lat' => '-4.01',
            'lng' => '119.62',
            'urutan' => 1,
            'warna_marker' => '#0B57D0',
        ];
    }

    protected function dataUpdate($item)
    {
        return array_merge($this->dataValid(), ['slug' => $item->slug]);
    }

    public function test_slug_harus_unik()
    {
        $this->bikin(['slug' => 'hotel-uji']);
        $this->post($this->url(), $this->dataValid())->assertSessionHasErrors('slug');
    }

    public function test_slug_dibuat_otomatis_jika_kosong()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => '']));
        $this->assertDatabaseHas('investment_projects', ['judul' => 'Hotel Uji']);
        $this->assertNotEmpty(\App\Models\InvestmentProject::first()->slug);
    }

    public function test_koordinat_harus_angka()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['lat' => 'abc']))->assertSessionHasErrors('lat');
    }

    public function test_proyek_dengan_koordinat_muncul_di_api_peta()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['tampil_di_peta' => 1, 'is_active' => 1]));
        $this->getJson('/api/peta-potensi')->assertJsonFragment(['judul' => 'Hotel Uji']);
    }
}
