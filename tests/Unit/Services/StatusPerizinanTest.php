<?php

namespace Tests\Unit\Services;

use App\Services\Kpp\StatusPerizinan;
use Tests\TestCase;

/**
 * Aturan status berkas perizinan (tanpa koneksi database).
 */
class StatusPerizinanTest extends TestCase
{
    private function daftar($kode, array $ubah = [])
    {
        return array_merge([
            'keynum' => '2026092329',
            'nama1' => 'Budi Contoh',
            'alamat1' => 'Jl. Contoh No. 1',
            'tgldaftar' => '10/09/2026',
            'tgl_rekomendasi' => null,
            'kd_verifikasi' => $kode,
            'nama_izin' => 'Izin Uji',
        ], $ubah);
    }

    private function hitung(array $data)
    {
        return (new StatusPerizinan())->hitung($data);
    }

    /** @dataProvider providerKodeDaftar */
    public function test_setiap_kode_kd_verifikasi_menghasilkan_status_yang_benar($kode, $status)
    {
        $hasil = $this->hitung(['daftar' => $this->daftar($kode)]);

        $this->assertSame($status, $hasil['status']);
    }

    public function providerKodeDaftar()
    {
        return [
            '0' => ['0', 'Pendaftaran baru, menunggu verifikasi Front Office'],
            '6' => ['6', 'Diserahkan ke Tim Teknis'],
            '2' => ['2', 'Kekurangan berkas, dikembalikan ke pemohon'],
            '3' => ['3', 'Berkas telah diperbarui, menunggu verifikasi Front Office'],
            '1' => ['1', 'Rekomendasi telah terbit, menunggu verifikasi Kepala Seksi'],
            '5' => ['5', 'Telah diverifikasi Back Office, menunggu disposisi'],
            'tak dikenal 8' => ['8', 'Sedang diproses'],
            'tak dikenal 100' => ['100', 'Sedang diproses'],
            'kosong' => ['', 'Sedang diproses'],
        ];
    }

    public function test_kode_dengan_spasi_tetap_dikenali()
    {
        $this->assertSame('Diserahkan ke Tim Teknis', $this->hitung(['daftar' => $this->daftar(' 6 ')])['status']);
    }

    public function test_jenis_status_kekurangan_berkas_perlu_tindakan_lainnya_proses()
    {
        $this->assertSame('perlu_tindakan', $this->hitung(['daftar' => $this->daftar('2')])['jenis']);
        $this->assertSame('proses', $this->hitung(['daftar' => $this->daftar('0')])['jenis']);
    }

    public function test_tahap_lanjutan_diabaikan_bila_kd_verifikasi_bukan_5()
    {
        $hasil = $this->hitung([
            'daftar' => $this->daftar('6'),
            'verifikasi' => ['tgl_verifikasi' => '2026-09-10'],
            'master' => ['keynum' => '1/X'],
            'list' => ['kd_verifikasi2' => '1', 'kd_validasi' => '1'],
        ]);

        $this->assertSame('Diserahkan ke Tim Teknis', $hasil['status']);
    }

    public function test_kd_5_dan_ada_di_verifikasi_berkas_menunggu_izin_diterbitkan()
    {
        $hasil = $this->hitung(['daftar' => $this->daftar('5'), 'verifikasi' => ['tgl_verifikasi' => '2026-09-10']]);

        $this->assertSame('Menunggu izin diterbitkan', $hasil['status']);
    }

    public function test_kd_5_tanpa_verifikasi_berkas_tetap_menunggu_disposisi()
    {
        $hasil = $this->hitung(['daftar' => $this->daftar('5'), 'verifikasi' => null, 'master' => ['keynum' => '1/X']]);

        $this->assertSame('Telah diverifikasi Back Office, menunggu disposisi', $hasil['status']);
    }

    public function test_ada_di_master_data_menunggu_disposisi_ke_kepala_bidang()
    {
        $hasil = $this->hitung([
            'daftar' => $this->daftar('5'),
            'verifikasi' => ['tgl_verifikasi' => '2026-09-10'],
            'master' => ['keynum' => '1/X'],
        ]);

        $this->assertSame('Menunggu disposisi ke Kepala Bidang', $hasil['status']);
    }

    public function test_status_dari_list_ijin_menurut_kd_verifikasi2_dan_kd_validasi()
    {
        $dasar = ['daftar' => $this->daftar('5'), 'verifikasi' => ['tgl_verifikasi' => '2026-09-10'], 'master' => ['keynum' => '1/X']];

        $this->assertSame('Menunggu verifikasi Kepala Bidang',
            $this->hitung($dasar + ['list' => ['kd_verifikasi2' => '0', 'kd_validasi' => '0']])['status']);

        $this->assertSame('Telah diverifikasi Kepala Bidang, menunggu validasi Kepala Dinas',
            $this->hitung($dasar + ['list' => ['kd_verifikasi2' => '1', 'kd_validasi' => '0']])['status']);

        $selesai = $this->hitung($dasar + ['list' => ['kd_verifikasi2' => '1', 'kd_validasi' => '1']]);
        $this->assertSame('Izin telah selesai', $selesai['status']);
        $this->assertSame('selesai', $selesai['jenis']);

        $this->assertSame('Sedang diproses',
            $this->hitung($dasar + ['list' => ['kd_verifikasi2' => '2', 'kd_validasi' => '2']])['status']);
    }

    public function test_langkah_memuat_lima_tahap_dengan_tanggal_indonesia_dan_kosong_belum_selesai()
    {
        $hasil = $this->hitung([
            'daftar' => $this->daftar('5', ['tgl_rekomendasi' => '2026-09-09']),
            'verifikasi' => ['tgl_verifikasi' => '2026-09-10'],
            'master' => ['keynum' => '1/X'],
            'list' => ['kd_verifikasi2' => '1', 'kd_validasi' => '0', 'tgl_verifikasi2' => '2026-09-11', 'tgl_validasi' => null],
        ]);

        $langkah = $hasil['langkah'];
        $this->assertCount(5, $langkah);
        $this->assertSame(['Didaftarkan', 'Rekomendasi terbit', 'Verifikasi berkas', 'Verifikasi Kepala Bidang', 'Validasi Kepala Dinas'], array_column($langkah, 'label'));
        $this->assertSame('10 September 2026', $langkah[0]['tanggal']);
        $this->assertSame('9 September 2026', $langkah[1]['tanggal']);
        $this->assertSame('10 September 2026', $langkah[2]['tanggal']);
        $this->assertSame('11 September 2026', $langkah[3]['tanggal']);
        $this->assertNull($langkah[4]['tanggal']);
        $this->assertFalse($langkah[4]['selesai']);
        $this->assertTrue($langkah[3]['selesai']);
    }

    public function test_tanggal_kosong_atau_tidak_valid_menjadi_null()
    {
        $hasil = $this->hitung(['daftar' => $this->daftar('0', ['tgldaftar' => 'bukan-tanggal', 'tgl_rekomendasi' => '0000-00-00'])]);

        $this->assertNull($hasil['langkah'][0]['tanggal']);
        $this->assertNull($hasil['langkah'][1]['tanggal']);
    }
}
