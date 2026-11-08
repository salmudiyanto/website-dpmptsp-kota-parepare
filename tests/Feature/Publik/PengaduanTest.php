<?php

namespace Tests\Feature\Publik;

use App\Models\Complaint;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    private function data(array $ubah = [])
    {
        return array_merge([
            'nama_lengkap' => 'Warga Uji',
            'email' => 'warga@example.com',
            'whatsapp' => '',
            'isi_aduan' => 'Pelayanan perizinan sangat lambat sekali.',
        ], $ubah);
    }

    public function test_form_terbuka()
    {
        $this->get('/pengaduan')->assertOk();
    }

    public function test_kirim_dengan_email_tersimpan_status_menunggu()
    {
        $this->post('/pengaduan', $this->data())->assertRedirect(route('pengaduan'))->assertSessionHas('success_aduan');
        $this->assertDatabaseHas('complaints', ['nama_lengkap' => 'Warga Uji', 'email' => 'warga@example.com', 'status' => 'menunggu']);
    }

    public function test_kirim_dengan_whatsapp_saja_tersimpan()
    {
        $this->post('/pengaduan', $this->data(['email' => '', 'whatsapp' => '081234567890']))->assertSessionHas('success_aduan');
        $this->assertSame(1, Complaint::count());
    }

    public function test_tanpa_email_dan_whatsapp_ditolak()
    {
        $this->post('/pengaduan', $this->data(['email' => '', 'whatsapp' => '']))->assertSessionHasErrors('kontak');
        $this->assertSame(0, Complaint::count());
    }

    public function test_nama_kosong_ditolak()
    {
        $this->post('/pengaduan', $this->data(['nama_lengkap' => '']))->assertSessionHasErrors('nama_lengkap');
    }

    public function test_isi_aduan_kurang_dari_10_karakter_ditolak()
    {
        $this->post('/pengaduan', $this->data(['isi_aduan' => 'pendek']))->assertSessionHasErrors('isi_aduan');
    }

    public function test_format_email_salah_ditolak()
    {
        $this->post('/pengaduan', $this->data(['email' => 'bukan-email']))->assertSessionHasErrors('email');
        $this->assertSame(0, Complaint::count());
    }
}
