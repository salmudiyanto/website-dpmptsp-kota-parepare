<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\GalleryMedia;

class GalleryTest extends CrudAdminTestCase
{
    protected function tearDown(): void
    {
        // Bersihkan file unggahan yang dibuat selama test
        foreach (Gallery::pluck('gambar')->merge(GalleryMedia::pluck('berkas')) as $path) {
            if ($path && (strpos($path, 'uploads/galeri/') === 0 || strpos($path, 'uploads/galeri-video/') === 0) && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    protected function url()
    {
        return '/admin/galleries';
    }

    protected function modelClass()
    {
        return Gallery::class;
    }

    protected function tabel()
    {
        return 'galleries';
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
        return true;
    }

    protected function fieldWajib()
    {
        return ['judul', 'kategori', 'gambar'];
    }

    /** Saat ubah, foto boleh dikosongkan (foto lama dipertahankan) */
    protected function fieldWajibUbah()
    {
        return ['judul', 'kategori'];
    }

    protected function dataValid()
    {
        return [
            'judul' => 'Kegiatan Uji',
            'kategori' => 'Pelayanan',
            'gambar' => $this->fileGambarPalsu('foto.png', 10),
            'urutan' => 1,
        ];
    }

    protected function dataUpdate($item)
    {
        $data = $this->dataValid();
        unset($data['gambar']);
        return $data;
    }

    public function test_kategori_hanya_dari_daftar_dropdown()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['kategori' => 'Ketik Sendiri']))->assertSessionHasErrors('kategori');

        foreach (Gallery::KATEGORI as $i => $kategori) {
            $this->post($this->url(), array_merge($this->dataValid(), ['kategori' => $kategori, 'judul' => 'Foto ' . $i]))
                ->assertSessionHasNoErrors();
        }
        $this->assertSame(count(Gallery::KATEGORI), Gallery::count());
    }

    public function test_form_menampilkan_dropdown_kategori()
    {
        $this->get($this->url() . '/create')->assertOk()
            ->assertSee('<select name="kategori"', false)
            ->assertSee('Pendampingan');
    }

    public function test_kategori_lama_di_luar_daftar_tetap_bisa_disimpan_saat_ubah()
    {
        $foto = $this->bikin(['kategori' => 'Kategori Lama']);

        $this->get($this->url() . '/' . $foto->id . '/edit')->assertOk()->assertSee('Kategori Lama');
        $this->put($this->url() . '/' . $foto->id, array_merge($this->dataUpdate($foto), ['kategori' => 'Kategori Lama']))
            ->assertSessionHasNoErrors();
    }

    // Menambah album mengarahkan ke halaman ubah (untuk menambah foto dan video), bukan ke daftar
    public function test_simpan_data_valid()
    {
        $this->post($this->url(), $this->dataValid())->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('galleries', ['judul' => 'Kegiatan Uji']);
    }

    public function test_simpan_hanya_dengan_field_wajib_tidak_error()
    {
        $data = array_intersect_key($this->dataValid(), array_flip($this->fieldWajib()));

        $this->post($this->url(), $data)->assertSessionHasNoErrors();
        $this->assertSame(1, Gallery::count());
    }

    public function test_tambah_album_mengarah_ke_halaman_ubah_dan_membuat_slug_otomatis()
    {
        $res = $this->post($this->url(), $this->dataValid());

        $album = Gallery::where('judul', 'Kegiatan Uji')->first();
        $res->assertRedirect(route('admin.galleries.edit', $album->id));
        $this->assertSame('kegiatan-uji', $album->slug);
    }

