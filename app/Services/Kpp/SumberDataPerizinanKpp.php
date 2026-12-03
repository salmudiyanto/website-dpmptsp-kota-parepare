<?php

namespace App\Services\Kpp;

/**
 * Membaca data perizinan dari database kpp. Hanya SELECT; tahap berikutnya hanya
 * di-query bila tahap sebelumnya ditemukan:
 *   t_daftar -> (kd_verifikasi = 5) t_verifikasi_berkas -> t_master_data -> t_list_ijin
 */
class SumberDataPerizinanKpp implements SumberDataPerizinan
{
    /** @var KoneksiKpp */
    protected $koneksi;

    public function __construct(KoneksiKpp $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function ambil($nomor)
    {
        $daftar = $this->koneksi->ambilSatu(
            'SELECT TOP 1 d.keynum, d.nama1, d.alamat1, d.tgldaftar, d.tgl_rekomendasi, d.kd_verifikasi, m.fname AS nama_izin '
            . 'FROM t_daftar d LEFT JOIN tmenu m ON d.kodeijin = m.fcode WHERE d.keynum = ?',
            [$nomor]
        );

        if ($daftar === null) {
            return null;
        }

        $hasil = ['daftar' => $daftar, 'verifikasi' => null, 'master' => null, 'list' => null];

        if (trim((string) $daftar['kd_verifikasi']) !== '5') {
            return $hasil;
        }

        $hasil['verifikasi'] = $this->koneksi->ambilSatu(
            'SELECT TOP 1 no_berkas, tgl_verifikasi FROM t_verifikasi_berkas WHERE no_berkas = ?',
            [$nomor]
        );
        if ($hasil['verifikasi'] === null) {
            return $hasil;
        }

        // Bila satu nomor punya lebih dari satu baris, dipakai yang terbaru
        $hasil['master'] = $this->koneksi->ambilSatu(
            'SELECT TOP 1 keynum, no_berkas FROM t_master_data WHERE no_berkas = ? ORDER BY tanggal_daftar DESC',
            [$nomor]
        );
        if ($hasil['master'] === null) {
            return $hasil;
        }

        $hasil['list'] = $this->koneksi->ambilSatu(
            'SELECT TOP 1 keynum, kd_verifikasi2, kd_validasi, tgl_verifikasi2, tgl_validasi FROM t_list_ijin WHERE keynum = ?',
            [$hasil['master']['keynum']]
        );

        return $hasil;
    }
}
