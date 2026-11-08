<?php

namespace Tests\Feature\Admin;

use App\Models\Opd;

class OpdTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/opds';
    }

    protected function modelClass()
    {
        return Opd::class;
    }

    protected function tabel()
    {
        return 'opds';
    }

    protected function kolomJudul()
    {
        return 'nama_dinas';
    }

    protected function role()
    {
        return 'perizinan';
    }

    protected function punyaIsActive()
    {
        return false;
    }

    protected function fieldWajib()
    {
        return ['nama_dinas', 'alamat_dinas', 'nama_operator'];
    }

    protected function dataValid()
    {
        return [
            'nama_dinas' => 'Dinas Kesehatan',
            'alamat_dinas' => 'Jl. Uji No. 1',
            'nama_operator' => 'Budi',
        ];
    }

    public function test_nama_dinas_harus_unik()
    {
        $this->bikin(['nama_dinas' => 'Dinas Kesehatan']);
        $this->post($this->url(), $this->dataValid())->assertSessionHasErrors('nama_dinas');
    }

    public function test_ubah_dengan_nama_sendiri_tetap_boleh()
    {
        $opd = $this->bikin(['nama_dinas' => 'Dinas Kesehatan']);
        $this->put($this->url() . '/' . $opd->id, $this->dataValid())->assertSessionHasNoErrors();
    }

    public function test_opd_yang_dipakai_izin_tidak_bisa_dihapus()
    {
        $opd = $this->bikin();
        \App\Models\PermitType::factory()->count(2)->create(['opd_id' => $opd->id]);

        $this->delete($this->url() . '/' . $opd->id)
            ->assertRedirect($this->url())
            ->assertSessionHas('error');
        $this->assertDatabaseHas('opds', ['id' => $opd->id]);
        $this->assertStringContainsString('2 jenis izin', session('error'));
    }

    public function test_role_penanaman_modal_ditolak()
    {
        $this->loginSebagai('penanaman_modal');
        $this->get($this->url())->assertRedirect(route('admin.dashboard'));
    }
}
