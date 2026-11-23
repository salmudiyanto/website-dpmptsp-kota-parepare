<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;

/**
 * Skenario CRUD standar (bagian 5.2 issue.md) untuk menu admin bertipe Route::resource.
 * Kelas turunan cukup mengisi konfigurasi (url, model, payload valid, field wajib).
 */
abstract class CrudAdminTestCase extends TestCase
{
    /** Contoh: '/admin/faqs' */
    abstract protected function url();

    /** Contoh: \App\Models\Faq::class */
    abstract protected function modelClass();

    abstract protected function tabel();

    /** Payload valid untuk store */
    abstract protected function dataValid();

    /** Kolom teks utama yang dipakai untuk memeriksa tampil/tersimpan */
    abstract protected function kolomJudul();

    /** Daftar field yang wajib diisi */
    protected function fieldWajib()
    {
        return [];
    }

    /** Role yang diizinkan mengakses menu (selain superadmin) */
    protected function role()
    {
        return 'superadmin';
    }

    /** Apakah tabel punya kolom is_active yang dikontrol checkbox */
    protected function punyaIsActive()
    {
        return true;
    }

    /** Payload untuk update; default sama dengan payload valid */
    protected function dataUpdate($item)
    {
        return $this->dataValid();
    }

    protected function bikin(array $atribut = [])
    {
        $kelas = $this->modelClass();
        return $kelas::factory()->create($atribut);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai($this->role());
    }

    public function providerFieldWajib()
    {
        $data = [];
        foreach ($this->fieldWajib() as $field) {
            $data[$field] = [$field];
        }
        return $data ?: ['tidak ada field wajib' => [null]];
    }

    /** Field wajib saat ubah; default sama dengan saat tambah (mis. file gambar boleh dikosongkan saat ubah) */
    protected function fieldWajibUbah()
    {
        return $this->fieldWajib();
    }

    public function providerFieldWajibUbah()
    {
        $data = [];
        foreach ($this->fieldWajibUbah() as $field) {
            $data[$field] = [$field];
        }
        return $data ?: ['tidak ada field wajib' => [null]];
    }

    public function test_index_terbuka_saat_data_kosong()
    {
        $this->get($this->url())->assertOk();
    }

    public function test_index_menampilkan_data()
    {
        $this->bikin([$this->kolomJudul() => 'DataTampilXyz']);
        $this->get($this->url())->assertOk()->assertSee('DataTampilXyz');
    }

    public function test_form_tambah_terbuka()
    {
        $this->get($this->url() . '/create')->assertOk();
    }

    public function test_simpan_data_valid()
    {
        $this->post($this->url(), $this->dataValid())
            ->assertRedirect($this->url())
            ->assertSessionHas('success');

        $nilai = $this->dataValid()[$this->kolomJudul()];
        $this->assertDatabaseHas($this->tabel(), [$this->kolomJudul() => $nilai]);
    }

    public function test_simpan_hanya_dengan_field_wajib_tidak_error()
    {
        $wajib = $this->fieldWajib();
        if (empty($wajib)) {
            $this->markTestSkipped('Menu ini tidak punya daftar field wajib.');
        }

        $data = array_intersect_key($this->dataValid(), array_flip($wajib));

        $this->post($this->url(), $data)
            ->assertRedirect($this->url())
            ->assertSessionHasNoErrors();

        $kelas = $this->modelClass();
        $this->assertSame(1, $kelas::count());
    }

    /** @dataProvider providerFieldWajib */
    public function test_simpan_gagal_jika_field_wajib_kosong($field)
    {
        if ($field === null) {
            $this->markTestSkipped('Menu ini tidak punya field wajib.');
        }
        $data = $this->dataValid();
        $data[$field] = '';

        $this->post($this->url(), $data)->assertSessionHasErrors($field);
        $this->assertDatabaseCount($this->tabel(), $this->jumlahAwal());
    }

    public function test_checkbox_is_active_dicentang_dan_tidak()
    {
        if (!$this->punyaIsActive()) {
            $this->markTestSkipped('Menu ini tidak punya is_active.');
        }
        $judul = $this->kolomJudul();

        $aktif = $this->dataValid();
        $aktif[$judul] = 'AktifXyz';
        $aktif['is_active'] = '1';
        $this->post($this->url(), $aktif);
        $this->assertDatabaseHas($this->tabel(), [$judul => 'AktifXyz', 'is_active' => 1]);

        $mati = $this->dataValid();
        $mati[$judul] = 'MatiXyz';
        if (isset($mati['slug']) && $mati['slug'] !== '') {
            $mati['slug'] .= '-mati'; // hindari bentrok slug unik
        }
        $this->post($this->url(), $mati);
        $this->assertDatabaseHas($this->tabel(), [$judul => 'MatiXyz', 'is_active' => 0]);
    }

    public function test_form_ubah_terbuka_dan_berisi_data_lama()
    {
        $item = $this->bikin([$this->kolomJudul() => 'DataLamaXyz']);
        $this->get($this->url() . '/' . $item->id . '/edit')->assertOk()->assertSee('DataLamaXyz');
    }

    public function test_form_ubah_id_tidak_ada_404()
    {
        $this->get($this->url() . '/99999/edit')->assertNotFound();
    }

    public function test_ubah_data_valid()
    {
        $item = $this->bikin([$this->kolomJudul() => 'SebelumXyz']);
        $data = $this->dataUpdate($item);
        $data[$this->kolomJudul()] = 'SesudahXyz';

        $this->put($this->url() . '/' . $item->id, $data)
            ->assertRedirect($this->url())
            ->assertSessionHas('success');

        $this->assertDatabaseHas($this->tabel(), ['id' => $item->id, $this->kolomJudul() => 'SesudahXyz']);
    }

    /** @dataProvider providerFieldWajibUbah */
    public function test_ubah_gagal_jika_field_wajib_kosong_dan_data_tidak_berubah($field)
    {
        if ($field === null) {
            $this->markTestSkipped('Menu ini tidak punya field wajib.');
        }
        $item = $this->bikin([$this->kolomJudul() => 'TetapXyz']);
        $data = $this->dataUpdate($item);
        $data[$field] = '';

        $this->put($this->url() . '/' . $item->id, $data)->assertSessionHasErrors($field);
        $this->assertDatabaseHas($this->tabel(), ['id' => $item->id, $this->kolomJudul() => 'TetapXyz']);
    }

    public function test_hapus_data()
    {
        $item = $this->bikin();
        $this->delete($this->url() . '/' . $item->id)->assertRedirect($this->url());
        $this->assertDatabaseMissing($this->tabel(), ['id' => $item->id]);
    }

    public function test_hapus_id_tidak_ada_404()
    {
        $this->delete($this->url() . '/99999')->assertNotFound();
    }

    protected function jumlahAwal()
    {
        return 0;
    }
}
