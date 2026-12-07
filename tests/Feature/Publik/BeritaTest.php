<?php

namespace Tests\Feature\Publik;

use App\Models\NewsArticle;
use Tests\TestCase;

class BeritaTest extends TestCase
{
    public function test_hanya_berita_terbit_tampil()
    {
        NewsArticle::factory()->create(['judul' => 'BeritaTerbitXyz']);
        NewsArticle::factory()->draft()->create(['judul' => 'BeritaDraftXyz']);

        $this->get('/berita')->assertOk()->assertSee('BeritaTerbitXyz')->assertDontSee('BeritaDraftXyz');
    }

    public function test_paginasi_9_per_halaman()
    {
        for ($i = 1; $i <= 11; $i++) {
            NewsArticle::factory()->create(['published_at' => now()->subMinutes($i), 'judul' => sprintf('Berita-Nomor-%02d-Xyz', $i)]);
        }

        $this->get('/berita')->assertSee('Berita-Nomor-01-Xyz')->assertDontSee('Berita-Nomor-11-Xyz');
        $this->get('/berita?page=2')->assertSee('Berita-Nomor-11-Xyz')->assertDontSee('Berita-Nomor-01-Xyz');
    }

    public function test_detail_menambah_views_count()
    {
        $berita = NewsArticle::factory()->create(['slug' => 'berita-uji', 'judul' => 'BeritaUjiXyz']);

        $this->get('/berita/berita-uji')->assertOk()->assertSee('BeritaUjiXyz');
        $this->assertSame(1, $berita->fresh()->views_count);
    }

    public function test_slug_berita_contoh_config_menghasilkan_404()
    {
        $this->get('/berita/' . config('landing.berita.featured.slug'))->assertNotFound();
    }

    public function test_detail_berita_draft_404()
    {
        NewsArticle::factory()->draft()->create(['slug' => 'berita-draft']);

        $this->get('/berita/berita-draft')->assertNotFound();
    }

    public function test_arsip_kosong_menampilkan_pesan()
    {
        $this->get('/berita')->assertOk()->assertSee('Belum ada berita yang diterbitkan');
    }

    public function test_arsip_urut_terbaru_dan_tidak_memakai_berita_contoh()
    {
        NewsArticle::factory()->create(['judul' => 'BeritaLamaXyz', 'published_at' => now()->subDays(5)]);
        NewsArticle::factory()->create(['judul' => 'BeritaBaruXyz', 'published_at' => now()->subDay()]);

        $this->get('/berita')->assertSeeInOrder(['BeritaBaruXyz', 'BeritaLamaXyz'])
            ->assertDontSee(config('landing.berita.featured.judul'));
    }

    public function test_arsip_menampilkan_berita_unggulan_di_grid()
    {
        NewsArticle::factory()->create(['judul' => 'BeritaUnggulanXyz', 'is_featured' => true]);

        $this->get('/berita')->assertSee('BeritaUnggulanXyz');
    }

    public function test_detail_slug_tidak_ada_404()
    {
        $this->get('/berita/slug-tidak-ada-di-mana-pun')->assertNotFound();
    }

    public function test_detail_berita_dengan_video_menampilkan_pemutar_setelah_isi_dan_sebelum_galeri()
    {
        $berita = NewsArticle::factory()->create(['slug' => 'berita-video', 'konten' => '<p>IsiBeritaXyz</p>', 'video' => 'uploads/berita-video/klip.mp4']);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/a.jpg', 'urutan' => 1]);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/b.jpg', 'urutan' => 2]);

        $html = $this->get('/berita/berita-video')->assertOk()
            ->assertSee('<video', false)
            ->assertSee(asset('uploads/berita-video/klip.mp4'), false)
            ->getContent();

        $this->assertLessThan(strpos($html, '<video'), strpos($html, 'IsiBeritaXyz'));
        $this->assertLessThan(strpos($html, 'galeriBerita'), strpos($html, '<video'));
    }

    public function test_detail_berita_tanpa_video_tidak_menampilkan_pemutar()
    {
        NewsArticle::factory()->create(['slug' => 'berita-tanpa-video']);

        $this->get('/berita/berita-tanpa-video')->assertOk()->assertDontSee('<video', false);
    }
}
