<?php

namespace Tests\Feature\Publik;

use App\Models\Gallery;
use Tests\TestCase;

/** Daftar album di beranda dan /galeri, serta halaman detail album */
class GaleriAlbumTest extends TestCase
{
    private function album(array $atribut = [])
    {
        return Gallery::factory()->create($atribut);
    }

    public function test_grid_menampilkan_album_aktif_dengan_tautan_ke_detail_dan_tanpa_lightbox_lama()
    {
        $this->album(['judul' => 'AlbumAktifXyz', 'slug' => 'album-aktif']);
        $this->album(['judul' => 'AlbumMatiXyz', 'slug' => 'album-mati', 'is_active' => false]);

        foreach (['/galeri', '/home'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('AlbumAktifXyz')
                ->assertSee(route('galeri.detail', 'album-aktif'), false)
                ->assertDontSee('AlbumMatiXyz')
                ->assertDontSee('imageLightboxModal', false);
        }
    }

    public function test_lencana_jumlah_foto_dan_video_serta_ikon_play()
    {
        $album = $this->album(['slug' => 'album-lencana']);
        $album->media()->create(['jenis' => 'foto', 'berkas' => 'uploads/galeri/b.jpg', 'urutan' => 2]);
        $album->media()->create(['jenis' => 'video', 'berkas' => 'uploads/galeri-video/a.mp4', 'urutan' => 1]);

        $this->get('/galeri')->assertOk()->assertSee('2 foto')->assertSee('1 video')->assertSee('Album ini berisi video');
    }

    public function test_paginasi_12_album_per_halaman()
    {
        for ($i = 1; $i <= 13; $i++) {
            $this->album(['judul' => sprintf('Album-Nomor-%02d-Xyz', $i), 'slug' => 'album-' . $i, 'urutan' => $i]);
        }

        $this->get('/galeri')->assertSee('Album-Nomor-01-Xyz')->assertDontSee('Album-Nomor-13-Xyz');
        $this->get('/galeri?page=2')->assertSee('Album-Nomor-13-Xyz')->assertDontSee('Album-Nomor-01-Xyz');
    }

    public function test_beranda_tetap_normal_tanpa_album()
    {
        $this->get('/home')->assertOk();
        $this->get('/galeri')->assertOk()->assertSee('Belum ada album');
    }

    public function test_detail_menampilkan_judul_caption_foto_dan_video()
    {
        $album = $this->album(['judul' => 'AlbumDetailXyz', 'slug' => 'album-detail', 'caption' => "Caption satu\n\nCaption dua"]);
        $album->media()->create(['jenis' => 'foto', 'berkas' => 'uploads/galeri/kedua.jpg', 'urutan' => 2]);
        $album->media()->create(['jenis' => 'video', 'berkas' => 'uploads/galeri-video/klip.mp4', 'urutan' => 1]);

        $this->get('/galeri/album-detail')->assertOk()
            ->assertSee('AlbumDetailXyz')
            ->assertSee('Caption satu')
            ->assertSee('Caption dua')
            ->assertSee(asset('uploads/galeri/kedua.jpg'), false)
            ->assertSee('<video', false)
            ->assertSee(asset('uploads/galeri-video/klip.mp4'), false);
    }

    public function test_caption_berisi_html_tampil_sebagai_teks_biasa()
    {
        $this->album(['slug' => 'album-xss', 'caption' => '<script>alert(1)</script>Halo']);

        $this->get('/galeri/album-xss')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;Halo', false);
    }

    public function test_album_nonaktif_atau_slug_salah_404()
    {
        $this->album(['slug' => 'album-mati', 'is_active' => false]);

        $this->get('/galeri/album-mati')->assertNotFound();
        $this->get('/galeri/tidak-ada')->assertNotFound();
    }

    public function test_album_tanpa_video_tidak_menampilkan_tag_video()
    {
        $this->album(['slug' => 'album-foto']);

        $this->get('/galeri/album-foto')->assertOk()->assertDontSee('<video', false);
    }

    public function test_urutan_detail_video_sebelum_foto_dan_meta_open_graph_memakai_sampul()
    {
        $album = $this->album(['slug' => 'album-urutan', 'gambar' => 'uploads/galeri/sampul.jpg', 'caption' => 'CaptionUrutanXyz']);
        $album->media()->create(['jenis' => 'video', 'berkas' => 'uploads/galeri-video/klip.mp4', 'urutan' => 1]);

        $html = $this->get('/galeri/album-urutan')->assertOk()
            ->assertSee('<meta property="og:image" content="' . asset('uploads/galeri/sampul.jpg') . '"', false)
            ->assertSee('application/ld+json', false)
            ->getContent();

        $this->assertLessThan(strpos($html, '<video'), strpos($html, 'CaptionUrutanXyz'));
        $this->assertLessThan(strpos($html, 'id="fotoAlbum"'), strpos($html, '<video'));
    }

    public function test_detail_menampilkan_album_lainnya()
    {
        $this->album(['judul' => 'AlbumUtamaXyz', 'slug' => 'album-utama']);
        $this->album(['judul' => 'AlbumLainXyz', 'slug' => 'album-lain']);

        $this->get('/galeri/album-utama')->assertOk()->assertSee('Album Lainnya')->assertSee('AlbumLainXyz');
    }
}
