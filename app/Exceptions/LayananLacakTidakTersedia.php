<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Database perizinan tidak bisa dihubungi atau query gagal.
 * Pesan teknis hanya untuk log; pengunjung hanya melihat pesan ramah.
 */
class LayananLacakTidakTersedia extends RuntimeException
{
}
