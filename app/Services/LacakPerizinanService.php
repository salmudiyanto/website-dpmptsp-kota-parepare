<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Pencarian berkas perizinan berdasarkan nomor pendaftaran.
 *
 * Sementara membaca data contoh dari config/lacak_perizinan.php.
 * Saat sistem perizinan asli siap, cukup ganti isi cari() dan contohNomor().
 */
class LacakPerizinanService
{
    /** Urutan tahap: kolom data => label di halaman */
    protected $tahap = [
        'tanggal_daftar' => 'Didaftarkan',
        'tanggal_admin' => 'Disetujui Admin',
        'tanggal_tim_teknis' => 'Disetujui Tim Teknis',
        'tanggal_kepala_dinas' => 'Divalidasi Kepala Dinas',
    ];

    /**
     * @param  string|null  $nomor
     * @return array|null  Data berkas, atau null jika tidak ditemukan
     */
    public function cari($nomor)
    {
        $nomor = $this->normalisasi($nomor);
        if ($nomor === '') {
            return null;
        }

        foreach ((array) config('lacak_perizinan.berkas', []) as $berkas) {
            if ($this->normalisasi($berkas['nomor'] ?? '') === $nomor) {
                return $this->susun($berkas);
            }
        }

        return null;
    }

    /** Nomor contoh yang bisa dicoba pengunjung selama memakai data dummy */
    public function contohNomor()
    {
        $nomor = [];
        foreach ((array) config('lacak_perizinan.berkas', []) as $berkas) {
            $nomor[] = $berkas['nomor'];
        }

        return $nomor;
    }

    protected function normalisasi($nomor)
    {
        return strtoupper(trim((string) $nomor));
    }

    protected function susun(array $berkas)
    {
        $langkah = [];
        $selesai = 0;
        foreach ($this->tahap as $kolom => $label) {
            $tanggal = $berkas[$kolom] ?? null;
            if ($tanggal) {
                $selesai++;
            }
            $langkah[] = [
                'label' => $label,
                'tanggal' => $tanggal ? Carbon::parse($tanggal)->locale('id')->translatedFormat('j F Y') : null,
                'selesai' => (bool) $tanggal,
            ];
        }

        return [
            'nomor' => $berkas['nomor'],
            'nama' => $berkas['nama'],
            'alamat' => $berkas['alamat'],
            'izin' => $berkas['izin'],
            'status' => $berkas['status'],
            'langkah' => $langkah,
            'tahap_selesai' => $selesai,
            'tahap_total' => count($this->tahap),
        ];
    }
}