    public function test_slug_kembar_dibuat_unik_dan_slug_manual_harus_unik_dan_valid()
    {
        $this->post($this->url(), $this->dataValid());
        $this->post($this->url(), $this->dataValid());
        $this->assertSame(['kegiatan-uji', 'kegiatan-uji-2'], Gallery::orderBy('id')->pluck('slug')->all());

        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'kegiatan-uji']))->assertSessionHasErrors('slug');
        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'Slug Salah!']))->assertSessionHasErrors('slug');
    }

    public function test_caption_disimpan_dan_dibatasi_5000_karakter()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['caption' => "Paragraf satu\n\nParagraf dua"]))->assertSessionHasNoErrors();
        $this->assertSame("Paragraf satu\n\nParagraf dua", Gallery::first()->caption);

        $this->post($this->url(), array_merge($this->dataValid(), ['judul' => 'Lain', 'caption' => str_repeat('a', 5001)]))->assertSessionHasErrors('caption');
    }

    public function test_simpan_membuat_foto_pertama_sebagai_sampul_dengan_path_relatif()
    {
        $this->post($this->url(), $this->dataValid())->assertSessionHasNoErrors();

        $album = Gallery::first();
        $this->assertStringStartsWith('uploads/galeri/', $album->gambar);
        $this->assertFileExists(public_path($album->gambar));
        $this->assertSame(1, $album->fotoMedia()->count());
        $this->assertSame($album->gambar, $album->fotoMedia()->first()->berkas);
        $this->assertSame(1, $album->fotoMedia()->first()->urutan);
    }

    public function test_foto_bukan_gambar_lebih_dari_2mb_atau_berupa_url_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->filePdfPalsu('dok.pdf', 10)]))->assertSessionHasErrors('gambar');
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->fileGambarPalsu('besar.png', 2100)]))->assertSessionHasErrors('gambar');
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => 'https://images.unsplash.com/foto.jpg']))->assertSessionHasErrors('gambar');

        $this->assertSame(0, Gallery::count());
    }

    public function test_ubah_tidak_mengganti_foto_dan_mempertahankan_sampul()
    {
        $album = $this->bikin(['gambar' => 'uploads/galeri/tetap.png']);

        $data = array_merge($this->dataUpdate($album), ['gambar' => $this->fileGambarPalsu('baru.png', 10)]);
        $this->put($this->url() . '/' . $album->id, $data)->assertRedirect($this->url());

        $this->assertSame('uploads/galeri/tetap.png', $album->fresh()->gambar);
    }

    public function test_ubah_slug_harus_unik_dan_slug_kosong_mempertahankan_slug_lama()
    {
        $a = $this->bikin(['slug' => 'album-a']);
        $b = $this->bikin(['slug' => 'album-b']);

        $this->put($this->url() . '/' . $b->id, array_merge($this->dataUpdate($b), ['slug' => 'album-a']))->assertSessionHasErrors('slug');
        $this->put($this->url() . '/' . $b->id, array_merge($this->dataUpdate($b), ['slug' => 'album-b']))->assertSessionHasNoErrors();
        $this->put($this->url() . '/' . $b->id, array_merge($this->dataUpdate($b), ['slug' => '']))->assertSessionHasNoErrors();
        $this->assertSame('album-b', $b->fresh()->slug);
    }

    public function test_form_ubah_menampilkan_pengelola_isi_album_dan_form_tambah_tidak()
    {
        $album = $this->bikin();

        $this->get($this->url() . '/' . $album->id . '/edit')->assertOk()
            ->assertSee('id="isiAlbum"', false)
            ->assertSee('overlayUnggah', false);
        $this->get($this->url() . '/create')->assertOk()->assertDontSee('id="isiAlbum"', false);
    }

    public function test_daftar_admin_menampilkan_jumlah_foto_dan_video()
    {
        $album = $this->bikin(['judul' => 'AlbumJumlahXyz']);
        $album->media()->create(['jenis' => 'video', 'berkas' => 'uploads/galeri-video/a.mp4', 'urutan' => 1]);

        $this->get($this->url())->assertOk()->assertSee('AlbumJumlahXyz')->assertSee('1 foto')->assertSee('1 video');
    }

    public function test_hapus_album_menghapus_semua_file_foto_dan_video()
    {
        $this->post($this->url(), $this->dataValid());
        $album = Gallery::first();
        $album->media()->create(['jenis' => 'video', 'berkas' => 'uploads/galeri-video/uji-hapus.mp4', 'urutan' => 1]);
        @mkdir(public_path('uploads/galeri-video'), 0777, true);
        file_put_contents(public_path('uploads/galeri-video/uji-hapus.mp4'), 'x');
        $foto = $album->gambar;

        $this->delete($this->url() . '/' . $album->id)->assertRedirect($this->url());

        $this->assertFileDoesNotExist(public_path($foto));
        $this->assertFileDoesNotExist(public_path('uploads/galeri-video/uji-hapus.mp4'));
        $this->assertSame(0, GalleryMedia::count());
    }

    public function test_form_memakai_upload_file()
    {
        $this->get($this->url() . '/create')->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee('type="file" name="gambar"', false);
    }

    public function test_galeri_beranda_menampilkan_foto_dari_path_upload()
    {
        $this->bikin(['judul' => 'FotoUploadXyz', 'gambar' => 'uploads/galeri/foto.png', 'is_active' => true]);

        $this->get('/home')->assertOk()
            ->assertSee(asset('uploads/galeri/foto.png'), false);
    }
}
