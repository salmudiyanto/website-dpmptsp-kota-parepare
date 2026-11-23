<?php

namespace Tests\Feature\Admin;

use App\Models\Download;
use App\Models\Gallery;
use App\Models\NewsArticle;
use App\Models\User;
use Tests\TestCase;

/**
 * Role Sekretariat: dokumen di menu Unduhan (kategori sekretariat), serta berita dan galeri milik sendiri.
 */
class SekretariatTest extends TestCase
{
    private $dibuat = [];

    protected function tearDown(): void
    {
        foreach (Download::pluck('file_path') as $path) {
            if ($path && strpos($path, 'uploads/downloads/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        foreach (NewsArticle::pluck('gambar')->merge(Gallery::pluck('gambar')) as $path) {
            if ($path && (strpos($path, 'uploads/berita/') === 0 || strpos($path, 'uploads/galeri/') === 0) && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    private function pdf($nama = 'renja.pdf', $kb = 100)
    {
        return \Illuminate\Http\UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }

    private function dataDokumen(array $ubah = [])
    {
        return array_merge([
            'judul' => 'Renja 2026',
            'kategori' => 'Renja',
            'tanggal_publikasi' => '2026-01-15',
            'file_upload' => $this->pdf(),
            'is_active' => '1',
        ], $ubah);
    }

    // ---------- 5. Role ----------

    public function test_superadmin_bisa_membuat_user_sekretariat()
    {
        $this->loginSebagai('superadmin');

        $this->post('/admin/users', ['name' => 'Staf Sekretariat', 'email' => 'sek@example.com', 'password' => 'rahasia123', 'role' => 'sekretariat'])
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'sek@example.com')->first();
        $this->assertSame('sekretariat', $user->role);
        $this->assertSame('Sekretariat', $user->role_label);
    }

    public function test_form_user_menyediakan_pilihan_sekretariat()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin/users/create')->assertOk()->assertSee('value="sekretariat"', false);
    }

    public function test_sekretariat_bisa_membuka_dashboard()
    {
        $this->loginSebagai('sekretariat');
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_sekretariat_ditolak_di_menu_lain()
    {
        $this->loginSebagai('sekretariat');

        foreach (['/admin/settings', '/admin/complaints', '/admin/service-apps', '/admin/permits', '/admin/investment-projects', '/admin/users', '/admin/announcements', '/admin/faqs', '/admin/partners', '/admin/about'] as $url) {
            $this->get($url)->assertRedirect(route('admin.dashboard'));
        }
    }

    // ---------- 6. Dokumen di Unduhan ----------

    public function test_sekretariat_bisa_menambah_dokumen_renja_pdf_dan_melihatnya()
    {
        $this->loginSebagai('sekretariat');

        $this->post('/admin/downloads', $this->dataDokumen())->assertRedirect('/admin/downloads')->assertSessionHasNoErrors();

        $doc = Download::where('judul', 'Renja 2026')->first();
        $this->assertSame('Renja', $doc->kategori);
        $this->assertStringStartsWith('uploads/downloads/', $doc->file_path);
        $this->assertFileExists(public_path($doc->file_path));
        $this->get('/admin/downloads')->assertOk()->assertSee('Renja 2026');
    }

    public function test_sekretariat_tidak_melihat_dokumen_perizinan_dan_ditolak_403()
    {
        $this->loginSebagai('sekretariat');
        $formulir = Download::factory()->create(['judul' => 'FormulirPerizinanXyz', 'kategori' => 'Formulir']);

        $this->get('/admin/downloads')->assertOk()->assertDontSee('FormulirPerizinanXyz');
        $this->get('/admin/downloads/' . $formulir->id . '/edit')->assertForbidden();
        $this->put('/admin/downloads/' . $formulir->id, $this->dataDokumen())->assertForbidden();
        $this->delete('/admin/downloads/' . $formulir->id)->assertForbidden();
        $this->assertDatabaseHas('downloads', ['id' => $formulir->id]);
    }

    public function test_perizinan_tidak_melihat_dokumen_sekretariat_dan_ditolak_403()
    {
        $this->loginSebagai('perizinan');
        $renja = Download::factory()->create(['judul' => 'RenjaRahasiaXyz', 'kategori' => 'Renja']);

        $this->get('/admin/downloads')->assertOk()->assertDontSee('RenjaRahasiaXyz');
        $this->get('/admin/downloads/' . $renja->id . '/edit')->assertForbidden();
        $this->put('/admin/downloads/' . $renja->id, $this->dataDokumen(['kategori' => 'Formulir']))->assertForbidden();
        $this->delete('/admin/downloads/' . $renja->id)->assertForbidden();
        $this->assertDatabaseHas('downloads', ['id' => $renja->id]);
    }

    public function test_kategori_di_luar_kelompok_ditolak_validasi()
    {
        $this->loginSebagai('sekretariat');
        $this->post('/admin/downloads', $this->dataDokumen(['kategori' => 'Formulir']))->assertSessionHasErrors('kategori');

        $this->loginSebagai('perizinan');
        $this->post('/admin/downloads', $this->dataDokumen(['kategori' => 'Renja']))->assertSessionHasErrors('kategori');

        $this->assertSame(0, Download::count());
    }

    public function test_dokumen_sekretariat_wajib_pdf_maksimal_10mb()
    {
        $this->loginSebagai('sekretariat');

        $this->post('/admin/downloads', $this->dataDokumen(['file_upload' => \Illuminate\Http\UploadedFile::fake()->create('renja.docx', 100)]))
            ->assertSessionHasErrors('file_upload');
        $this->post('/admin/downloads', $this->dataDokumen(['file_upload' => $this->pdf('besar.pdf', 10300)]))
            ->assertSessionHasErrors('file_upload');
        $this->post('/admin/downloads', $this->dataDokumen(['file_upload' => null]))
            ->assertSessionHasErrors('file_upload');

        $this->assertSame(0, Download::count());
    }

    public function test_tautan_eksternal_diabaikan_untuk_dokumen_sekretariat()
    {
        $this->loginSebagai('sekretariat');

        $this->post('/admin/downloads', $this->dataDokumen(['file_path' => 'https://contoh.test/renja.pdf']))->assertSessionHasNoErrors();

        $this->assertStringStartsWith('uploads/downloads/', Download::first()->file_path);
    }

    public function test_sekretariat_bisa_ubah_dan_hapus_dokumennya()
    {
        $this->loginSebagai('sekretariat');
        $this->post('/admin/downloads', $this->dataDokumen())->assertSessionHasNoErrors();
        $doc = Download::first();

        $this->put('/admin/downloads/' . $doc->id, ['judul' => 'Renja Revisi', 'kategori' => 'Renstra', 'tanggal_publikasi' => '2026-02-01'])
            ->assertRedirect('/admin/downloads')->assertSessionHasNoErrors();
        $this->assertSame('Renja Revisi', $doc->fresh()->judul);
        $this->assertSame($doc->file_path, $doc->fresh()->file_path);

        $this->delete('/admin/downloads/' . $doc->id)->assertRedirect('/admin/downloads');
        $this->assertDatabaseMissing('downloads', ['id' => $doc->id]);
    }

    public function test_superadmin_mengelola_semua_dokumen()
    {
        $this->loginSebagai('superadmin');
        $formulir = Download::factory()->create(['kategori' => 'Formulir']);
        $renja = Download::factory()->create(['kategori' => 'Renja']);

        $this->get('/admin/downloads/' . $formulir->id . '/edit')->assertOk();
        $this->get('/admin/downloads/' . $renja->id . '/edit')->assertOk();
        $this->post('/admin/downloads', $this->dataDokumen(['judul' => 'RenjaSuper']))->assertSessionHasNoErrors();
    }

    public function test_dropdown_kategori_sesuai_role()
    {
        $this->loginSebagai('sekretariat');
        $this->get('/admin/downloads/create')->assertOk()->assertSee('<option value="LKPJ"', false)->assertDontSee('<option value="Standar Pelayanan"', false);

        $this->loginSebagai('perizinan');
        $this->get('/admin/downloads/create')->assertOk()->assertSee('<option value="Standar Pelayanan"', false)->assertDontSee('<option value="LKPJ"', false);
    }

    // ---------- 7. Tampilan publik ----------

    public function test_dokumen_sekretariat_tampil_di_blok_tersendiri_dan_tidak_di_daftar_umum()
    {
        Download::factory()->create(['judul' => 'LKPJTampilXyz', 'kategori' => 'LKPJ']);
        Download::factory()->create(['judul' => 'FormulirUmumXyz', 'kategori' => 'Formulir']);
        Download::factory()->nonaktif()->create(['judul' => 'RenjaNonaktifXyz', 'kategori' => 'Renja']);

        $html = $this->get('/unduhan')->assertOk()
            ->assertSee('Dokumen Perencanaan & Pelaporan', false)
            ->assertSee('LKPJTampilXyz')
            ->assertSee('FormulirUmumXyz')
            ->assertDontSee('RenjaNonaktifXyz')
            ->getContent();

        // Dokumen sekretariat hanya muncul sekali (di blok sendiri, bukan juga di daftar umum)
        $this->assertSame(1, substr_count($html, 'LKPJTampilXyz'));
    }

    public function test_blok_perencanaan_tersembunyi_tanpa_dokumen_sekretariat()
    {
        Download::factory()->create(['kategori' => 'Formulir']);

        $this->get('/unduhan')->assertOk()->assertDontSee('Dokumen Perencanaan', false);
    }

    // ---------- 8. Berita dan Galeri milik sendiri ----------

    private function dataBerita(array $ubah = [])
    {
        return array_merge([
            'judul' => 'Berita Sekretariat',
            'kategori' => 'Pengumuman',
            'ringkasan' => 'Ringkas',
            'konten' => '<p>Isi berita</p>',
            'gambar' => $this->fileGambarPalsu('sampul.png', 10),
            'status' => 'published',
        ], $ubah);
    }

    private function dataGaleri(array $ubah = [])
    {
        return array_merge([
            'judul' => 'Foto Sekretariat',
            'kategori' => 'Kegiatan',
            'gambar' => $this->fileGambarPalsu('foto.png', 10),
        ], $ubah);
    }

    public function test_sekretariat_menambah_berita_dan_galeri_dengan_pembuat_terisi()
    {
        $user = $this->loginSebagai('sekretariat', ['name' => 'Staf Sekretariat']);

        $this->post('/admin/news', $this->dataBerita())->assertSessionHasNoErrors();
        $this->post('/admin/galleries', $this->dataGaleri())->assertSessionHasNoErrors();

        $this->assertSame($user->id, NewsArticle::first()->user_id);
        $this->assertSame('Staf Sekretariat', NewsArticle::first()->penulis);
        $this->assertSame($user->id, Gallery::first()->user_id);
    }

    public function test_daftar_berita_dan_galeri_sekretariat_hanya_miliknya()
    {
        $saya = $this->loginSebagai('sekretariat');
        $lain = User::factory()->role('sekretariat')->create();
        NewsArticle::factory()->create(['judul' => 'BeritaSayaXyz', 'user_id' => $saya->id]);
        NewsArticle::factory()->create(['judul' => 'BeritaLainXyz', 'user_id' => $lain->id]);
        NewsArticle::factory()->create(['judul' => 'BeritaLamaXyz', 'user_id' => null]);
        Gallery::factory()->create(['judul' => 'FotoSayaXyz', 'user_id' => $saya->id]);
        Gallery::factory()->create(['judul' => 'FotoLainXyz', 'user_id' => $lain->id]);

        $this->get('/admin/news')->assertOk()->assertSee('BeritaSayaXyz')->assertDontSee('BeritaLainXyz')->assertDontSee('BeritaLamaXyz');
        $this->get('/admin/galleries')->assertOk()->assertSee('FotoSayaXyz')->assertDontSee('FotoLainXyz');
    }

    public function test_sekretariat_403_saat_ubah_atau_hapus_milik_orang_lain_atau_data_lama()
    {
        $this->loginSebagai('sekretariat');
        $lain = User::factory()->role('editor')->create();

        foreach ([$lain->id, null] as $pemilik) {
            $berita = NewsArticle::factory()->create(['user_id' => $pemilik]);
            $foto = Gallery::factory()->create(['user_id' => $pemilik]);

            $this->get('/admin/news/' . $berita->id . '/edit')->assertForbidden();
            $this->put('/admin/news/' . $berita->id, $this->dataBerita(['slug' => $berita->slug]))->assertForbidden();
            $this->delete('/admin/news/' . $berita->id)->assertForbidden();
            $this->get('/admin/galleries/' . $foto->id . '/edit')->assertForbidden();
            $this->put('/admin/galleries/' . $foto->id, $this->dataGaleri())->assertForbidden();
            $this->delete('/admin/galleries/' . $foto->id)->assertForbidden();

            $this->assertDatabaseHas('news_articles', ['id' => $berita->id]);
            $this->assertDatabaseHas('galleries', ['id' => $foto->id]);
        }
    }

    public function test_sekretariat_bisa_ubah_dan_hapus_miliknya()
    {
        $saya = $this->loginSebagai('sekretariat');
        $berita = NewsArticle::factory()->create(['judul' => 'Lama', 'user_id' => $saya->id]);
        $foto = Gallery::factory()->create(['user_id' => $saya->id]);

        $this->put('/admin/news/' . $berita->id, $this->dataBerita(['judul' => 'Baru', 'slug' => $berita->slug, 'gambar' => null]))
            ->assertRedirect('/admin/news')->assertSessionHasNoErrors();
        $this->assertSame('Baru', $berita->fresh()->judul);

        $this->delete('/admin/news/' . $berita->id)->assertRedirect('/admin/news');
        $this->delete('/admin/galleries/' . $foto->id)->assertRedirect('/admin/galleries');
        $this->assertDatabaseMissing('news_articles', ['id' => $berita->id]);
        $this->assertDatabaseMissing('galleries', ['id' => $foto->id]);
    }

    public function test_editor_dan_superadmin_tetap_mengelola_semua_berita_dan_galeri()
    {
        $pemilik = User::factory()->role('sekretariat')->create();
        $berita = NewsArticle::factory()->create(['user_id' => $pemilik->id]);
        $foto = Gallery::factory()->create(['user_id' => $pemilik->id]);

        foreach (['editor', 'superadmin'] as $role) {
            $this->loginSebagai($role);
            $this->get('/admin/news/' . $berita->id . '/edit')->assertOk();
            $this->get('/admin/galleries/' . $foto->id . '/edit')->assertOk();
            $this->get('/admin/news')->assertOk();
        }
    }

    public function test_sekretariat_ditolak_di_pengumuman_dan_faq()
    {
        $this->loginSebagai('sekretariat');

        $this->get('/admin/announcements')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/faqs')->assertRedirect(route('admin.dashboard'));
    }

    // ---------- 9. Sidebar ----------

    public function test_sidebar_sekretariat_hanya_berisi_menu_miliknya()
    {
        $this->loginSebagai('sekretariat');

        $this->get('/admin/dashboard')->assertOk()
            ->assertSee(route('admin.downloads.index'), false)
            ->assertSee(route('admin.news.index'), false)
            ->assertSee(route('admin.galleries.index'), false)
            ->assertDontSee(route('admin.settings.index'), false)
            ->assertDontSee(route('admin.complaints.index'), false)
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.announcements.index'), false)
            ->assertDontSee(route('admin.faqs.index'), false);
    }

    public function test_sidebar_role_lain_tidak_berubah()
    {
        $this->loginSebagai('perizinan');
        $this->get('/admin/dashboard')->assertOk()->assertSee(route('admin.downloads.index'), false)->assertDontSee('Dokumen Sekretariat');

        $this->loginSebagai('editor');
        $this->get('/admin/dashboard')->assertOk()->assertSee(route('admin.announcements.index'), false)->assertDontSee('Dokumen Sekretariat');
    }
}
