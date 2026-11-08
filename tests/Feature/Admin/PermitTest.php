<?php

namespace Tests\Feature\Admin;

use App\Models\PermitType;

class PermitTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/permits';
    }

    protected function modelClass()
    {
        return PermitType::class;
    }

    protected function tabel()
    {
        return 'permit_types';
    }

    protected function kolomJudul()
    {
        return 'nama';
    }

    protected function role()
    {
        return 'perizinan';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function fieldWajib()
    {
        return ['nama', 'opd_id', 'durasi', 'biaya', 'dasar_hukum'];
    }

    protected function dataValid()
    {
        return [
            'nama' => 'Izin Uji',
            'opd_id' => \App\Models\Opd::factory()->create()->id,
            'durasi' => '3 hari',
            'biaya' => 'Gratis',
            'dasar_hukum' => 'Perwali 1',
            'syarat_list' => "KTP\nNPWP\nSurat Permohonan",
            'slug' => '',
            'urutan' => 1,
        ];
    }

    protected function dataUpdate($item)
    {
        return array_merge($this->dataValid(), ['slug' => $item->slug, 'opd_id' => $item->opd_id]);
    }

    public function test_opd_harus_ada_di_tabel_opds()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['opd_id' => 99999]))->assertSessionHasErrors('opd_id');
    }

    public function test_syarat_tersimpan_per_baris()
    {
        $this->post($this->url(), $this->dataValid());
        $izin = \App\Models\PermitType::first();
        $this->assertSame(['KTP', 'NPWP', 'Surat Permohonan'], $izin->requirements()->orderBy('urutan')->pluck('nama_syarat')->all());
    }

    public function test_ubah_mengganti_daftar_syarat()
    {
        $izin = $this->bikin();
        \App\Models\PermitRequirement::factory()->create(['permit_type_id' => $izin->id, 'nama_syarat' => 'Lama']);

        $this->put($this->url() . '/' . $izin->id, array_merge($this->dataUpdate($izin), ['syarat_list' => "Baru1\nBaru2"]));

        $this->assertSame(['Baru1', 'Baru2'], $izin->requirements()->orderBy('urutan')->pluck('nama_syarat')->all());
    }

    public function test_hapus_izin_ikut_menghapus_syaratnya()
    {
        $izin = $this->bikin();
        \App\Models\PermitRequirement::factory()->create(['permit_type_id' => $izin->id]);

        $this->delete($this->url() . '/' . $izin->id);
        $this->assertDatabaseCount('permit_requirements', 0);
    }

    public function test_index_menampilkan_nama_opd()
    {
        $opd = \App\Models\Opd::factory()->create(['nama_dinas' => 'Dinas Tampil Xyz']);
        $this->bikin(['opd_id' => $opd->id]);
        $this->get($this->url())->assertSee('Dinas Tampil Xyz');
    }

    public function test_slug_dibuat_otomatis_dan_harus_unik()
    {
        $this->post($this->url(), $this->dataValid());
        $this->assertSame('izin-uji', \App\Models\PermitType::first()->slug);

        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'izin-uji']))->assertSessionHasErrors('slug');
    }

    public function test_slug_dan_urutan_boleh_tidak_dikirim_tanpa_error()
    {
        $data = $this->dataValid();
        unset($data['slug'], $data['urutan']);
        $this->post($this->url(), $data)->assertRedirect($this->url());
        $this->assertDatabaseHas('permit_types', ['nama' => 'Izin Uji', 'slug' => 'izin-uji', 'urutan' => 0]);
    }
}
