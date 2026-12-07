<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    // Setiap test dimulai dari database kosong (migrasi dijalankan ulang bila perlu, data dibersihkan per test)
    use RefreshDatabase;

    /** Folder yang dipakai controller untuk menyimpan unggahan (langsung ke public/) */
    protected $folderUnggahan = ['uploads', 'images/aplikasi'];

    /** @var array berkas yang sudah ada sebelum test, supaya tidak ikut terhapus */
    private $berkasAwal = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->berkasAwal = $this->daftarBerkasUnggahan();
    }

    protected function tearDown(): void
    {
        // Controller menyimpan file ke public_path(), bukan Storage, jadi bersihkan manual.
        // Jika setUp() gagal sebelum daftar awal dicatat (mis. pengaman database test), JANGAN hapus apa pun:
        // kalau tidak, semua file unggahan asli ikut terhapus.
        if ($this->berkasAwal !== null) {
            foreach (array_diff($this->daftarBerkasUnggahan(), $this->berkasAwal) as $berkas) {
                @unlink($berkas);
            }
        }
        // Folder yang dibuat test harus tetap bisa ditulis web server (www-data di container)
        foreach ($this->folderUnggahan as $folder) {
            $path = public_path($folder);
            if (!is_dir($path)) {
                continue;
            }
            $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
            foreach ($iter as $item) {
                if ($item->isDir()) {
                    @chmod($item->getPathname(), 0777);
                }
            }
        }
        parent::tearDown();
    }

    private function daftarBerkasUnggahan()
    {
        $hasil = [];
        foreach ($this->folderUnggahan as $folder) {
            $path = public_path($folder);
            if (!is_dir($path)) {
                continue;
            }
            $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
            foreach ($iter as $file) {
                if ($file->isFile()) {
                    $hasil[] = $file->getPathname();
                }
            }
        }
        return $hasil;
    }

    /** Buat user dengan role tertentu lalu login */
    protected function loginSebagai($role = 'superadmin', array $atribut = [])
    {
        $user = User::factory()->role($role)->create($atribut);
        $this->actingAs($user);
        return $user;
    }

    /**
     * PNG asli 1x1 piksel (tanpa ekstensi GD), dipadatkan dengan byte kosong sampai $kb kilobyte.
     */
    protected function fileGambarPalsu($nama = 'gambar.png', $kb = 1)
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');
        $isi = $png . str_repeat("\0", max(0, $kb * 1024 - strlen($png)));
        return UploadedFile::fake()->createWithContent($nama, $isi);
    }

    protected function filePdfPalsu($nama = 'dokumen.pdf', $kb = 10)
    {
        return UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }
}
