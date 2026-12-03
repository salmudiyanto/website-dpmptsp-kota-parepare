<?php

namespace App\Services\Kpp;

use App\Exceptions\LayananLacakTidakTersedia;
use PDO;
use Throwable;

/**
 * Koneksi ODBC (hanya baca) ke database perizinan. Koneksi dibuka saat pertama dibutuhkan.
 * Semua query memakai parameter; kegagalan apa pun diubah menjadi LayananLacakTidakTersedia.
 */
class KoneksiKpp
{
    /** @var PDO|null */
    protected $pdo;

    /**
     * Ambil satu baris (kolom huruf kecil, teks UTF-8) atau null bila tidak ada.
     *
     * @param  string  $sql  Hanya SELECT, dengan tanda tanya (?) sebagai parameter
     * @param  array  $parameter
     * @return array|null
     */
    public function ambilSatu($sql, array $parameter = [])
    {
        try {
            $pernyataan = $this->koneksi()->prepare($sql);
            $pernyataan->execute($parameter);
            $baris = $pernyataan->fetch(PDO::FETCH_ASSOC);
            $pernyataan->closeCursor();
        } catch (Throwable $e) {
            throw new LayananLacakTidakTersedia('Query database perizinan gagal: ' . $e->getMessage(), 0, $e);
        }

        return $baris === false ? null : $this->keUtf8($baris);
    }

    /** @return PDO */
    protected function koneksi()
    {
        if ($this->pdo) {
            return $this->pdo;
        }

        $dsn = trim((string) config('lacak_perizinan.dsn'));
        if ($dsn === '') {
            throw new LayananLacakTidakTersedia('LACAK_ODBC_DSN belum diisi di .env.');
        }

        try {
            // Untuk PDO ODBC, cukup nama DSN setelah "odbc:" (bentuk "DSN=nama" tidak dikenali)
            $this->pdo = new PDO('odbc:' . $dsn, (string) config('lacak_perizinan.user'), (string) config('lacak_perizinan.password'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_CASE => PDO::CASE_LOWER,
                PDO::ATTR_TIMEOUT => (int) config('lacak_perizinan.timeout', 10),
            ]);
        } catch (Throwable $e) {
            throw new LayananLacakTidakTersedia('Tidak bisa terhubung ke DSN "' . $dsn . '": ' . $e->getMessage(), 0, $e);
        }

        return $this->pdo;
    }

    /** Ubah teks yang bukan UTF-8 (sesuai LACAK_ODBC_ENCODING) menjadi UTF-8 */
    protected function keUtf8(array $baris)
    {
        $encoding = (string) config('lacak_perizinan.encoding', 'Windows-1252');

        foreach ($baris as $kolom => $nilai) {
            if (is_string($nilai) && $nilai !== '' && !mb_check_encoding($nilai, 'UTF-8')) {
                $baris[$kolom] = mb_convert_encoding($nilai, 'UTF-8', $encoding);
            }
        }

        return $baris;
    }
}
