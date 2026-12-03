<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use Tests\TestCase;

class SettingTest extends TestCase
{
    private $url = '/admin/settings';

    protected function tearDown(): void
    {
        foreach (glob(public_path('uploads/maklumat/sk-standar-pelayanan-*.pdf')) as $f) {
            @unlink($f);
        }
        @unlink(public_path('uploads/maklumat/di-luar-folder-uji.pdf'));
        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('superadmin');
    }

    private function simpanMaklumat(array $ubah = [], $file = null)
    {
        $data = ['maklumat_pelayanan_data' => array_merge(['judul' => 'Maklumat Uji', 'deskripsi' => 'Deskripsi uji'], $ubah)];
        if ($file) {
            $data['maklumat_pelayanan_file'] = $file;
        }
        return $this->put($this->url, $data);
    }

    private function maklumat()
    {
        return SiteSetting::get('maklumat_pelayanan_data', []);
    }

    public function test_halaman_terbuka_saat_kosong()
    {
        $this->get($this->url)->assertOk();
    }

    public function test_simpan_setting_baru_dan_ubah_setting_lama()
    {
        $this->put($this->url, ['instansi_nama' => 'DPMPTSP Uji'])
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('site_settings', ['key' => 'instansi_nama', 'value' => 'DPMPTSP Uji']);

        $this->put($this->url, ['instansi_nama' => 'Nama Baru']);
        $this->assertSame(1, SiteSetting::where('key', 'instansi_nama')->count());
        $this->assertSame('Nama Baru', SiteSetting::get('instansi_nama'));
    }

    public function test_setting_json_disimpan_sebagai_json()
    {
        SiteSetting::factory()->create(['key' => 'instansi_jam_layanan', 'type' => 'json', 'value' => '{}']);
        $this->put($this->url, ['instansi_jam_layanan' => ['senin_kamis' => '08.00 - 16.00']]);

        $this->assertSame(['senin_kamis' => '08.00 - 16.00'], SiteSetting::get('instansi_jam_layanan'));
    }

    public function test_token_dan_method_tidak_ikut_tersimpan()
    {
        $this->put($this->url, ['instansi_nama' => 'X']);
        $this->assertDatabaseMissing('site_settings', ['key' => '_token']);
        $this->assertDatabaseMissing('site_settings', ['key' => '_method']);
    }

    public function test_maklumat_upload_pdf_valid_tersimpan_di_folder_maklumat()
    {
        $this->simpanMaklumat([], $this->filePdfPalsu('sk.pdf'))->assertSessionHas('success');

        $file = $this->maklumat()['file'];
        $this->assertStringStartsWith('uploads/maklumat/', $file);
        $this->assertFileExists(public_path($file));
        $this->assertSame('Maklumat Uji', $this->maklumat()['judul']);
    }

    public function test_maklumat_bukan_pdf_ditolak()
    {
        $this->simpanMaklumat([], $this->fileGambarPalsu('bukan.png'))->assertSessionHasErrors('maklumat_pelayanan_file');
        $this->assertNull(SiteSetting::where('key', 'maklumat_pelayanan_data')->first());
    }

    public function test_maklumat_pdf_lebih_dari_10mb_ditolak()
    {
        $this->simpanMaklumat([], $this->filePdfPalsu('besar.pdf', 11000))->assertSessionHasErrors('maklumat_pelayanan_file');
    }

    public function test_maklumat_judul_dan_deskripsi_dibatasi_panjangnya()
    {
        $this->simpanMaklumat(['judul' => str_repeat('a', 201)])->assertSessionHasErrors('maklumat_pelayanan_data.judul');
        $this->simpanMaklumat(['deskripsi' => str_repeat('a', 1001)])->assertSessionHasErrors('maklumat_pelayanan_data.deskripsi');
    }

    public function test_maklumat_upload_baru_menghapus_file_lama()
    {
        $this->simpanMaklumat([], $this->filePdfPalsu('lama.pdf'));
        $lama = $this->maklumat()['file'];
        $this->assertFileExists(public_path($lama));

        sleep(1); // nama file memakai time(); pastikan berbeda
        $this->simpanMaklumat([], $this->filePdfPalsu('baru.pdf'));
        $baru = $this->maklumat()['file'];

        $this->assertNotSame($lama, $baru);
        $this->assertFileDoesNotExist(public_path($lama));
        $this->assertFileExists(public_path($baru));
    }

    public function test_maklumat_simpan_tanpa_file_baru_mempertahankan_file_lama()
    {
        $this->simpanMaklumat([], $this->filePdfPalsu());
        $file = $this->maklumat()['file'];

        $this->simpanMaklumat(['judul' => 'Judul Diganti']);

        $this->assertSame($file, $this->maklumat()['file']);
        $this->assertSame('Judul Diganti', $this->maklumat()['judul']);
        $this->assertFileExists(public_path($file));
    }

