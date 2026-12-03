<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;

class GalleryTest extends CrudAdminTestCase
{
    protected function tearDown(): void
    {
        // Bersihkan file unggahan yang dibuat selama test
        foreach (Gallery::pluck('gambar') as $path) {
            if ($path && strpos($path, 'uploads/galeri/') === 0 && is_file(public_path($path))) {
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

    public function test_simpan_dengan_foto_menyimpan_file_dan_path_relatif()
    {
        $this->post($this->url(), $this->dataValid())->assertRedirect($this->url())->assertSessionHasNoErrors();

        $foto = Gallery::where('judul', 'Kegiatan Uji')->first();
        $this->assertStringStartsWith('uploads/galeri/', $foto->gambar);
        $this->assertFileExists(public_path($foto->gambar));
    }

    public function test_foto_bukan_gambar_lebih_dari_2mb_atau_berupa_url_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->filePdfPalsu('dok.pdf', 10)]))->assertSessionHasErrors('gambar');
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => $this->fileGambarPalsu('besar.png', 2100)]))->assertSessionHasErrors('gambar');
        $this->post($this->url(), array_merge($this->dataValid(), ['gambar' => 'https://images.unsplash.com/foto.jpg']))->assertSessionHasErrors('gambar');

        $this->assertSame(0, Gallery::count());
    }

    public function test_ubah_tanpa_foto_baru_mempertahankan_foto_lama()
    {
        $foto = $this->bikin(['gambar' => 'uploads/galeri/tetap.png']);

        $this->put($this->url() . '/' . $foto->id, $this->dataUpdate($foto))->assertRedirect($this->url());

        $this->assertSame('uploads/galeri/tetap.png', $foto->fresh()->gambar);
    }

    public function test_ubah_dengan_foto_baru_menghapus_file_lama()
    {
        $this->post($this->url(), $this->dataValid());
        $foto = Gallery::first();
        $lama = $foto->gambar;

        $data = $this->dataUpdate($foto);
        $data['gambar'] = $this->fileGambarPalsu('baru.png', 10);
        $this->put($this->url() . '/' . $foto->id, $data)->assertRedirect($this->url());

        $baru = $foto->fresh()->gambar;
        $this->assertNotSame($lama, $baru);
        $this->assertFileExists(public_path($baru));
        $this->assertFileDoesNotExist(public_path($lama));
    }

    public function test_hapus_foto_menghapus_file_gambar()
    {
        $this->post($this->url(), $this->dataValid());
        $foto = Gallery::first();
        $path = $foto->gambar;

        $this->delete($this->url() . '/' . $foto->id)->assertRedirect($this->url());

        $this->assertFileDoesNotExist(public_path($path));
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
