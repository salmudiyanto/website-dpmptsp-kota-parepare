<?php

namespace Tests\Feature\Publik;

use App\Exceptions\LayananLacakTidakTersedia;
use App\Services\Kpp\KoneksiKpp;
use App\Services\Kpp\SumberDataPerizinan;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

/**
 * Lacak Perizinan memakai sumber data palsu; test tidak pernah menghubungi database kpp.
 */
class LacakPerizinanTest extends TestCase
{
    /** Pasang sumber data palsu yang mengembalikan $hasil (atau melempar exception) */
    private function pasangSumber($hasil)
    {
        $this->app->bind(SumberDataPerizinan::class, function () use ($hasil) {
            return new class($hasil) implements SumberDataPerizinan {
                private $hasil;

                public function __construct($hasil)
                {
                    $this->hasil = $hasil;
                }

                public function ambil($nomor)
                {
                    if ($this->hasil instanceof \Exception) {
                        throw $this->hasil;
                    }

                    return $this->hasil;
                }
            };
        });
    }

    private function dataSelesai(array $ubahDaftar = [])
    {
        return [
            'daftar' => array_merge([
                'keynum' => '2026092329',
                'nama1' => 'Rina Sampel',
                'alamat1' => 'Jl. Sampel Indah No. 15, Kota Parepare',
                'tgldaftar' => '01/09/2026',
                'tgl_rekomendasi' => '2026-09-05',
                'kd_verifikasi' => '5',
                'nama_izin' => 'Izin Usaha Pariwisata',
            ], $ubahDaftar),
            'verifikasi' => ['no_berkas' => '2026092329', 'tgl_verifikasi' => '2026-09-10'],
            'master' => ['keynum' => '12/IUP/DPM-PTSP/9/2026', 'no_berkas' => '2026092329'],
            'list' => ['keynum' => '12/IUP/DPM-PTSP/9/2026', 'kd_verifikasi2' => '1', 'kd_validasi' => '1', 'tgl_verifikasi2' => '2026-09-12', 'tgl_validasi' => '2026-09-15'],
        ];
    }

    public function test_halaman_terbuka_tanpa_parameter_dan_tanpa_data_contoh()
    {
        $this->get('/lacak-perizinan')->assertOk()
            ->assertSee('Nomor Pendaftaran')
            ->assertDontSee('Data contoh')
            ->assertDontSee('REG-2026')
            ->assertDontSee('Tahapan Proses');
    }

    public function test_nomor_ditemukan_menampilkan_detail_status_dan_tahapan()
    {
        $this->pasangSumber($this->dataSelesai());

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertSee('Rina Sampel')
            ->assertSee('Jl. Sampel Indah No. 15, Kota Parepare')
            ->assertSee('Izin Usaha Pariwisata')
            ->assertSee('Izin telah selesai')
            ->assertSee('1 September 2026')
            ->assertSee('5 September 2026')
            ->assertSee('10 September 2026')
            ->assertSee('12 September 2026')
            ->assertSee('15 September 2026')
            ->assertSee('Tahapan Proses');
    }

    public function test_status_berkas_belum_selesai_dan_tanggal_kosong_tampil_belum()
    {
        $data = $this->dataSelesai(['kd_verifikasi' => '6', 'tgl_rekomendasi' => null]);
        $data['verifikasi'] = $data['master'] = $data['list'] = null;
        $this->pasangSumber($data);

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertSee('Diserahkan ke Tim Teknis')
            ->assertDontSee('Izin telah selesai')
            ->assertSee('Belum');
    }

    public function test_kekurangan_berkas_menampilkan_saran()
    {
        $data = $this->dataSelesai(['kd_verifikasi' => '2']);
        $data['verifikasi'] = $data['master'] = $data['list'] = null;
        $this->pasangSumber($data);

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertSee('Kekurangan berkas, dikembalikan ke pemohon')
            ->assertSee('dikembalikan karena ada yang kurang');
    }

    public function test_nomor_tidak_ditemukan_menampilkan_pesan()
    {
        $this->pasangSumber(null);

        $this->get('/lacak-perizinan?nomor=9999999999')->assertOk()
            ->assertSee('Data tidak ditemukan')
            ->assertDontSee('Tahapan Proses');
    }

    public function test_nomor_kosong_bukan_angka_atau_terlalu_panjang_ditolak_tanpa_ke_database()
    {
        // Tanpa pasangSumber: bila validasi gagal, sumber data tidak boleh dipanggil
        $this->get('/lacak-perizinan?nomor=')->assertOk()->assertSee('Nomor pendaftaran wajib diisi.');
        $this->get('/lacak-perizinan?nomor=abc123')->assertOk()->assertSee('hanya berisi angka');
        $this->get('/lacak-perizinan?nomor=' . str_repeat('1', 21))->assertOk()->assertSee('terlalu panjang');
        $this->get('/lacak-perizinan?nomor=' . urlencode("1' OR '1'='1"))->assertOk()->assertSee('hanya berisi angka');
    }

    public function test_sumber_data_error_menampilkan_pesan_ramah_tanpa_detail_teknis_dan_tercatat_di_log()
    {
        Log::shouldReceive('error')->atLeast()->once();
        $this->pasangSumber(new LayananLacakTidakTersedia('Tidak bisa terhubung ke DSN "kpp": rahasia teknis'));

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertSee('Layanan pelacakan sedang tidak tersedia')
            ->assertDontSee('rahasia teknis')
            ->assertDontSee('DSN')
            ->assertDontSee('Tahapan Proses');
    }

    public function test_pencarian_dibatasi_per_ip()
    {
        config(['lacak_perizinan.maks_pencarian_per_menit' => 3]);
        $this->pasangSumber(null);

        for ($i = 0; $i < 3; $i++) {
            $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()->assertSee('Data tidak ditemukan');
        }

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertSee('Terlalu banyak pencarian')
            ->assertDontSee('Data tidak ditemukan');
    }

    public function test_teks_berbahaya_dari_database_tampil_sebagai_teks_biasa()
    {
        $this->pasangSumber($this->dataSelesai(['nama1' => '<script>alert(1)</script>', 'alamat1' => '<img src=x onerror=alert(2)>']));

        $this->get('/lacak-perizinan?nomor=2026092329')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<img src=x', false);
    }

    public function test_koneksi_tanpa_dsn_melempar_exception_aplikasi()
    {
        config(['lacak_perizinan.dsn' => '']);

        $this->expectException(LayananLacakTidakTersedia::class);
        (new KoneksiKpp())->ambilSatu('SELECT 1 FROM t_daftar WHERE keynum = ?', ['1']);
    }

    public function test_koneksi_ke_dsn_yang_tidak_ada_melempar_exception_aplikasi()
    {
        config(['lacak_perizinan.dsn' => 'dsn_tidak_ada_xyz']);

        $this->expectException(LayananLacakTidakTersedia::class);
        (new KoneksiKpp())->ambilSatu('SELECT 1 FROM t_daftar WHERE keynum = ?', ['1']);
    }

    public function test_portal_menautkan_kartu_ke_halaman_lacak_perizinan()
    {
        $this->get('/')->assertOk()
            ->assertSee(route('lacak-perizinan'), false)
            ->assertDontSee('website/public/tracking', false);
    }
}
