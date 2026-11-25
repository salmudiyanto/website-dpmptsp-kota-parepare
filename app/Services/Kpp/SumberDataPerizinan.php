<?php

namespace App\Services\Kpp;

/**
 * Sumber data perizinan untuk halaman Lacak Perizinan.
 * Implementasi asli membaca database kpp lewat ODBC; test memakai sumber data palsu.
 */
interface SumberDataPerizinan
{
    /**
     * Data mentah satu nomor pendaftaran, atau null bila tidak ditemukan di t_daftar.
     *
     * @param  string  $nomor
     * @return array|null  Kunci: daftar (array), verifikasi, master, list (array atau null)
     *
     * @throws \App\Exceptions\LayananLacakTidakTersedia
     */
    public function ambil($nomor);
}
