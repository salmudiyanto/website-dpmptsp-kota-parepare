<?php

namespace Tests\Feature\Admin;

use App\Models\Partner;

class PartnerTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/partners';
    }

    protected function modelClass()
    {
        return Partner::class;
    }

    protected function tabel()
    {
        return 'partners';
    }

    protected function kolomJudul()
    {
        return 'nama';
    }

    protected function role()
    {
        return 'superadmin';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function fieldWajib()
    {
        return ['nama'];
    }

    protected function dataValid()
    {
        return [
            'nama' => 'Mitra Uji',
            'singkatan' => 'MU',
            'deskripsi' => 'Mitra',
            'url' => 'https://mitra.go.id',
            'urutan' => 1,
        ];
    }

    public function test_singkatan_maksimal_10_karakter()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['singkatan' => 'terlalupanjang']))->assertSessionHasErrors('singkatan');
    }

    public function test_simpan_dengan_logo_menyimpan_file_dan_path()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['logo_file' => $this->fileGambarPalsu('logo.png', 10)]))
            ->assertRedirect($this->url());

        $mitra = Partner::where('nama', 'Mitra Uji')->first();
        $this->assertStringStartsWith('uploads/partners/', $mitra->logo);
        $this->assertFileExists(public_path($mitra->logo));
    }

    public function test_ubah_dengan_logo_baru_mengganti_dan_menghapus_logo_lama()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['logo_file' => $this->fileGambarPalsu('lama.png', 10)]));
        $mitra = Partner::first();
        $lama = $mitra->logo;

        $this->put($this->url() . '/' . $mitra->id, array_merge($this->dataValid(), ['logo_file' => $this->fileGambarPalsu('baru.png', 10)]))
            ->assertRedirect($this->url());

        $baru = $mitra->fresh()->logo;
        $this->assertNotSame($lama, $baru);
        $this->assertFileExists(public_path($baru));
        $this->assertFileDoesNotExist(public_path($lama));
    }

    public function test_ubah_tanpa_logo_baru_mempertahankan_logo_lama()
    {
        $mitra = Partner::factory()->create(['logo' => 'uploads/partners/tetap.png']);

        $this->put($this->url() . '/' . $mitra->id, $this->dataValid())->assertRedirect($this->url());

        $this->assertSame('uploads/partners/tetap.png', $mitra->fresh()->logo);
    }

    public function test_logo_bukan_gambar_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['logo_file' => $this->filePdfPalsu('dok.pdf', 10)]))
            ->assertSessionHasErrors('logo_file');
    }

    public function test_beranda_menampilkan_logo_mitra_dan_inisial_jika_tanpa_logo()
    {
        Partner::factory()->create(['nama' => 'MitraLogoXyz', 'logo' => 'uploads/partners/x.png']);
        Partner::factory()->create(['nama' => 'QqTanpaLogo', 'logo' => null]);

        $this->get('/home')->assertOk()
            ->assertSee('uploads/partners/x.png', false)
            ->assertSee('QqTanpaLogo', false);
    }
}
