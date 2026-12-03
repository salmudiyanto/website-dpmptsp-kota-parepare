<?php

namespace Tests\Feature\Publik;

use App\Models\Announcement;
use App\Models\InvestmentFactor;
use App\Models\InvestmentProject;
use App\Models\ServiceApp;
use App\Models\VisitorLog;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    public function test_beranda_terbuka_saat_database_kosong_tanpa_error_dan_tanpa_dummy()
    {
        $response = $this->get('/home');
        $response->assertOk();
        $response->assertDontSee('Undefined');
        $response->assertDontSee('&amp;amp;', false);
        $response->assertSee('Belum ada aplikasi layanan');
        $response->assertSee('Belum ada data peluang investasi.');
        $response->assertSee('Belum ada data faktor keunggulan.');
        $response->assertSee('Belum ada data dokumen unduhan.');
    }

    public function test_beranda_kosong_tidak_memakai_data_contoh_dari_config()
    {
        $this->get('/home')->assertOk()
            ->assertSee('Belum ada data alur perizinan.')
            ->assertSee('Belum ada pertanyaan yang tersedia.')
            ->assertSee('Belum ada data capaian kinerja.')
            ->assertSee('Belum ada data instansi terkait.')
            ->assertDontSee(config('landing.alur_perizinan.0.judul'))
            ->assertDontSee(config('landing.persyaratan.0.nama'))
            ->assertDontSee(config('landing.faq.0.pertanyaan'))
            ->assertDontSee(config('landing.angka_kunci.items.0.label'));
    }

    public function test_beranda_menampilkan_data_database_untuk_section_yang_dulu_punya_contoh()
    {
        \App\Models\PermitStep::factory()->create(['judul' => 'LangkahBerandaXyz']);
        \App\Models\Faq::factory()->create(['pertanyaan' => 'FaqBerandaXyz']);
        \App\Models\KeyMetric::factory()->create(['label' => 'MetrikBerandaXyz']);
        \App\Models\Partner::factory()->create(['nama' => 'MitraBerandaXyz']);

        $this->get('/home')->assertOk()
            ->assertSee('LangkahBerandaXyz')
            ->assertSee('FaqBerandaXyz')
            ->assertSee('MetrikBerandaXyz')
            ->assertSee('MitraBerandaXyz')
            ->assertDontSee('Belum ada data alur perizinan.')
            ->assertDontSee('Belum ada data capaian kinerja.');
    }

    public function test_beranda_menampilkan_aplikasi_aktif_saja()
    {
        ServiceApp::factory()->create(['nama' => 'AplikasiAktifXyz']);
        ServiceApp::factory()->nonaktif()->create(['nama' => 'AplikasiMatiXyz']);

        $this->get('/home')->assertSee('AplikasiAktifXyz')->assertDontSee('AplikasiMatiXyz');
    }

    public function test_beranda_hanya_menampilkan_peluang_unggulan_dan_aktif()
    {
        InvestmentProject::factory()->unggulan()->create(['judul' => 'ProyekUnggulanXyz', 'slug' => 'unggulan-xyz']);
        InvestmentProject::factory()->create(['judul' => 'ProyekBiasaXyz', 'slug' => 'biasa-xyz', 'tampil_di_peta' => false]);
        InvestmentProject::factory()->unggulan()->nonaktif()->create(['judul' => 'ProyekMatiXyz', 'slug' => 'mati-xyz', 'tampil_di_peta' => false]);

        $this->get('/home')
            ->assertSee('ProyekUnggulanXyz')
            ->assertDontSee('ProyekBiasaXyz')
            ->assertDontSee('ProyekMatiXyz');
    }

    public function test_beranda_menampilkan_faktor_keunggulan_aktif_saja()
    {
        InvestmentFactor::factory()->create(['judul' => 'FaktorAktifXyz']);
        InvestmentFactor::factory()->nonaktif()->create(['judul' => 'FaktorMatiXyz']);

        $this->get('/home')
            ->assertSee('FaktorAktifXyz')
            ->assertDontSee('FaktorMatiXyz')
            ->assertDontSee('Belum ada data faktor keunggulan.');
    }

    public function test_pengumuman_aktif_tampil_dan_nonaktif_tidak()
    {
        Announcement::factory()->create(['judul' => 'PengumumanAktifXyz']);
        Announcement::factory()->nonaktif()->create(['judul' => 'PengumumanMatiXyz']);

        $this->get('/home')->assertSee('PengumumanAktifXyz')->assertDontSee('PengumumanMatiXyz');
    }

    public function test_kunjungan_tercatat()
    {
        $this->assertSame(0, VisitorLog::count());
        $this->get('/home', ['User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) Chrome/120.0 Safari/537.36'])->assertOk();
        $this->assertGreaterThanOrEqual(1, VisitorLog::count());
    }

    public function test_badge_ampersand_tidak_tampil_sebagai_entity_ganda()
    {
        $this->get('/investasi')->assertDontSee('&amp;amp;', false);
        $this->get('/home')->assertDontSee('&amp;amp;', false);
    }

    public function test_section_berita_disembunyikan_jika_tidak_ada_berita()
    {
        $this->get('/home')->assertOk()
            ->assertDontSee('id="berita"', false)
            ->assertDontSee(config('landing.berita.featured.judul'));
    }

    public function test_section_berita_hanya_menampilkan_berita_terbit_dari_database()
    {
        \App\Models\NewsArticle::factory()->create(['judul' => 'BeritaTerbitBerandaXyz']);
        \App\Models\NewsArticle::factory()->draft()->create(['judul' => 'BeritaDraftBerandaXyz']);

        $this->get('/home')->assertOk()
            ->assertSee('id="berita"', false)
            ->assertSee('BeritaTerbitBerandaXyz')
            ->assertDontSee('BeritaDraftBerandaXyz')
            ->assertDontSee(config('landing.berita.featured.judul'));
    }

    public function test_section_video_galeri_disembunyikan_jika_kosong()
    {
        $this->get('/home')->assertOk()
            ->assertDontSee('id="video-galeri"', false)
            ->assertDontSee(config('landing.video_profil.judul'))
            ->assertDontSee(config('landing.galeri.0.judul'));
    }

    public function test_hanya_video_tampil_tanpa_galeri()
    {
        \App\Models\SiteSetting::create([
            'key' => 'video_profil_data', 'group' => 'video_profil', 'type' => 'json', 'label' => 'Video Profil',
            'value' => json_encode(['youtube_id' => 'abc123XYZ', 'judul' => 'VideoUjiXyz']),
        ]);

        $this->get('/home')->assertOk()
            ->assertSee('id="video-galeri"', false)
            ->assertSee('VideoUjiXyz')
            ->assertDontSee('Dokumentasi Pelayanan Terpadu');
    }

    public function test_hanya_galeri_tampil_tanpa_video()
    {
        \App\Models\Gallery::factory()->create(['judul' => 'FotoUjiBerandaXyz']);

        $this->get('/home')->assertOk()
            ->assertSee('FotoUjiBerandaXyz')
            ->assertDontSee('Video Profil Resmi')
            ->assertDontSee(config('landing.galeri.0.judul'));
    }

    public function test_video_dan_galeri_tampil_bersamaan_dan_galeri_nonaktif_disembunyikan()
    {
        \App\Models\SiteSetting::create([
            'key' => 'video_profil_data', 'group' => 'video_profil', 'type' => 'json', 'label' => 'Video Profil',
            'value' => json_encode(['youtube_id' => 'abc123XYZ', 'judul' => 'VideoUjiXyz']),
        ]);
        \App\Models\Gallery::factory()->create(['judul' => 'FotoAktifBerandaXyz']);
        \App\Models\Gallery::factory()->nonaktif()->create(['judul' => 'FotoMatiBerandaXyz']);

        $this->get('/home')->assertOk()
            ->assertSee('VideoUjiXyz')
            ->assertSee('FotoAktifBerandaXyz')
            ->assertDontSee('FotoMatiBerandaXyz');
    }
}
