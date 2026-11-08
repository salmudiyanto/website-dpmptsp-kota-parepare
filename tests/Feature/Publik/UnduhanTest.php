<?php

namespace Tests\Feature\Publik;

use App\Models\Download;
use Tests\TestCase;

class UnduhanTest extends TestCase
{
    private $berkas = 'uploads/downloads/uji-unduhan.txt';

    protected function tearDown(): void
    {
        @unlink(public_path($this->berkas));
        parent::tearDown();
    }

    public function test_kosong_menampilkan_pesan_belum_ada()
    {
        $this->get('/unduhan')
            ->assertOk()
            ->assertSee('Belum ada data regulasi.')
            ->assertSee('Belum ada data dokumen unduhan.');
    }

    public function test_dokumen_biasa_dan_regulasi_dipisah_dan_nonaktif_disembunyikan()
    {
        Download::factory()->create(['judul' => 'FormulirAktifXyz']);
        Download::factory()->regulasi()->create(['judul' => 'RegulasiAktifXyz']);
        Download::factory()->nonaktif()->create(['judul' => 'FormulirMatiXyz']);

        $this->get('/unduhan')
            ->assertSee('FormulirAktifXyz')
            ->assertSee('RegulasiAktifXyz')
            ->assertDontSee('FormulirMatiXyz')
            ->assertDontSee('Belum ada data regulasi.');
    }

    public function test_unduh_file_lokal_menambah_hitungan()
    {
        @mkdir(dirname(public_path($this->berkas)), 0755, true);
        file_put_contents(public_path($this->berkas), 'isi');
        $doc = Download::factory()->create(['file_path' => $this->berkas]);

        $this->get("/unduhan/{$doc->id}/download")->assertOk()->assertHeader('content-disposition');
        $this->assertSame(1, $doc->fresh()->unduh_count);
    }

    public function test_file_url_http_diarahkan_ke_url_tersebut()
    {
        $doc = Download::factory()->create(['file_path' => 'https://contoh.go.id/berkas.pdf']);

        $this->get("/unduhan/{$doc->id}/download")->assertRedirect('https://contoh.go.id/berkas.pdf');
        $this->assertSame(1, $doc->fresh()->unduh_count);
    }

    public function test_file_tidak_ada_atau_hash_kembali_ke_halaman_unduhan()
    {
        $a = Download::factory()->create(['file_path' => '#']);
        $b = Download::factory()->create(['file_path' => 'uploads/tidak-ada.pdf']);

        $this->get("/unduhan/{$a->id}/download")->assertRedirect(route('unduhan'));
        $this->get("/unduhan/{$b->id}/download")->assertRedirect(route('unduhan'));
    }

    public function test_id_tidak_ada_kembali_ke_halaman_unduhan()
    {
        $this->get('/unduhan/99999/download')->assertRedirect(route('unduhan'));
    }
}
