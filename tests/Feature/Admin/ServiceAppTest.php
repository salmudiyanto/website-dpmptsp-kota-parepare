<?php

namespace Tests\Feature\Admin;

use App\Models\ServiceApp;
use Tests\TestCase;

class ServiceAppTest extends TestCase
{
    private $url = '/admin/service-apps';

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('perizinan');
    }

    private function data(array $ubah = [])
    {
        return array_merge([
            'nama' => 'Aplikasi Uji',
            'pengelola' => 'Kementerian Uji',
            'kategori' => 'Perizinan',
            'badge' => 'Wajib Usaha',
            'deskripsi' => 'Deskripsi uji',
            'url' => 'https://uji.go.id',
            'urutan' => 1,
            'gambar' => 'images/aplikasi/oss-rba.svg',
        ], $ubah);
    }

    public function test_index_kosong_dan_berisi()
    {
        $this->get($this->url)->assertOk();
        ServiceApp::factory()->create(['nama' => 'AppTampilXyz']);
        $this->get($this->url)->assertOk()->assertSee('AppTampilXyz');
    }

    public function test_form_tambah_menampilkan_pilihan_kategori_dan_badge()
    {
        $this->get($this->url . '/create')->assertOk()->assertSee('Perizinan')->assertSee('Wajib Usaha');
    }

    public function test_simpan_dengan_path_gambar_teks_diterima()
    {
        $this->post($this->url, $this->data())->assertRedirect($this->url)->assertSessionHas('success');
        $this->assertDatabaseHas('service_apps', ['nama' => 'Aplikasi Uji', 'gambar' => 'images/aplikasi/oss-rba.svg']);
    }

    public function test_simpan_dengan_upload_gambar()
    {
        $this->post($this->url, $this->data(['gambar' => '', 'gambar_file' => $this->fileGambarPalsu('logo.png')]))
            ->assertRedirect($this->url);
        $app = ServiceApp::first();
        $this->assertStringStartsWith('images/aplikasi/', $app->gambar);
        $this->assertFileExists(public_path($app->gambar));
    }

    public function test_simpan_tanpa_gambar_ditolak_dengan_pesan()
    {
        $this->post($this->url, $this->data(['gambar' => '']))
            ->assertSessionHasErrors(['gambar_file' => 'Gambar aplikasi wajib dipilih. Unggah file gambar atau isi path/URL gambar.']);
        $this->assertSame(0, ServiceApp::count());
    }

    public function test_file_bukan_gambar_ditolak()
    {
        $this->post($this->url, $this->data(['gambar' => '', 'gambar_file' => $this->filePdfPalsu('x.pdf')]))
            ->assertSessionHasErrors('gambar_file');
    }

    public function test_gambar_lebih_dari_2mb_ditolak()
    {
        $this->post($this->url, $this->data(['gambar' => '', 'gambar_file' => $this->fileGambarPalsu('besar.png', 3000)]))
            ->assertSessionHasErrors('gambar_file');
    }

    public function test_kategori_di_luar_daftar_ditolak()
    {
        $this->post($this->url, $this->data(['kategori' => 'Lainnya']))->assertSessionHasErrors('kategori');
    }

    public function test_badge_di_luar_daftar_ditolak_dan_badge_kosong_diterima()
    {
        $this->post($this->url, $this->data(['badge' => 'Palsu']))->assertSessionHasErrors('badge');
        $this->post($this->url, $this->data(['badge' => '']))->assertSessionHasNoErrors();
    }

    /** @dataProvider providerFieldWajib */
    public function test_field_wajib($field)
    {
        $this->post($this->url, $this->data([$field => '']))->assertSessionHasErrors($field);
        $this->assertSame(0, ServiceApp::count());
    }

    public function providerFieldWajib()
    {
        return ['nama' => ['nama'], 'pengelola' => ['pengelola'], 'kategori' => ['kategori'], 'deskripsi' => ['deskripsi'], 'url' => ['url']];
    }

    public function test_checkbox_is_active()
    {
        $this->post($this->url, $this->data(['nama' => 'AktifXyz', 'is_active' => '1']));
        $this->post($this->url, $this->data(['nama' => 'MatiXyz']));
        $this->assertDatabaseHas('service_apps', ['nama' => 'AktifXyz', 'is_active' => 1]);
        $this->assertDatabaseHas('service_apps', ['nama' => 'MatiXyz', 'is_active' => 0]);
    }

    public function test_ubah_tanpa_upload_ulang_mempertahankan_gambar_lama()
    {
        $app = ServiceApp::factory()->create(['gambar' => 'images/aplikasi/lama.svg']);
        $this->put("{$this->url}/{$app->id}", $this->data(['nama' => 'BaruXyz', 'gambar' => '']))->assertRedirect($this->url);
        $this->assertDatabaseHas('service_apps', ['id' => $app->id, 'nama' => 'BaruXyz', 'gambar' => 'images/aplikasi/lama.svg']);
    }

    public function test_ubah_record_tanpa_gambar_wajib_mengisi_gambar()
    {
        $app = ServiceApp::factory()->create(['gambar' => null]);
        $this->put("{$this->url}/{$app->id}", $this->data(['gambar' => '']))->assertSessionHasErrors('gambar_file');
    }

    public function test_ubah_data_lama_dengan_kategori_di_luar_daftar_tetap_bisa_disimpan()
    {
        $app = ServiceApp::factory()->create(['kategori' => 'Kategori Lama', 'badge' => 'Badge Lama']);
        $this->put("{$this->url}/{$app->id}", $this->data(['kategori' => 'Kategori Lama', 'badge' => 'Badge Lama', 'nama' => 'TetapBisaXyz']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('service_apps', ['id' => $app->id, 'nama' => 'TetapBisaXyz']);
    }

    public function test_ubah_id_tidak_ada_404()
    {
        $this->get($this->url . '/99999/edit')->assertNotFound();
        $this->put($this->url . '/99999', $this->data())->assertNotFound();
    }

    public function test_hapus()
    {
        $app = ServiceApp::factory()->create();
        $this->delete("{$this->url}/{$app->id}")->assertRedirect($this->url);
        $this->assertDatabaseMissing('service_apps', ['id' => $app->id]);
        $this->delete($this->url . '/99999')->assertNotFound();
    }

    public function test_simpan_hanya_dengan_field_wajib_tidak_error()
    {
        $data = [
            'nama' => 'Aplikasi Minimal',
            'pengelola' => 'Kementerian Uji',
            'kategori' => 'Perizinan',
            'deskripsi' => 'Deskripsi uji',
            'url' => 'https://uji.go.id',
            'gambar' => 'images/aplikasi/oss-rba.svg',
        ];

        $this->post($this->url, $data)->assertRedirect($this->url)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('service_apps', ['nama' => 'Aplikasi Minimal', 'urutan' => 0]);
    }
}
