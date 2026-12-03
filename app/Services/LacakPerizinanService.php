<?php

namespace App\Services;

use App\Services\Kpp\StatusPerizinan;
use App\Services\Kpp\SumberDataPerizinan;

/**
 * Pencarian berkas perizinan berdasarkan nomor pendaftaran (t_daftar.keynum).
 * Data dibaca dari SumberDataPerizinan (database kpp lewat ODBC); aturan status ada di StatusPerizinan.
 */
class LacakPerizinanService
{
    /** @var SumberDataPerizinan */
    protected $sumber;

    /** @var StatusPerizinan */
    protected $status;

    public function __construct(SumberDataPerizinan $sumber, StatusPerizinan $status)
    {
        $this->sumber = $sumber;
        $this->status = $status;
    }

    /**
     * @param  string|null  $nomor
     * @return array|null  Data berkas, atau null jika tidak ditemukan
     *
     * @throws \App\Exceptions\LayananLacakTidakTersedia
     */
    public function cari($nomor)
    {
        $nomor = trim((string) $nomor);
        if ($nomor === '') {
            return null;
        }

        $data = $this->sumber->ambil($nomor);
        if ($data === null) {
            return null;
        }

        $hasil = $this->status->hitung($data);
        $selesai = 0;
        foreach ($hasil['langkah'] as $langkah) {
            if ($langkah['selesai']) {
                $selesai++;
            }
        }

        return [
            'nomor' => trim((string) $data['daftar']['keynum']),
            'nama' => trim((string) $data['daftar']['nama1']),
            'alamat' => trim((string) $data['daftar']['alamat1']),
            'izin' => trim((string) $data['daftar']['nama_izin']) !== '' ? trim((string) $data['daftar']['nama_izin']) : '-',
            'status' => $hasil['status'],
            'jenis' => $hasil['jenis'],
            'langkah' => $hasil['langkah'],
            'tahap_selesai' => $selesai,
            'tahap_total' => count($hasil['langkah']),
        ];
    }
}
