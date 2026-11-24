<?php

namespace Tests\Feature\Admin;

use App\Models\NewsArticle;
use App\Models\NewsImage;
use App\Models\User;
use Tests\TestCase;

/**
 * Banyak gambar per berita: unggah satu per satu, hapus, urutkan, sampul, dan tampilan publik.
 */
class NewsImageTest extends TestCase
{
    protected function tearDown(): void
    {
        foreach (NewsImage::pluck('gambar')->merge(NewsArticle::pluck('gambar')) as $path) {
            if ($path && strpos($path, 'uploads/berita/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    /** Berita dengan satu gambar pertama yang sungguh ada sebagai file */
    private function beritaDenganSampul(array $atribut = [])
    {
        $berita = NewsArticle::factory()->create($atribut);
        $path = \App\Support\GambarUnggah::simpan($this->fileGambarPalsu('sampul.png', 5), 'berita');
        $berita->gambarBerita()->create(['gambar' => $path, 'urutan' => 1]);
        $berita->update(['gambar' => $path]);

        return $berita->fresh();
    }

    private function unggah($berita, $nama = 'foto.png', $kb = 5)
    {
        return $this->postJson('/admin/news/' . $berita->id . '/images', ['gambar' => $this->fileGambarPalsu($nama, $kb)]);
    }

    // ---------- Struktur data ----------

    public function test_migration_memindahkan_gambar_lama_menjadi_gambar_pertama()
    {
        // Berita dengan kolom gambar tetapi tanpa baris gambar (data lama) dibuatkan baris pertamanya
        $berita = NewsArticle::factory()->create(['gambar' => 'uploads/berita/lama.png']);

        $this->assertSame(0, $berita->gambarBerita()->count());
        $daftar = $berita->daftarGambar();

        $this->assertCount(1, $daftar);
        $this->assertSame('uploads/berita/lama.png', $daftar->first()->gambar);
        $this->assertSame(1, $daftar->first()->urutan);
    }

    public function test_sampul_mengikuti_gambar_urutan_pertama()
    {
        $berita = NewsArticle::factory()->create(['gambar' => 'uploads/berita/a.png']);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/b.png', 'urutan' => 1]);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/a.png', 'urutan' => 2]);

        $berita->rapikanDanSinkronkanSampul();

        $this->assertSame('uploads/berita/b.png', $berita->fresh()->gambar);
    }

    public function test_hapus_berita_menghapus_semua_baris_dan_file_gambarnya()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $this->unggah($berita, 'dua.png')->assertStatus(201);
        $paths = $berita->gambarBerita()->pluck('gambar')->all();
        $this->assertCount(2, $paths);

        $this->delete('/admin/news/' . $berita->id)->assertRedirect('/admin/news');

        $this->assertSame(0, NewsImage::count());
        foreach ($paths as $path) {
            $this->assertFileDoesNotExist(public_path($path));
        }
    }

    // ---------- Endpoint ----------

    public function test_unggah_satu_gambar_tersimpan_di_urutan_terakhir()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();

        $this->unggah($berita)->assertStatus(201)->assertJsonPath('jumlah', 2)->assertJsonPath('maks', 10);

        $gambar = $berita->gambarBerita()->get();
        $this->assertSame([1, 2], $gambar->pluck('urutan')->all());
        $this->assertStringStartsWith('uploads/berita/', $gambar->last()->gambar);
        $this->assertFileExists(public_path($gambar->last()->gambar));
    }

    public function test_file_bukan_gambar_atau_lebih_dari_2mb_ditolak()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();

        $this->postJson('/admin/news/' . $berita->id . '/images', ['gambar' => $this->filePdfPalsu('dok.pdf', 10)])->assertStatus(422);
        $this->unggah($berita, 'besar.png', 2100)->assertStatus(422);
        $this->postJson('/admin/news/' . $berita->id . '/images', [])->assertStatus(422);

