<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Simpan dan hapus gambar unggahan admin di public/uploads/{folder}.
 * Kolom database menyimpan path relatif, misalnya "uploads/berita/abc123.jpg".
 */
class GambarUnggah
{
    /**
     * Simpan file dengan nama acak buatan sistem. Mengembalikan path relatif.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  string  $folder  Nama folder di dalam public/uploads (mis. "berita")
     * @return string
     */
    public static function simpan(UploadedFile $file, $folder)
    {
        $ekstensi = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $nama = bin2hex(random_bytes(8)) . '-' . time() . '.' . $ekstensi;

        $file->move(public_path('uploads/' . $folder), $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    /**
     * Simpan berkas dokumen (mis. pdf, doc, docx) dengan nama acak. Ekstensi diambil dari isi file,
     * lalu dari nama asli, dan hanya dari daftar yang diizinkan.
     *
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  string  $folder
     * @param  array  $ekstensiBoleh
     * @return string  Path relatif
     */
    public static function simpanBerkas(UploadedFile $file, $folder, array $ekstensiBoleh)
    {
        $ekstensi = strtolower($file->guessExtension() ?: '');
        if (!in_array($ekstensi, $ekstensiBoleh, true)) {
            $ekstensi = strtolower($file->getClientOriginalExtension());
        }
        if (!in_array($ekstensi, $ekstensiBoleh, true)) {
            $ekstensi = $ekstensiBoleh[0];
        }

        $nama = bin2hex(random_bytes(8)) . '-' . time() . '.' . $ekstensi;
        $file->move(public_path('uploads/' . $folder), $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    /**
     * Hapus file lama. Hanya file di dalam public/uploads/{folder} yang boleh dihapus;
     * URL luar dan path lain diabaikan.
     *
     * @param  string|null  $path
     * @param  string  $folder
     * @return void
     */
    public static function hapus($path, $folder)
    {
        $awal = 'uploads/' . $folder . '/';

        if ($path && strpos($path, $awal) === 0 && strpos($path, '..') === false && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
