<?php

namespace Tests\Feature\Publik;

use App\Models\ServiceApp;
use App\Models\SiteSetting;
use Tests\TestCase;

class LayananTest extends TestCase
{
    private $pdfRelatif = 'uploads/maklumat/uji-test.pdf';

    protected function tearDown(): void
    {
        @unlink(public_path($this->pdfRelatif));
        parent::tearDown();
    }

    private function aturMaklumat(array $data)
    {
        SiteSetting::factory()->create([
            'group' => 'maklumat',
            'key' => 'maklumat_pelayanan_data',
            'type' => 'json',
            'value' => json_encode($data),
        ]);
    }

    public function test_kosong_menampilkan_pesan_tanpa_filter_dan_tanpa_link_lihat_semua()
    {
        $response = $this->get('/layanan');
        $response->assertOk();
        $response->assertSee('Belum ada aplikasi layanan');
        $response->assertDontSee('Undefined');
        $response->assertDontSee('Unduh SK Standar Pelayanan');
    }

    public function test_menampilkan_aplikasi_aktif_saja()
    {
        ServiceApp::factory()->create(['nama' => 'AppAktifXyz']);
        ServiceApp::factory()->nonaktif()->create(['nama' => 'AppMatiXyz']);

        $this->get('/layanan')
            ->assertSee('AppAktifXyz')
            ->assertDontSee('AppMatiXyz')
            ->assertDontSee('Belum ada aplikasi layanan');
    }

    public function test_banner_maklumat_dengan_file_pdf_menampilkan_tombol_unduh()
    {
        @mkdir(public_path('uploads/maklumat'), 0755, true);
        file_put_contents(public_path($this->pdfRelatif), '%PDF-1.4 uji');
        $this->aturMaklumat(['judul' => 'JudulMaklumatXyz', 'deskripsi' => 'Deskripsi uji', 'file' => $this->pdfRelatif]);

        $this->get('/layanan')
            ->assertSee('JudulMaklumatXyz')
            ->assertSee('Unduh SK Standar Pelayanan');
    }

    public function test_tombol_tidak_tampil_jika_file_tidak_ada_di_disk()
    {
        $this->aturMaklumat(['judul' => 'JudulMaklumatXyz', 'deskripsi' => 'Deskripsi uji', 'file' => 'uploads/maklumat/tidak-ada.pdf']);

        $this->get('/layanan')->assertDontSee('Unduh SK Standar Pelayanan');
    }
}
