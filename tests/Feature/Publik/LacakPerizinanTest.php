<?php

namespace Tests\Feature\Publik;

use App\Services\LacakPerizinanService;
use Tests\TestCase;

class LacakPerizinanTest extends TestCase
{
    public function test_layanan_menemukan_nomor_contoh_tanpa_peduli_huruf_dan_spasi()
    {
        $layanan = new LacakPerizinanService();

        $this->assertSame('REG-2026-0001', $layanan->cari('REG-2026-0001')['nomor']);
        $this->assertSame('REG-2026-0001', $layanan->cari('  reg-2026-0001 ')['nomor']);
    }

    public function test_layanan_mengembalikan_null_untuk_nomor_tidak_ada_atau_kosong()
    {
        $layanan = new LacakPerizinanService();

        $this->assertNull($layanan->cari('REG-9999-0000'));
        $this->assertNull($layanan->cari(''));
        $this->assertNull($layanan->cari(null));
    }

    public function test_halaman_terbuka_tanpa_parameter_dan_tanpa_hasil()
    {
        $this->get('/lacak-perizinan')->assertOk()
            ->assertSee('Nomor Pendaftaran')
            ->assertSee('REG-2026-0001')
            ->assertDontSee('Data tidak ditemukan')
            ->assertDontSee('Tahapan Proses');
    }

    public function test_nomor_selesai_menampilkan_semua_kolom_detail()
    {
        $this->get('/lacak-perizinan?nomor=REG-2026-0004')->assertOk()
            ->assertSee('Rina Sampel')
            ->assertSee('Jl. Sampel Indah No. 15, Kota Parepare')
            ->assertSee('Izin Usaha Pariwisata - Contoh')
            ->assertSee('Izin Terbit')
            ->assertSee('1 September 2026')
            ->assertSee('3 September 2026')
            ->assertSee('10 September 2026')
            ->assertSee('15 September 2026')
            ->assertSee('Tahapan Proses');
    }

    public function test_tanggal_belum_terjadi_tampil_sebagai_belum()
    {
        $this->get('/lacak-perizinan?nomor=REG-2026-0001')->assertOk()
            ->assertSee('Berkas Diterima')
            ->assertSee('2 November 2026')
            ->assertSee('Belum');
    }

    public function test_nomor_tidak_ada_menampilkan_pesan_tidak_ditemukan()
    {
        $this->get('/lacak-perizinan?nomor=REG-9999-0000')->assertOk()
            ->assertSee('Data tidak ditemukan')
            ->assertDontSee('Tahapan Proses');
    }

    public function test_nomor_kosong_atau_terlalu_panjang_menampilkan_pesan_tanpa_error()
    {
        $this->get('/lacak-perizinan?nomor=')->assertOk()
            ->assertSee('Nomor pendaftaran wajib diisi.')
            ->assertDontSee('Data tidak ditemukan');

        $this->get('/lacak-perizinan?nomor='.str_repeat('A', 51))->assertOk()
            ->assertSee('terlalu panjang');
    }

    public function test_teks_berbahaya_di_input_tampil_sebagai_teks_biasa()
    {
        $this->get('/lacak-perizinan?nomor='.urlencode('<script>alert(1)</script>'))->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_portal_menautkan_kartu_ke_halaman_lacak_perizinan()
    {
        $this->get('/')->assertOk()
            ->assertSee(route('lacak-perizinan'), false)
            ->assertDontSee('website/public/tracking', false);
    }
}
