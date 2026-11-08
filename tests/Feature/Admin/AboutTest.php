<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use Tests\TestCase;

class AboutTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('superadmin');
    }

    public function test_halaman_terbuka_saat_kosong()
    {
        $this->get('/admin/about')->assertOk();
    }

    public function test_simpan_kosong_tidak_error_dan_halaman_publik_tetap_terbuka()
    {
        $this->put('/admin/about', [])->assertRedirect()->assertSessionHas('success');
        $this->get('/tentang-kami')->assertOk();
    }

    public function test_simpan_latar_belakang_masuk_ke_site_settings()
    {
        $this->put('/admin/about', ['latar_belakang_judul' => 'Judul Latar Xyz', 'latar_belakang_deskripsi' => 'Isi latar']);
        $this->assertDatabaseHas('site_settings', ['key' => 'about_latar_belakang']);
        $this->assertSame(1, SiteSetting::where('key', 'about_latar_belakang')->count());
    }

    public function test_role_selain_superadmin_ditolak()
    {
        $this->loginSebagai('penanaman_modal');
        $this->put('/admin/about', [])->assertRedirect(route('admin.dashboard'));
    }
}
