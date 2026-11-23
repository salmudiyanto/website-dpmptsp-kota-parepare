<?php

namespace Tests\Feature\Publik;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class UrlTanpaPublicTest extends TestCase
{
    protected function tearDown(): void
    {
        URL::forceRootUrl(null);
        URL::forceScheme(null);
        parent::tearDown();
    }

    public function test_url_dan_asset_mengikuti_root_url_subfolder_tanpa_public()
    {
        URL::forceRootUrl('http://localhost/sintap-pare/web-dev');

        $this->assertSame('http://localhost/sintap-pare/web-dev/tentang-kami', url('/tentang-kami'));
        $this->assertSame('http://localhost/sintap-pare/web-dev/css/app.css', asset('css/app.css'));
        $this->assertStringNotContainsString('/public', url('/'));
    }

    public function test_url_memakai_https_untuk_domain_production()
    {
        URL::forceRootUrl('https://dpmptsp.pareparekota.go.id');
        URL::forceScheme('https');

        $this->assertSame('https://dpmptsp.pareparekota.go.id/tentang-kami', url('/tentang-kami'));
        $this->assertSame('https://dpmptsp.pareparekota.go.id/images/logo.png', asset('images/logo.png'));
    }

    public function test_aset_portal_mengikuti_host_yang_dipakai_pengunjung()
    {
        $this->get("http://192.168.1.10/")->assertOk()
            ->assertSee("http://192.168.1.10/portal-style.css", false)
            ->assertSee("http://192.168.1.10/logo.png", false)
            ->assertDontSee("localhost", false);
    }

    public function test_header_beranda_memuat_penanda_beranda_dan_halaman_lain_tidak()
    {
        $this->get('/home')->assertOk()->assertSee('data-beranda="1"', false);
        $this->get('/tentang-kami')->assertOk()->assertSee('data-beranda="0"', false);
    }
}
