<?php

namespace Tests\Feature\Publik;

use App\Models\InvestmentProject;
use App\Models\ServiceApp;
use App\Models\SiteSetting;
use Tests\TestCase;

/** Semua tautan WhatsApp memakai nomor dari Settings admin (instansi_whatsapp) */
class WhatsappTest extends TestCase
{
    private function isiNomor($nomor)
    {
        SiteSetting::create([
            'group' => 'general', 'key' => 'instansi_whatsapp', 'value' => $nomor, 'type' => 'text', 'label' => 'Nomor WhatsApp',
        ]);
    }

    public function test_nomor_berawalan_nol_diubah_menjadi_62()
    {
        $this->isiNomor('0812-3456-7000');
        $this->assertSame('6281234567000', SiteSetting::whatsappNumber());
        $this->assertSame('https://wa.me/6281234567000', SiteSetting::whatsappLink());
        $this->assertSame('https://wa.me/6281234567000?text=Halo%20Dunia', SiteSetting::whatsappLink('Halo Dunia'));
    }

    public function test_nomor_berawalan_62_atau_plus_62_tidak_digandakan()
    {
        $this->isiNomor('+62 811 222 333');
        $this->assertSame('62811222333', SiteSetting::whatsappNumber());
    }

    public function test_nomor_kosong_menghasilkan_null()
    {
        $this->assertNull(SiteSetting::whatsappNumber());
        $this->assertNull(SiteSetting::whatsappLink('Halo'));
        $this->isiNomor('');
        $this->assertNull(SiteSetting::whatsappLink());
    }

    public function test_resolve_mengganti_nomor_pada_tautan_wa_dan_menjaga_teks()
    {
        $this->isiNomor('0811000111');
        $this->assertSame(
            'https://wa.me/62811000111?text=Halo%20Admin',
            SiteSetting::resolveWhatsappUrl('https://wa.me/6281234567890?text=Halo%20Admin')
        );
        $this->assertSame(
            'https://wa.me/62811000111?text=Halo%20Admin',
            SiteSetting::resolveWhatsappUrl('https://wa.me/?text=Halo%20Admin')
        );
        $this->assertSame('https://oss.go.id', SiteSetting::resolveWhatsappUrl('https://oss.go.id'));
        $this->assertSame('#alur-perizinan', SiteSetting::resolveWhatsappUrl('#alur-perizinan'));
    }

    public function test_resolve_tautan_wa_menghasilkan_null_jika_nomor_kosong()
    {
        $this->assertNull(SiteSetting::resolveWhatsappUrl('https://wa.me/?text=Halo'));
        $this->assertSame('https://oss.go.id', SiteSetting::resolveWhatsappUrl('https://oss.go.id'));
    }

    public function test_halaman_publik_memakai_nomor_dari_settings()
    {
        $this->isiNomor('0811000111');
        $proyek = InvestmentProject::factory()->unggulan()->create(['judul' => 'ProyekWaXyz', 'slug' => 'proyek-wa-xyz']);

        foreach (['/home', '/investasi', '/tentang-kami', '/pengaduan', '/investasi/' . $proyek->slug] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('https://wa.me/62811000111', false)
                ->assertDontSee('6281234567890');
        }
    }

    public function test_aplikasi_layanan_berupa_tautan_wa_memakai_nomor_settings()
    {
        $this->isiNomor('0811000111');
        ServiceApp::factory()->create(['nama' => 'HelpdeskWaXyz', 'url' => 'https://wa.me/6281234567890?text=Halo']);

        $this->get('/layanan')->assertOk()
            ->assertSee('HelpdeskWaXyz')
            ->assertSee('https://wa.me/62811000111?text=Halo', false)
            ->assertDontSee('6281234567890');
    }

    public function test_nomor_kosong_menyembunyikan_semua_tombol_wa_tanpa_error()
    {
        $proyek = InvestmentProject::factory()->unggulan()->create(['judul' => 'ProyekWaXyz', 'slug' => 'proyek-wa-xyz']);
        ServiceApp::factory()->create(['nama' => 'HelpdeskWaXyz', 'url' => 'https://wa.me/?text=Halo']);

        foreach (['/home', '/investasi', '/layanan', '/tentang-kami', '/pengaduan', '/cek-persyaratan', '/investasi/' . $proyek->slug] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('wa.me')
                ->assertDontSee('6281234567890')
                ->assertDontSee('Undefined');
        }
    }
}
