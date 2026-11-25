<?php

namespace App\Services\Kpp;

use Carbon\Carbon;

/**
 * Aturan status berkas perizinan. Hanya menerima data mentah dari SumberDataPerizinan,
 * tanpa koneksi database, sehingga mudah dibaca dan diuji.
 *
 * Jenis status (untuk warna di halaman): proses, perlu_tindakan, selesai.
 */
class StatusPerizinan
{
    const JENIS_PROSES = 'proses';
    const JENIS_PERLU_TINDAKAN = 'perlu_tindakan';
    const JENIS_SELESAI = 'selesai';

    const STATUS_LAINNYA = 'Sedang diproses';

    /** Status dari t_daftar.kd_verifikasi */
    protected $statusDaftar = [
        '0' => 'Pendaftaran baru, menunggu verifikasi Front Office',
        '6' => 'Diserahkan ke Tim Teknis',
        '2' => 'Kekurangan berkas, dikembalikan ke pemohon',
        '3' => 'Berkas telah diperbarui, menunggu verifikasi Front Office',
        '1' => 'Rekomendasi telah terbit, menunggu verifikasi Kepala Seksi',
        '5' => 'Telah diverifikasi Back Office, menunggu disposisi',
    ];

    /**
     * @param  array  $data  Kunci: daftar, verifikasi, master, list (lihat SumberDataPerizinan)
     * @return array  status, jenis, langkah (label, tanggal, selesai)
     */
    public function hitung(array $data)
    {
        $daftar = $data['daftar'];
        $verifikasi = isset($data['verifikasi']) ? $data['verifikasi'] : null;
        $master = isset($data['master']) ? $data['master'] : null;
        $list = isset($data['list']) ? $data['list'] : null;

        $kode = trim((string) $daftar['kd_verifikasi']);
        $status = isset($this->statusDaftar[$kode]) ? $this->statusDaftar[$kode] : self::STATUS_LAINNYA;
        $jenis = $kode === '2' ? self::JENIS_PERLU_TINDAKAN : self::JENIS_PROSES;

        // Tahap lanjutan hanya berlaku setelah verifikasi Back Office (kd_verifikasi = 5)
        if ($kode === '5' && $verifikasi) {
            $status = 'Menunggu izin diterbitkan';

            if ($master) {
                $status = 'Menunggu disposisi ke Kepala Bidang';

                if ($list) {
                    list($status, $jenis) = $this->statusDariListIjin($list, $status);
                }
            }
        }

        return [
            'status' => $status,
            'jenis' => $jenis,
            'langkah' => $this->langkah($daftar, $verifikasi, $list),
        ];
    }

    /** Status dari t_list_ijin: validasi Kepala Dinas lebih akhir daripada verifikasi Kepala Bidang */
    protected function statusDariListIjin(array $list, $statusSebelumnya)
    {
        if (trim((string) $list['kd_validasi']) === '1') {
            return ['Izin telah selesai', self::JENIS_SELESAI];
        }

        $verifikasi2 = trim((string) $list['kd_verifikasi2']);

        if ($verifikasi2 === '0') {
            return ['Menunggu verifikasi Kepala Bidang', self::JENIS_PROSES];
        }

        if ($verifikasi2 === '1') {
            return ['Telah diverifikasi Kepala Bidang, menunggu validasi Kepala Dinas', self::JENIS_PROSES];
        }

        return [self::STATUS_LAINNYA, self::JENIS_PROSES];
    }

    protected function langkah(array $daftar, $verifikasi, $list)
    {
        $tahap = [
            ['Didaftarkan', isset($daftar['tgldaftar']) ? $daftar['tgldaftar'] : null],
            ['Rekomendasi terbit', isset($daftar['tgl_rekomendasi']) ? $daftar['tgl_rekomendasi'] : null],
            ['Verifikasi berkas', $verifikasi && isset($verifikasi['tgl_verifikasi']) ? $verifikasi['tgl_verifikasi'] : null],
            ['Verifikasi Kepala Bidang', $list && isset($list['tgl_verifikasi2']) ? $list['tgl_verifikasi2'] : null],
            ['Validasi Kepala Dinas', $list && isset($list['tgl_validasi']) ? $list['tgl_validasi'] : null],
        ];

        $langkah = [];
        foreach ($tahap as $item) {
            $tanggal = $this->formatTanggal($item[1]);
            $langkah[] = ['label' => $item[0], 'tanggal' => $tanggal, 'selesai' => $tanggal !== null];
        }

        return $langkah;
    }

    /** Tanggal dari database (Y-m-d atau d/m/Y) menjadi mis. "12 Januari 2026"; null bila kosong/tidak valid */
    protected function formatTanggal($nilai)
    {
        $nilai = trim((string) $nilai);
        if ($nilai === '' || strpos($nilai, '0000') === 0) {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y', 'Y-m-d H:i:s'] as $format) {
            $tanggal = \DateTime::createFromFormat('!' . $format, $nilai);
            $galat = \DateTime::getLastErrors();
            if ($tanggal && empty($galat['warning_count']) && empty($galat['error_count'])) {
                return Carbon::instance($tanggal)->locale('id')->translatedFormat('j F Y');
            }
        }

        return null;
    }
}
