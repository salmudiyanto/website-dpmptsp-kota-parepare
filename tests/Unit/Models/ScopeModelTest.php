<?php

namespace Tests\Unit\Models;

use App\Models\Announcement;
use App\Models\Download;
use App\Models\Faq;
use App\Models\InvestmentProject;
use App\Models\NewsArticle;
use App\Models\Opd;
use App\Models\PermitRequirement;
use App\Models\PermitType;
use App\Models\ServiceApp;
use App\Models\SiteSetting;
use Tests\TestCase;

class ScopeModelTest extends TestCase
{
    public function test_scope_active_hanya_data_aktif()
    {
        foreach ([ServiceApp::class, Download::class, Faq::class, Announcement::class, PermitType::class] as $kelas) {
            $kelas::factory()->create();
            $kelas::factory()->nonaktif()->create();
            $this->assertSame(1, $kelas::active()->count(), $kelas);
        }
    }

    public function test_scope_featured_proyek_hanya_unggulan_dan_aktif()
    {
        InvestmentProject::factory()->unggulan()->create();
        InvestmentProject::factory()->create();
        InvestmentProject::factory()->unggulan()->nonaktif()->create();

        $this->assertSame(1, InvestmentProject::featured()->count());
    }

    public function test_scope_for_map_butuh_aktif_tampil_di_peta_dan_koordinat()
    {
        InvestmentProject::factory()->create();
        InvestmentProject::factory()->tanpaKoordinat()->create();
        InvestmentProject::factory()->nonaktif()->create();
        InvestmentProject::factory()->create(['tampil_di_peta' => false]);

        $this->assertSame(1, InvestmentProject::forMap()->count());
    }

    public function test_scope_published_berita()
    {
        NewsArticle::factory()->create();
        NewsArticle::factory()->draft()->create();
        NewsArticle::factory()->create(['published_at' => null]);

        $this->assertSame(1, NewsArticle::published()->count());
    }

    public function test_scope_featured_berita_butuh_terbit_dan_unggulan()
    {
        NewsArticle::factory()->create(['is_featured' => true]);
        NewsArticle::factory()->draft()->create(['is_featured' => true]);
        NewsArticle::factory()->create();

        $this->assertSame(1, NewsArticle::featured()->count());
    }

    public function test_nama_opd_mengembalikan_nama_dinas()
    {
        $opd = Opd::factory()->create(['nama_dinas' => 'Dinas Uji']);
        $izin = PermitType::factory()->create(['opd_id' => $opd->id]);

        $this->assertSame('Dinas Uji', $izin->nama_opd);
        $this->assertSame('Dinas Uji', $izin->toArray()['nama_opd']);
    }

    public function test_relasi_opd_dan_izin_dua_arah()
    {
        $opd = Opd::factory()->create();
        $izin = PermitType::factory()->create(['opd_id' => $opd->id]);

        $this->assertTrue($izin->opd->is($opd));
        $this->assertTrue($opd->permitTypes->first()->is($izin));
    }

    public function test_relasi_izin_dan_persyaratan_dua_arah()
    {
        $izin = PermitType::factory()->create();
        $syarat = PermitRequirement::factory()->create(['permit_type_id' => $izin->id]);

        $this->assertTrue($izin->requirements->first()->is($syarat));
        $this->assertTrue($syarat->permitType->is($izin));
    }

    public function test_gambar_url_path_lokal_url_http_dan_kosong()
    {
        $lokal = ServiceApp::factory()->create(['gambar' => 'images/aplikasi/a.svg']);
        $this->assertStringStartsWith(asset('images/aplikasi/a.svg'), $lokal->gambar_url);

        $http = ServiceApp::factory()->create(['gambar' => 'https://cdn.example.com/a.png']);
        $this->assertSame('https://cdn.example.com/a.png', $http->gambar_url);

        $kosong = ServiceApp::factory()->create(['gambar' => null]);
        $this->assertSame(asset('images/aplikasi/oss-rba.svg'), $kosong->gambar_url);
    }

    public function test_site_setting_get_nilai_default_teks_dan_json()
    {
        $this->assertSame('bawaan', SiteSetting::get('tidak-ada', 'bawaan'));
        $this->assertNull(SiteSetting::get('tidak-ada'));

        SiteSetting::factory()->create(['key' => 'teks', 'value' => 'halo']);
        SiteSetting::factory()->create(['key' => 'data', 'type' => 'json', 'value' => '{"a":1}']);

        $this->assertSame('halo', SiteSetting::get('teks'));
        $this->assertSame(['a' => 1], SiteSetting::get('data'));
    }
}
