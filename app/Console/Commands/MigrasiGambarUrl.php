<?php

namespace App\Console\Commands;

use App\Models\Gallery;
use App\Models\NewsArticle;
use App\Models\NewsImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Mengunduh gambar berita dan galeri yang masih berupa URL (http/https),
 * menyimpannya sebagai file di public/uploads, lalu mengganti kolom gambar dengan path relatif.
 *
 *   php artisan gambar:migrasi-url --dry-run   (hanya menampilkan rencana)
 *   php artisan gambar:migrasi-url
 *
 * Aman dijalankan berulang kali: data yang sudah berupa path upload dilewati.
 * Lakukan backup database sebelum menjalankannya pada data asli.
 */
class MigrasiGambarUrl extends Command
{
    protected $signature = 'gambar:migrasi-url {--dry-run : Hanya tampilkan yang akan dilakukan, tanpa mengubah data}';

    protected $description = 'Unduh gambar berita dan galeri dari URL lalu simpan sebagai file upload';

    /** Ukuran maksimal gambar yang diunduh (byte) */
    const MAKS_BYTE = 5242880;

    protected $ekstensiPerTipe = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_WEBP => 'webp',
    ];

    public function handle()
    {
        $dryRun = (bool) $this->option('dry-run');
        $ringkasan = ['berhasil' => 0, 'dilewati' => 0, 'gagal' => 0];

        if ($dryRun) {
            $this->info('Mode uji coba (--dry-run): tidak ada data atau file yang diubah.');
        }

        $target = [
            ['label' => 'Berita', 'model' => NewsArticle::class, 'folder' => 'berita', 'judul' => 'judul'],
            ['label' => 'Galeri', 'model' => Gallery::class, 'folder' => 'galeri', 'judul' => 'judul'],
        ];

        foreach ($target as $t) {
            $kelas = $t['model'];
            foreach ($kelas::orderBy('id')->get() as $item) {
                $gambar = trim((string) $item->gambar);

                if (!$this->berupaUrl($gambar)) {
                    $ringkasan['dilewati']++;
                    continue;
                }

                $nama = $t['label'] . ' #' . $item->id . ' (' . $item->{$t['judul']} . ')';

                if ($dryRun) {
                    $this->line('AKAN diunduh: ' . $nama . ' <- ' . $gambar);
                    $ringkasan['berhasil']++;
                    continue;
                }

                $hasil = $this->unduh($gambar, $t['folder']);
                if ($hasil['path'] === null) {
                    $this->warn('GAGAL: ' . $nama . ' - ' . $hasil['pesan']);
                    $ringkasan['gagal']++;
                    continue;
                }

                $item->gambar = $hasil['path'];
                $item->save();

                // Berita punya daftar gambar sendiri; gambar pertama (sampul) harus mengikuti path baru
                if ($item instanceof NewsArticle) {
                    NewsImage::where('news_article_id', $item->id)->where('gambar', $gambar)->update(['gambar' => $hasil['path']]);
                }
                // Album galeri punya daftar foto sendiri; foto yang memakai URL lama harus mengikuti path baru
                if ($item instanceof Gallery) {
                    \App\Models\GalleryMedia::where('gallery_id', $item->id)->where('jenis', 'foto')->where('berkas', $gambar)->update(['berkas' => $hasil['path']]);
                }
                $this->line('OK: ' . $nama . ' -> ' . $hasil['path']);
                $ringkasan['berhasil']++;
            }
        }

        $this->line('');
        $this->info('Ringkasan: ' . $ringkasan['berhasil'] . ' ' . ($dryRun ? 'akan diproses' : 'berhasil')
            . ', ' . $ringkasan['dilewati'] . ' dilewati, ' . $ringkasan['gagal'] . ' gagal.');

        return 0;
    }

    protected function berupaUrl($nilai)
    {
        return strpos($nilai, 'http://') === 0 || strpos($nilai, 'https://') === 0;
    }

    /**
     * @return array ['path' => string|null, 'pesan' => string]
     */
    protected function unduh($url, $folder)
    {
        try {
            $respons = Http::timeout(20)->get($url);
        } catch (\Exception $e) {
            return ['path' => null, 'pesan' => 'tidak bisa diunduh (' . $e->getMessage() . ')'];
        }

        if (!$respons->successful()) {
            return ['path' => null, 'pesan' => 'respons HTTP ' . $respons->status()];
        }

        $isi = (string) $respons->body();
        if ($isi === '' || strlen($isi) > self::MAKS_BYTE) {
            return ['path' => null, 'pesan' => 'file kosong atau lebih dari 5 MB'];
        }

        $info = @getimagesizefromstring($isi);
        if ($info === false || !isset($this->ekstensiPerTipe[$info[2]])) {
            return ['path' => null, 'pesan' => 'bukan gambar jpg, png, atau webp'];
        }

        $dir = public_path('uploads/' . $folder);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
            return ['path' => null, 'pesan' => 'folder tujuan tidak bisa dibuat'];
        }

        $nama = bin2hex(random_bytes(8)) . '-' . time() . '.' . $this->ekstensiPerTipe[$info[2]];
        if (@file_put_contents($dir . DIRECTORY_SEPARATOR . $nama, $isi) === false) {
            return ['path' => null, 'pesan' => 'file tidak bisa disimpan'];
        }

        return ['path' => 'uploads/' . $folder . '/' . $nama, 'pesan' => ''];
    }
}
