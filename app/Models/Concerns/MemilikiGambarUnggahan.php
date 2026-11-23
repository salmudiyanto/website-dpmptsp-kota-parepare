<?php

namespace App\Models\Concerns;

/**
 * Alamat gambar untuk model dengan kolom "gambar".
 * Path upload ditampilkan lewat asset(); URL http(s) lama dikembalikan apa adanya.
 */
trait MemilikiGambarUnggahan
{
    public function getGambarUrlAttribute()
    {
        $gambar = trim((string) $this->gambar);
        if ($gambar === '') {
            return null;
        }

        if (strpos($gambar, 'http://') === 0 || strpos($gambar, 'https://') === 0) {
            return $gambar;
        }

        return asset(ltrim($gambar, '/'));
    }
}