        $this->assertSame(1, $berita->gambarBerita()->count());
    }

    public function test_unggahan_ke_11_ditolak()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();

        for ($i = 2; $i <= 10; $i++) {
            $this->unggah($berita, "foto{$i}.png")->assertStatus(201);
        }
        $this->assertSame(10, $berita->gambarBerita()->count());

        $this->unggah($berita, 'kelebihan.png')->assertStatus(422)->assertJsonFragment(['message' => 'Maksimal 10 gambar per berita.']);
        $this->assertSame(10, $berita->gambarBerita()->count());
    }

    public function test_hapus_gambar_menghapus_file_dan_gambar_terakhir_tidak_bisa_dihapus()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $this->unggah($berita)->assertStatus(201);
        $kedua = $berita->gambarBerita()->get()->last();

        $this->deleteJson('/admin/news/' . $berita->id . '/images/' . $kedua->id)->assertOk()->assertJsonPath('jumlah', 1);
        $this->assertFileDoesNotExist(public_path($kedua->gambar));

        $pertama = $berita->gambarBerita()->first();
        $this->deleteJson('/admin/news/' . $berita->id . '/images/' . $pertama->id)->assertStatus(422);
        $this->assertFileExists(public_path($pertama->gambar));
        $this->assertSame(1, $berita->gambarBerita()->count());
    }

    public function test_menghapus_sampul_membuat_gambar_berikutnya_menjadi_sampul()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $this->unggah($berita)->assertStatus(201);
        $pertama = $berita->gambarBerita()->first();
        $kedua = $berita->gambarBerita()->get()->last();

        $this->deleteJson('/admin/news/' . $berita->id . '/images/' . $pertama->id)->assertOk();

        $this->assertSame($kedua->gambar, $berita->fresh()->gambar);
        $this->assertSame(1, $kedua->fresh()->urutan);
    }

    public function test_ubah_urutan_mengganti_sampul_bila_gambar_pertama_berganti()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $this->unggah($berita)->assertStatus(201);
        $pertama = $berita->gambarBerita()->first();
        $kedua = $berita->gambarBerita()->get()->last();

        $this->postJson('/admin/news/' . $berita->id . '/images/' . $kedua->id . '/pindah', ['arah' => 'naik'])
            ->assertOk()->assertJsonPath('images.0.id', $kedua->id)->assertJsonPath('images.0.sampul', true);

        $this->assertSame($kedua->gambar, $berita->fresh()->gambar);

        $this->postJson('/admin/news/' . $berita->id . '/images/' . $kedua->id . '/pindah', ['arah' => 'turun'])->assertOk();
        $this->assertSame($pertama->gambar, $berita->fresh()->gambar);
    }

    public function test_arah_tidak_valid_ditolak()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $gambar = $berita->gambarBerita()->first();

        $this->postJson('/admin/news/' . $berita->id . '/images/' . $gambar->id . '/pindah', ['arah' => 'samping'])->assertStatus(422);
    }

    public function test_gambar_milik_berita_lain_tidak_bisa_dihapus_atau_diurutkan_lewat_url_ini()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $lain = $this->beritaDenganSampul();
        $gambarLain = $lain->gambarBerita()->first();

        $this->deleteJson('/admin/news/' . $berita->id . '/images/' . $gambarLain->id)->assertNotFound();
        $this->postJson('/admin/news/' . $berita->id . '/images/' . $gambarLain->id . '/pindah', ['arah' => 'turun'])->assertNotFound();
        $this->assertDatabaseHas('news_images', ['id' => $gambarLain->id]);
    }

    // ---------- Hak akses ----------

    public function test_sekretariat_hanya_bisa_mengelola_gambar_berita_miliknya()
    {
        $saya = $this->loginSebagai('sekretariat');
        $milikSaya = $this->beritaDenganSampul(['user_id' => $saya->id]);
        $milikLain = $this->beritaDenganSampul(['user_id' => User::factory()->role('editor')->create()->id]);
        $gambarLain = $milikLain->gambarBerita()->first();

        $this->unggah($milikSaya)->assertStatus(201);

        $this->unggah($milikLain)->assertForbidden();
        $this->deleteJson('/admin/news/' . $milikLain->id . '/images/' . $gambarLain->id)->assertForbidden();
        $this->postJson('/admin/news/' . $milikLain->id . '/images/' . $gambarLain->id . '/pindah', ['arah' => 'turun'])->assertForbidden();
        $this->assertSame(1, $milikLain->gambarBerita()->count());
    }

    public function test_editor_dan_superadmin_bisa_mengelola_gambar_semua_berita()
    {
        $pemilik = User::factory()->role('sekretariat')->create();
        $berita = $this->beritaDenganSampul(['user_id' => $pemilik->id]);

        foreach (['editor', 'superadmin'] as $role) {
            $this->loginSebagai($role);
            $this->unggah($berita)->assertStatus(201);
        }
        $this->assertSame(3, $berita->gambarBerita()->count());
    }

    public function test_role_lain_ditolak_di_endpoint_gambar()
    {
        $berita = $this->beritaDenganSampul();
        $this->loginSebagai('perizinan');

        $this->unggah($berita)->assertStatus(403);
    }

    // ---------- Halaman admin ----------

    public function test_halaman_tambah_meminta_sampul_dan_menampilkan_catatan_gambar_tambahan()
    {
        $this->loginSebagai('editor');

        $this->get('/admin/news/create')->assertOk()
            ->assertSee('type="file" name="gambar"', false)
            ->assertSee('dapat diunggah setelah berita disimpan');
    }

    public function test_halaman_ubah_menampilkan_semua_gambar_dengan_label_sampul()
    {
        $this->loginSebagai('editor');
        $berita = $this->beritaDenganSampul();
        $this->unggah($berita)->assertStatus(201);

        $this->get('/admin/news/' . $berita->id . '/edit')->assertOk()
            ->assertSee('pengelolaGambar', false)
            ->assertSee('dataGambarAwal', false)
            ->assertSee('2</span> / 10', false);
    }

    // ---------- Tampilan publik ----------

    public function test_detail_berita_menampilkan_sampul_di_atas_dan_gambar_lain_di_galeri_bawah()
    {
        $berita = NewsArticle::factory()->create(['slug' => 'berita-banyak-foto', 'status' => 'published', 'published_at' => now()->subDay(), 'gambar' => 'uploads/berita/satu.png', 'konten' => '<p>IsiBeritaXyz</p>']);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/satu.png', 'urutan' => 1]);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/dua.png', 'urutan' => 2]);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/tiga.png', 'urutan' => 3]);

        $html = $this->get('/berita/berita-banyak-foto')->assertOk()
            ->assertSee('id="galeriBerita"', false)
            ->assertSee(asset('uploads/berita/dua.png'), false)
            ->assertSee(asset('uploads/berita/tiga.png'), false)
            ->getContent();

        // Sampul di atas isi berita, gambar lain di bawahnya
        $this->assertLessThan(strpos($html, 'IsiBeritaXyz'), strpos($html, 'uploads/berita/satu.png'));
        $this->assertGreaterThan(strpos($html, 'IsiBeritaXyz'), strpos($html, 'uploads/berita/dua.png'));
        // Sampul hanya tampil sekali (tidak diulang di galeri)
        $this->assertSame(1, substr_count($html, 'uploads/berita/satu.png'));
    }

    public function test_detail_berita_dengan_satu_gambar_tanpa_galeri()
    {
        $berita = NewsArticle::factory()->create(['slug' => 'berita-satu-foto', 'status' => 'published', 'published_at' => now()->subDay(), 'gambar' => 'uploads/berita/satu.png']);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/satu.png', 'urutan' => 1]);

        $this->get('/berita/berita-satu-foto')->assertOk()->assertDontSee('id="galeriBerita"', false);
    }

    public function test_beranda_dan_daftar_berita_hanya_memuat_sampul()
    {
        $berita = NewsArticle::factory()->create(['slug' => 'berita-sampul', 'status' => 'published', 'published_at' => now()->subDay(), 'gambar' => 'uploads/berita/sampul.png']);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/sampul.png', 'urutan' => 1]);
        $berita->gambarBerita()->create(['gambar' => 'uploads/berita/tambahan.png', 'urutan' => 2]);

        foreach (['/home', '/berita'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('uploads/berita/sampul.png', false)
                ->assertDontSee('uploads/berita/tambahan.png', false);
        }
    }
}
