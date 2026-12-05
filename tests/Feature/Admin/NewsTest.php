<?php

namespace Tests\Feature\Admin;

use App\Models\NewsArticle;
use Illuminate\Http\UploadedFile;

class NewsTest extends CrudAdminTestCase
{
    protected function tearDown(): void
    {
        // Bersihkan file unggahan yang dibuat selama test
        foreach (NewsArticle::pluck('gambar')->merge(\App\Models\NewsImage::pluck('gambar')) as $path) {
            if ($path && strpos($path, 'uploads/berita/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        foreach (NewsArticle::pluck('video') as $path) {
            if ($path && strpos($path, 'uploads/berita-video/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    private function videoPalsu($nama = 'klip.mp4', $kb = 500)
    {
        return UploadedFile::fake()->create($nama, $kb, 'video/mp4');
    }

    protected function url()
    {
        return '/admin/news';
    }

    protected function modelClass()
    {
        return NewsArticle::class;
    }

    protected function tabel()
    {
        return 'news_articles';
    }

    protected function kolomJudul()
    {
        return 'judul';
    }

    protected function role()
    {
        return 'editor';
    }

    protected function punyaIsActive()
    {
        return false;
    }

    protected function fieldWajib()
    {
        return ['judul', 'kategori', 'ringkasan', 'konten', 'gambar', 'status'];
    }

    /** Saat ubah, gambar boleh dikosongkan (gambar lama dipertahankan) */
    protected function fieldWajibUbah()
    {
        return ['judul', 'kategori', 'ringkasan', 'konten', 'status'];
    }

    protected function dataValid()
    {
        return [
            'judul' => 'Berita Uji',
            'kategori' => 'Berita',
            'ringkasan' => 'Ringkas',
            'konten' => '<p>Isi berita</p>',
            'gambar' => $this->fileGambarPalsu('sampul.png', 10),
            'status' => 'published',
            'slug' => 'berita-uji',
            'penulis' => 'Humas',
            'published_at' => '2026-01-01 10:00:00',
        ];
    }

    protected function dataUpdate($item)
    {
        $data = array_merge($this->dataValid(), ['slug' => $item->slug]);
        unset($data['gambar']);
        return $data;
    }

    public function test_status_hanya_draft_atau_published()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['status' => 'lainnya']))->assertSessionHasErrors('status');
    }

    public function test_slug_harus_unik()
    {
        $this->bikin(['slug' => 'berita-uji']);
        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'berita-uji']))->assertSessionHasErrors('slug');
    }

