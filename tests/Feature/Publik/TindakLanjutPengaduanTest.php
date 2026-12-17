<?php

namespace Tests\Feature\Publik;

use App\Models\Complaint;
use App\Models\ComplaintFollowUp;
use Tests\TestCase;

class TindakLanjutPengaduanTest extends TestCase
{
    public function test_data_kosong_tidak_error()
    {
        $this->get('/pengaduan')
            ->assertOk()
            ->assertSee('Belum ada data pengaduan')
            ->assertSee('Belum ada data tindak lanjut pengaduan');
    }

    public function test_statistik_dan_persentase_benar()
    {
        ComplaintFollowUp::factory()->selesai()->count(2)->create();
        ComplaintFollowUp::factory()->create();
        ComplaintFollowUp::factory()->tidakDapat()->create();

        $stat = ComplaintFollowUp::statistik();

        $this->assertSame(4, $stat['total']);
        $this->assertSame(2, $stat['status']['selesai']['jumlah']);
        $this->assertEquals(50, $stat['persen_selesai']);
        $this->assertEquals(25, $stat['status']['proses']['persen']);

        $this->get('/pengaduan')->assertOk()->assertSee('Persentase Penanganan');
    }

    public function test_jenis_pengaduan_digabung_tanpa_membedakan_huruf()
    {
        ComplaintFollowUp::factory()->create(['jenis_pengaduan' => 'Pelayanan']);
        ComplaintFollowUp::factory()->create(['jenis_pengaduan' => 'pelayanan']);
        ComplaintFollowUp::factory()->create(['jenis_pengaduan' => 'Biaya']);

        $jenis = ComplaintFollowUp::statistik()['jenis'];

        $this->assertCount(2, $jenis);
        $this->assertSame(2, $jenis[0]['jumlah']);
    }

    public function test_tabel_menampilkan_data_dan_tombol_detail()
    {
        ComplaintFollowUp::factory()->selesai()->create(['nama' => 'WargaTampilXyz', 'isi_pengaduan' => 'IsiLengkapAbc']);

        $this->get('/pengaduan')->assertOk()->assertSee('WargaTampilXyz')->assertSee('data-tl-detail', false)->assertSee('IsiLengkapAbc', false);
    }

    public function test_isi_pengaduan_di_escape()
    {
        ComplaintFollowUp::factory()->create(['isi_pengaduan' => '<script>alert(1)</script>']);

        $this->get('/pengaduan')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_filter_tahun_status_dan_pencarian()
    {
        ComplaintFollowUp::factory()->create(['nama' => 'Tahun2025Xyz', 'tanggal_masuk' => '2025-03-01']);
        ComplaintFollowUp::factory()->selesai()->create(['nama' => 'Tahun2026Xyz', 'tanggal_masuk' => '2026-03-01', 'tanggal_selesai' => '2026-03-05']);

        $this->get('/pengaduan?tahun=2025')->assertSee('Tahun2025Xyz')->assertDontSee('Tahun2026Xyz');
        $this->get('/pengaduan?status=selesai')->assertSee('Tahun2026Xyz')->assertDontSee('Tahun2025Xyz');
        $this->get('/pengaduan?cari=Tahun2025')->assertSee('Tahun2025Xyz')->assertDontSee('Tahun2026Xyz');
    }

    public function test_filter_tidak_valid_diabaikan()
    {
        ComplaintFollowUp::factory()->create(['nama' => 'AdaXyz']);

        $this->get('/pengaduan?tahun=abc&status=ngawur')->assertOk()->assertSee('AdaXyz');
    }

    public function test_paginasi_10_per_halaman()
    {
        for ($i = 1; $i <= 11; $i++) {
            ComplaintFollowUp::factory()->create(['tanggal_masuk' => now()->subDays($i)->toDateString(), 'nama' => sprintf('Warga-Nomor-%02d-Xyz', $i)]);
        }

        $this->get('/pengaduan')->assertSee('Warga-Nomor-01-Xyz')->assertDontSee('Warga-Nomor-11-Xyz');
        $this->get('/pengaduan?page=2')->assertSee('Warga-Nomor-11-Xyz')->assertDontSee('Warga-Nomor-01-Xyz');
    }

    public function test_form_aduan_lama_tidak_menambah_tabel_tindak_lanjut()
    {
        $this->post('/pengaduan', [
            'nama_lengkap' => 'Warga Uji',
            'email' => 'warga@example.com',
            'isi_aduan' => 'Pelayanan perizinan sangat lambat sekali.',
        ])->assertRedirect(route('pengaduan'));

        $this->assertSame(1, Complaint::count());
        $this->assertSame(0, ComplaintFollowUp::count());
    }
}
