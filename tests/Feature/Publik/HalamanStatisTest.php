<?php

namespace Tests\Feature\Publik;

use App\Models\Faq;
use App\Models\Gallery;
use App\Models\PermitStep;
use App\Models\PermitType;
use App\Models\Opd;
use App\Models\SiteSetting;
use Tests\TestCase;

/** Halaman publik sederhana: alur, cek persyaratan, FAQ, galeri, tentang kami, kontak */
class HalamanStatisTest extends TestCase
{
    public function test_tentang_kami_terbuka_tanpa_data()
    {
        $this->get('/tentang-kami')->assertOk();
    }

    public function test_tentang_kami_terbuka_dengan_data_setting()
    {
        SiteSetting::factory()->create(['group' => 'about', 'key' => 'about_visi', 'value' => 'Visi uji']);
        $this->get('/tentang-kami')->assertOk();
    }

    public function test_alur_perizinan_kosong_menampilkan_pesan_tanpa_data_contoh()
    {
        $this->get('/alur-perizinan')->assertOk()
            ->assertSee('Belum ada data alur perizinan.')
            ->assertDontSee(config('landing.alur_perizinan.0.judul'));
    }

    public function test_alur_perizinan_menampilkan_data_aktif_saja()
    {
        PermitStep::factory()->create(['judul' => 'LangkahAktifXyz']);
        PermitStep::factory()->nonaktif()->create(['judul' => 'LangkahMatiXyz']);

        $this->get('/alur-perizinan')->assertSee('LangkahAktifXyz')->assertDontSee('LangkahMatiXyz');
    }

    public function test_cek_persyaratan_kosong_tidak_memakai_data_contoh()
    {
        $this->get('/cek-persyaratan')->assertOk()
            ->assertDontSee(config('landing.persyaratan.0.nama'));
    }

    public function test_cek_persyaratan_menampilkan_izin_aktif_dengan_nama_opd()
    {
        $opd = Opd::factory()->create(['nama_dinas' => 'Dinas Uji Xyz']);
        PermitType::factory()->create(['nama' => 'IzinAktifXyz', 'opd_id' => $opd->id]);
        PermitType::factory()->nonaktif()->create(['nama' => 'IzinMatiXyz', 'opd_id' => $opd->id]);

        $this->get('/cek-persyaratan')
            ->assertOk()
            ->assertSee('IzinAktifXyz')
            ->assertSee('Dinas Uji Xyz')
            ->assertDontSee('IzinMatiXyz');
    }

    public function test_faq_kosong_menampilkan_pesan_tanpa_data_contoh()
    {
        $this->get('/faq')->assertOk()
            ->assertSee('Belum ada pertanyaan yang tersedia.')
            ->assertDontSee(config('landing.faq.0.pertanyaan'));
    }

    public function test_faq_menampilkan_aktif_saja()
    {
        Faq::factory()->create(['pertanyaan' => 'PertanyaanAktifXyz']);
        Faq::factory()->nonaktif()->create(['pertanyaan' => 'PertanyaanMatiXyz']);

        $this->get('/faq')->assertSee('PertanyaanAktifXyz')->assertDontSee('PertanyaanMatiXyz');
    }

    public function test_galeri_kosong_menampilkan_pesan_tanpa_data_contoh()
    {
        $this->get('/galeri')->assertOk()
            ->assertSee('Belum ada video atau foto kegiatan')
            ->assertDontSee(config('landing.galeri.0.judul'));
    }

    public function test_galeri_menampilkan_aktif_saja()
    {
        Gallery::factory()->create(['judul' => 'FotoAktifXyz']);
        Gallery::factory()->nonaktif()->create(['judul' => 'FotoMatiXyz']);

        $this->get('/galeri')->assertSee('FotoAktifXyz')->assertDontSee('FotoMatiXyz');
    }

    public function test_kontak_diarahkan_ke_pengaduan()
    {
        $this->get('/kontak')->assertRedirect(route('pengaduan'));
    }
}