    public function test_berita_draft_tidak_tampil_di_publik()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['judul' => 'BeritaDraftXyz', 'status' => 'draft', 'slug' => 'berita-draft-xyz']));
        $this->get('/berita')->assertDontSee('BeritaDraftXyz');
    }

    public function test_kategori_hanya_dari_daftar_dropdown()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['kategori' => 'Ketik Sendiri']))->assertSessionHasErrors('kategori');

        foreach (NewsArticle::KATEGORI as $i => $kategori) {
            $this->post($this->url(), array_merge($this->dataValid(), ['kategori' => $kategori, 'slug' => 'berita-uji-' . $i]))
                ->assertSessionHasNoErrors();
        }
        $this->assertSame(count(NewsArticle::KATEGORI), NewsArticle::count());
    }

    public function test_form_menampilkan_dropdown_kategori_dan_tanpa_input_penulis()
    {
        $this->get($this->url() . '/create')->assertOk()
            ->assertSee('<select name="kategori"', false)
            ->assertSee('Bimtek')
            ->assertDontSee('name="penulis"', false);
    }

    public function test_kategori_lama_di_luar_daftar_tetap_muncul_dan_bisa_disimpan_saat_ubah()
    {
        $berita = $this->bikin(['kategori' => 'Kategori Lama']);

        $this->get($this->url() . '/' . $berita->id . '/edit')->assertOk()->assertSee('Kategori Lama');

        $this->put($this->url() . '/' . $berita->id, array_merge($this->dataUpdate($berita), ['kategori' => 'Kategori Lama']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Kategori Lama', $berita->fresh()->kategori);
    }

    public function test_penulis_diisi_otomatis_dengan_nama_user_login_dan_input_penulis_diabaikan()
    {
        $user = $this->loginSebagai('editor', ['name' => 'Operator Humas Uji']);

        $this->post($this->url(), array_merge($this->dataValid(), ['penulis' => 'Penulis Palsu']))->assertSessionHasNoErrors();

        $this->assertSame('Operator Humas Uji', NewsArticle::first()->penulis);
    }

    public function test_ubah_berita_tidak_mengganti_penulis_asli()
    {
        $berita = $this->bikin(['penulis' => 'Penulis Asli']);
        $this->loginSebagai('editor', ['name' => 'Pengedit Lain']);

        $this->put($this->url() . '/' . $berita->id, array_merge($this->dataUpdate($berita), ['penulis' => 'Palsu']))->assertSessionHasNoErrors();

        $this->assertSame('Penulis Asli', $berita->fresh()->penulis);
    }

    public function test_simpan_dengan_gambar_menyimpan_file_dan_path_relatif()
    {
        $this->post($this->url(), $this->dataValid())->assertRedirect($this->url())->assertSessionHasNoErrors();

        $berita = NewsArticle::where('slug', 'berita-uji')->first();
        $this->assertStringStartsWith('uploads/berita/', $berita->gambar);
        $this->assertStringNotContainsString('http', $berita->gambar);
        $this->assertFileExists(public_path($berita->gambar));
    }

    public function test_gambar_bukan_gambar_atau_lebih_dari_2mb_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->filePdfPalsu('dok.pdf', 10)]))
            ->assertSessionHasErrors('gambar');

        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->fileGambarPalsu('besar.png', 2100)]))
            ->assertSessionHasErrors('gambar');

        $this->assertSame(0, NewsArticle::count());
    }

    public function test_url_gambar_tidak_lagi_diterima()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => 'https://images.unsplash.com/foto.jpg']))
            ->assertSessionHasErrors('gambar');
    }

    public function test_ubah_tanpa_gambar_baru_mempertahankan_gambar_lama()
    {
        $berita = $this->bikin(['gambar' => 'uploads/berita/tetap.png']);

        $this->put($this->url() . '/' . $berita->id, $this->dataUpdate($berita))->assertRedirect($this->url());

        $this->assertSame('uploads/berita/tetap.png', $berita->fresh()->gambar);
    }

    public function test_simpan_membuat_gambar_pertama_sebagai_sampul()
    {
        $this->post($this->url(), $this->dataValid());
        $berita = NewsArticle::first();

        $this->assertSame(1, $berita->gambarBerita()->count());
        $this->assertSame($berita->gambar, $berita->gambarBerita()->first()->gambar);
    }

    public function test_form_ubah_menampilkan_pengelola_gambar_bukan_input_file()
    {
        $this->post($this->url(), $this->dataValid());
        $berita = NewsArticle::first();

        $this->get($this->url() . '/' . $berita->id . '/edit')->assertOk()
            ->assertSee('pengelolaGambar', false)
            ->assertSee('Sampul')
            ->assertDontSee('name="gambar"', false);
    }

    public function test_hapus_berita_menghapus_file_gambar()
    {
        $this->post($this->url(), $this->dataValid());
        $berita = NewsArticle::first();
        $path = $berita->gambar;

        $this->delete($this->url() . '/' . $berita->id)->assertRedirect($this->url());

        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_hapus_berita_dengan_url_lama_tidak_error()
    {
        $berita = $this->bikin(['gambar' => 'https://images.unsplash.com/foto.jpg']);

        $this->delete($this->url() . '/' . $berita->id)->assertRedirect($this->url());

        $this->assertDatabaseMissing('news_articles', ['id' => $berita->id]);
    }

    public function test_konten_kosong_dari_editor_ditolak()
    {
        foreach (['<p><br></p>', '<p></p>', '<p>&nbsp;</p>'] as $kosong) {
            $this->post($this->url(), array_merge($this->dataValid(), ['konten' => $kosong]))
                ->assertSessionHasErrors('konten');
        }
        $this->assertSame(0, NewsArticle::count());
    }

    public function test_konten_html_dari_editor_tersimpan_dan_tampil_di_halaman_detail()
    {
        $konten = '<h2>SubjudulXyz</h2><p>Teks <strong>tebal</strong> dan <a href="https://contoh.go.id">tautan</a></p><ul><li>PoinSatuXyz</li></ul>';
        $this->post($this->url(), array_merge($this->dataValid(), ['konten' => $konten]));

        $this->get('/berita/berita-uji')->assertOk()
            ->assertSee('<h2>SubjudulXyz</h2>', false)
            ->assertSee('<strong>tebal</strong>', false)
            ->assertSee('<li>PoinSatuXyz</li>', false);
    }

    public function test_nbsp_dari_editor_diganti_spasi_biasa_agar_teks_bisa_turun_baris()
    {
        $konten = '<p>Kementerian&nbsp;Investasi&nbsp;dan&nbsp;Hilirisasi&nbsp;meluncurkan&nbsp;Desk</p>';
        $this->post($this->url(), array_merge($this->dataValid(), ['konten' => $konten]))->assertSessionHasNoErrors();

        // Tersimpan sebagai spasi biasa
        $this->assertSame('<p>Kementerian Investasi dan Hilirisasi meluncurkan Desk</p>', NewsArticle::first()->konten);
    }

    public function test_halaman_detail_menampilkan_konten_lama_ber_nbsp_dengan_spasi_biasa()
    {
        $this->bikin(['slug' => 'berita-nbsp', 'status' => 'published', 'published_at' => now()->subDay(), 'konten' => '<p>Satu&nbsp;dua&nbsp;tiga</p>']);

        $this->get('/berita/berita-nbsp')->assertOk()
            ->assertSee('<p>Satu dua tiga</p>', false)
            ->assertDontSee('&nbsp;', false);
    }

    public function test_script_dan_event_di_konten_tidak_dijalankan_di_halaman_publik()
    {
        $konten = '<p onclick="alert(1)">Aman</p><script>alert(2)</script><a href="javascript:alert(3)">x</a>';
        $this->post($this->url(), array_merge($this->dataValid(), ['konten' => $konten]));

        $this->get('/berita/berita-uji')->assertOk()
            ->assertDontSee('<script>alert(2)</script>', false)
            ->assertDontSee('onclick', false)
            ->assertDontSee('javascript:', false);
    }

    public function test_form_memakai_upload_file_dan_editor_quill()
    {
        $this->get($this->url() . '/create')->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee('type="file" name="gambar"', false)
            ->assertSee('editorKonten', false)
            ->assertSee('quill@2.0.3', false);
    }

    public function test_gambar_publik_memakai_path_upload_atau_url_lama()
    {
        $this->bikin(['judul' => 'BeritaUploadXyz', 'slug' => 'berita-upload-xyz', 'gambar' => 'uploads/berita/foto.png', 'status' => 'published', 'published_at' => now()->subDay()]);
        $this->bikin(['judul' => 'BeritaUrlLamaXyz', 'slug' => 'berita-url-lama-xyz', 'gambar' => 'https://images.unsplash.com/lama.jpg', 'status' => 'published', 'published_at' => now()->subDay()]);

        $this->get('/berita')->assertOk()
            ->assertSee(asset('uploads/berita/foto.png'), false)
            ->assertSee('https://images.unsplash.com/lama.jpg', false);
    }

    public function test_tambah_berita_dengan_video_menyimpan_file_dan_path()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]))->assertSessionHasNoErrors();

        $berita = NewsArticle::first();
        $this->assertStringStartsWith('uploads/berita-video/', $berita->video);
        $this->assertStringEndsWith('.mp4', $berita->video);
        $this->assertFileExists(public_path($berita->video));
        $this->assertSame(asset($berita->video), $berita->video_url);
    }

    public function test_tambah_berita_tanpa_video_tetap_berhasil()
    {
        $this->post($this->url(), $this->dataValid())->assertSessionHasNoErrors();

        $this->assertNull(NewsArticle::first()->video);
        $this->assertNull(NewsArticle::first()->video_url);
    }

    public function test_video_selain_mp4_atau_lebih_dari_50mb_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => UploadedFile::fake()->create('klip.avi', 100, 'video/x-msvideo')]))
            ->assertSessionHasErrors('video');
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => UploadedFile::fake()->image('foto.jpg')]))
            ->assertSessionHasErrors('video');
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu('besar.mp4', 51300)]))
            ->assertSessionHasErrors('video');

        $this->assertSame(0, NewsArticle::count());
    }

    public function test_kirim_lewat_ajax_mengembalikan_json_redirect()
    {
        $this->postJson($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]))
            ->assertOk()
            ->assertJson(['redirect' => url('/admin/news')]);

        $this->assertNotNull(NewsArticle::first()->video);
    }

    public function test_kirim_lewat_ajax_dengan_video_salah_mengembalikan_422()
    {
        $this->postJson($this->url(), array_merge($this->dataValid(), ['video' => UploadedFile::fake()->create('klip.avi', 100, 'video/x-msvideo')]))
            ->assertStatus(422)
            ->assertJsonValidationErrors('video');
    }

    public function test_ubah_dengan_video_baru_menghapus_video_lama()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]));
        $berita = NewsArticle::first();
        $lama = $berita->video;

        $this->put($this->url() . '/' . $berita->id, array_merge($this->dataUpdate($berita), ['video' => $this->videoPalsu('baru.mp4')]))
            ->assertSessionHasNoErrors();

        $berita = $berita->fresh();
        $this->assertNotSame($lama, $berita->video);
        $this->assertFileDoesNotExist(public_path($lama));
        $this->assertFileExists(public_path($berita->video));
    }

    public function test_centang_hapus_video_mengosongkan_kolom_dan_menghapus_file()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]));
        $berita = NewsArticle::first();
        $lama = $berita->video;

        $this->put($this->url() . '/' . $berita->id, array_merge($this->dataUpdate($berita), ['hapus_video' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertNull($berita->fresh()->video);
        $this->assertFileDoesNotExist(public_path($lama));
    }

    public function test_ubah_tanpa_menyentuh_video_mempertahankannya()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]));
        $berita = NewsArticle::first();
        $lama = $berita->video;

        $this->put($this->url() . '/' . $berita->id, $this->dataUpdate($berita))->assertSessionHasNoErrors();

        $this->assertSame($lama, $berita->fresh()->video);
        $this->assertFileExists(public_path($lama));
    }

    public function test_hapus_berita_menghapus_file_video()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['video' => $this->videoPalsu()]));
        $berita = NewsArticle::first();
        $path = $berita->video;

        $this->delete($this->url() . '/' . $berita->id)->assertRedirect($this->url());

        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_form_menampilkan_kolom_video_dan_overlay_progres()
    {
        $this->get($this->url() . '/create')->assertOk()
            ->assertSee('name="video"', false)
            ->assertSee('overlayUnggah', false);
    }

    public function test_daftar_menandai_berita_yang_punya_video()
    {
        $this->bikin(['judul' => 'BeritaBerVideo', 'video' => 'uploads/berita-video/x.mp4']);

        $this->get($this->url())->assertOk()->assertSee('Berita ini punya video');
    }
}
