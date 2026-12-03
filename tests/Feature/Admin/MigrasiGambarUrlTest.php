<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\NewsArticle;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MigrasiGambarUrlTest extends TestCase
{
    private $dibuat = [];

    protected function tearDown(): void
    {
        foreach (NewsArticle::pluck('gambar')->merge(Gallery::pluck('gambar')) as $path) {
            if ($path && strpos($path, 'uploads/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    private function isiPng()
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
    }

    public function test_url_valid_diunduh_dan_kolom_gambar_menjadi_path_upload()
    {
        Http::fake(['*' => Http::response($this->isiPng(), 200)]);
        $berita = NewsArticle::factory()->create(['gambar' => 'https://contoh.test/foto.png']);
        $foto = Gallery::factory()->create(['gambar' => 'https://contoh.test/galeri.png']);

        $this->artisan('gambar:migrasi-url')->assertExitCode(0);

        $this->assertStringStartsWith('uploads/berita/', $berita->fresh()->gambar);
        $this->assertStringStartsWith('uploads/galeri/', $foto->fresh()->gambar);
        $this->assertFileExists(public_path($berita->fresh()->gambar));
        $this->assertFileExists(public_path($foto->fresh()->gambar));
    }

    public function test_url_gagal_atau_bukan_gambar_tidak_mengubah_data()
    {
        Http::fake([
            '*mati*' => Http::response('', 404),
            '*teks*' => Http::response('bukan gambar', 200),
        ]);
        $mati = NewsArticle::factory()->create(['gambar' => 'https://contoh.test/mati.png']);
        $teks = NewsArticle::factory()->create(['gambar' => 'https://contoh.test/teks.png']);

        $this->artisan('gambar:migrasi-url')->assertExitCode(0);

        $this->assertSame('https://contoh.test/mati.png', $mati->fresh()->gambar);
        $this->assertSame('https://contoh.test/teks.png', $teks->fresh()->gambar);
    }

    public function test_dry_run_tidak_mengubah_data_dan_tidak_mengunduh()
    {
        Http::fake();
        $berita = NewsArticle::factory()->create(['gambar' => 'https://contoh.test/foto.png']);

        $this->artisan('gambar:migrasi-url', ['--dry-run' => true])->assertExitCode(0);

        $this->assertSame('https://contoh.test/foto.png', $berita->fresh()->gambar);
        Http::assertNothingSent();
    }

    public function test_data_yang_sudah_path_upload_dilewati_dan_aman_diulang()
    {
        Http::fake(['*' => Http::response($this->isiPng(), 200)]);
        $sudah = NewsArticle::factory()->create(['gambar' => 'uploads/berita/sudah.png']);
        $url = NewsArticle::factory()->create(['gambar' => 'https://contoh.test/foto.png']);

        $this->artisan('gambar:migrasi-url')->assertExitCode(0);
        $hasilPertama = $url->fresh()->gambar;
        $this->artisan('gambar:migrasi-url')->assertExitCode(0);

        $this->assertSame('uploads/berita/sudah.png', $sudah->fresh()->gambar);
        $this->assertSame($hasilPertama, $url->fresh()->gambar);
        Http::assertSentCount(1);
    }
}