    public function test_maklumat_centang_hapus_menghapus_file_dan_mengosongkan_setting()
    {
        $this->simpanMaklumat([], $this->filePdfPalsu());
        $file = $this->maklumat()['file'];

        $this->put($this->url, [
            'maklumat_pelayanan_data' => ['judul' => 'Maklumat Uji', 'deskripsi' => 'x'],
            'hapus_maklumat_file' => '1',
        ]);

        $this->assertNull($this->maklumat()['file']);
        $this->assertFileDoesNotExist(public_path($file));
    }

    public function test_file_di_luar_folder_maklumat_tidak_pernah_dihapus()
    {
        @mkdir(public_path('uploads/maklumat'), 0755, true);
        $aman = 'uploads/maklumat/di-luar-folder-uji.pdf';
        file_put_contents(public_path($aman), 'x');
        $luar = 'uploads/downloads/penting-uji.pdf';
        @mkdir(public_path('uploads/downloads'), 0755, true);
        file_put_contents(public_path($luar), 'x');

        SiteSetting::factory()->create([
            'key' => 'maklumat_pelayanan_data', 'type' => 'json',
            'value' => json_encode(['judul' => 'x', 'file' => $luar]),
        ]);

        $this->put($this->url, ['maklumat_pelayanan_data' => ['judul' => 'x'], 'hapus_maklumat_file' => '1']);

        $this->assertFileExists(public_path($luar));
        @unlink(public_path($luar));
    }

    public function test_halaman_settings_tanpa_nilai_bawaan_dari_config()
    {
        $this->get($this->url)->assertOk()
            ->assertDontSee('value="88.65"', false)
            ->assertDontSee('value="https://pareparekota.go.id/skm"', false)
            ->assertDontSee('value="08.00 – 15.30 WITA"', false)
            ->assertSee('name="instansi_koordinat[lat]"', false)
            ->assertSee('name="jalur_cepat_perizinan[judul]"', false)
            ->assertSee('name="pengaduan_halaman_data[standar_respons]"', false)
            ->assertSee('name="standar_risiko_data[0][judul]"', false)
            ->assertSee('name="tips_berkas_data[0][judul]"', false)
            ->assertSee('name="angka_kunci_periode"', false);
    }

    public function test_simpan_isian_konten_baru_tampil_di_portal()
    {
        $this->put($this->url, [
            'instansi_koordinat' => ['lat' => '-4.1234', 'lng' => '119.5678'],
            'instansi_sosmed' => ['instagram' => 'https://instagram.com/simpanXyz', 'facebook' => '', 'youtube' => ''],
            'instansi_deskripsi' => 'DeskripsiSimpanXyz',
            'angka_kunci_periode' => 'PeriodeSimpanXyz',
            'jalur_cepat_perizinan' => ['judul' => 'JalurSimpanXyz', 'tautan_cepat' => [['label' => 'L', 'url' => '#unduhan']]],
            'standar_risiko_data' => [['judul' => 'RisikoSimpanXyz', 'waktu' => '1 Hari']],
            'skm_data' => ['judul' => 'SkmSimpanXyz', 'nilai_ikm' => '90'],
        ])->assertRedirect(route('admin.settings.index'))->assertSessionHasNoErrors();

        $this->assertSame(['lat' => -4.1234, 'lng' => 119.5678], SiteSetting::koordinatKantor());
        $this->assertSame('JalurSimpanXyz', SiteSetting::getArray('jalur_cepat_perizinan')['judul']);

        $this->get('/home')->assertOk()
            ->assertSee('https://instagram.com/simpanXyz', false)
            ->assertSee('DeskripsiSimpanXyz')
            ->assertSee('PeriodeSimpanXyz')
            ->assertSee('JalurSimpanXyz')
            ->assertSee('SkmSimpanXyz')
            ->assertSee('Sangat Baik (Kategori A)');
        $this->get('/alur-perizinan')->assertOk()->assertSee('RisikoSimpanXyz');
    }

    public function test_validasi_koordinat_url_dan_nilai_ikm()
    {
        $this->put($this->url, [
            'instansi_koordinat' => ['lat' => '200', 'lng' => 'abc'],
            'instansi_sosmed' => ['instagram' => 'bukan-url'],
            'pengaduan_data' => ['url' => 'lapor.go.id'],
            'skm_data' => ['nilai_ikm' => '150'],
        ])->assertSessionHasErrors([
            'instansi_koordinat.lat', 'instansi_koordinat.lng', 'instansi_sosmed.instagram', 'pengaduan_data.url', 'skm_data.nilai_ikm',
        ]);

        $this->assertNull(SiteSetting::koordinatKantor());
    }

    public function test_role_selain_superadmin_ditolak()
    {
        $this->loginSebagai('perizinan');
        $this->put($this->url, ['instansi_nama' => 'Dibajak'])->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('site_settings', ['key' => 'instansi_nama']);
    }
}
