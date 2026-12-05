<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\GalleryMedia;
use App\Models\User;
use App\Support\GambarUnggah;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Isi album galeri: foto (maks. 20) dan video MP4 (maks. 3, 50 MB) dikelola lewat AJAX.
 */
class GalleryMediaTest extends TestCase
{
    protected function tearDown(): void
    {
        foreach (GalleryMedia::pluck('berkas')->merge(Gallery::pluck('gambar')) as $path) {
            if ($path && (strpos($path, 'uploads/galeri/') === 0 || strpos($path, 'uploads/galeri-video/') === 0) && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    /** Album dengan satu foto sampul yang sungguh ada sebagai file */
    private function albumDenganSampul(array $atribut = [])
    {
        $album = Gallery::factory()->create(array_merge(['gambar' => ''], $atribut));
        $path = GambarUnggah::simpan($this->fileGambarPalsu('sampul.png', 5), 'galeri');
        $album->media()->create(['jenis' => 'foto', 'berkas' => $path, 'urutan' => 1]);
        $album->update(['gambar' => $path]);

        return $album->fresh();
    }

    private function unggahFoto($album, $nama = 'foto.png', $kb = 5)
    {
        return $this->postJson('/admin/galleries/' . $album->id . '/foto', ['gambar' => $this->fileGambarPalsu($nama, $kb)]);
    }

    private function unggahVideo($album, $nama = 'klip.mp4', $kb = 500)
    {
        return $this->postJson('/admin/galleries/' . $album->id . '/video', ['video' => UploadedFile::fake()->create($nama, $kb, 'video/mp4')]);
    }

    public function test_unggah_foto_menambah_foto_di_urutan_terakhir()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();

        $this->unggahFoto($album)->assertStatus(201)->assertJsonCount(2, 'foto')->assertJsonPath('foto.1.sampul', false);

        $this->assertSame(2, $album->fotoMedia()->count());
        $this->assertStringStartsWith('uploads/galeri/', $album->fotoMedia()->orderBy('urutan')->get()[1]->berkas);
    }

    public function test_foto_ke_21_ditolak()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();
        for ($i = 2; $i <= Gallery::MAKS_FOTO; $i++) {
            $this->unggahFoto($album, 'f' . $i . '.png')->assertStatus(201);
        }

        $this->unggahFoto($album, 'lebih.png')->assertStatus(422);
        $this->assertSame(Gallery::MAKS_FOTO, $album->fotoMedia()->count());
    }

    public function test_foto_bukan_gambar_atau_lebih_dari_2mb_ditolak()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();

        $this->postJson('/admin/galleries/' . $album->id . '/foto', ['gambar' => $this->filePdfPalsu('dok.pdf', 10)])->assertStatus(422);
        $this->unggahFoto($album, 'besar.png', 2100)->assertStatus(422);
        $this->assertSame(1, $album->fotoMedia()->count());
    }

    public function test_unggah_video_mp4_tersimpan_di_folder_video()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();

        $this->unggahVideo($album)->assertStatus(201)->assertJsonCount(1, 'video');

        $video = $album->videoMedia()->first();
        $this->assertStringStartsWith('uploads/galeri-video/', $video->berkas);
        $this->assertStringEndsWith('.mp4', $video->berkas);
        $this->assertFileExists(public_path($video->berkas));
    }

    public function test_video_bukan_mp4_atau_lebih_dari_50mb_ditolak()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();

        $this->postJson('/admin/galleries/' . $album->id . '/video', ['video' => UploadedFile::fake()->create('klip.avi', 100, 'video/x-msvideo')])->assertStatus(422);
        $this->postJson('/admin/galleries/' . $album->id . '/video', ['video' => UploadedFile::fake()->image('foto.jpg')])->assertStatus(422);
        $this->unggahVideo($album, 'besar.mp4', 51300)->assertStatus(422);

        $this->assertSame(0, $album->videoMedia()->count());
    }

    public function test_video_ke_4_ditolak()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();
        for ($i = 1; $i <= Gallery::MAKS_VIDEO; $i++) {
            $this->unggahVideo($album, 'v' . $i . '.mp4', 100)->assertStatus(201);
        }

        $this->unggahVideo($album, 'lebih.mp4', 100)->assertStatus(422);
        $this->assertSame(Gallery::MAKS_VIDEO, $album->videoMedia()->count());
    }

    public function test_pindah_foto_mengubah_sampul_dan_kolom_gambar()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();
        $this->unggahFoto($album);
        $kedua = $album->fotoMedia()->orderBy('urutan')->get()[1];

        $this->postJson('/admin/galleries/' . $album->id . '/media/' . $kedua->id . '/pindah', ['arah' => 'naik'])
            ->assertOk()->assertJsonPath('foto.0.id', $kedua->id)->assertJsonPath('foto.0.sampul', true);

        $this->assertSame($kedua->berkas, $album->fresh()->gambar);
    }

    public function test_hapus_foto_menghapus_file_dan_foto_terakhir_tidak_bisa_dihapus()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();
        $this->unggahFoto($album);
        $kedua = $album->fotoMedia()->orderBy('urutan')->get()[1];
        $path = $kedua->berkas;

        $this->deleteJson('/admin/galleries/' . $album->id . '/media/' . $kedua->id)->assertOk();
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertSame(1, $album->fotoMedia()->count());

        $terakhir = $album->fotoMedia()->first();
        $this->deleteJson('/admin/galleries/' . $album->id . '/media/' . $terakhir->id)->assertStatus(422);
        $this->assertSame(1, $album->fotoMedia()->count());
    }

    public function test_hapus_video_menghapus_file()
    {
        $this->loginSebagai('editor');
        $album = $this->albumDenganSampul();
        $this->unggahVideo($album);
        $video = $album->videoMedia()->first();
        $path = $video->berkas;

        $this->deleteJson('/admin/galleries/' . $album->id . '/media/' . $video->id)->assertOk()->assertJsonCount(0, 'video');

        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_media_milik_album_lain_tidak_bisa_dihapus()
    {
        $this->loginSebagai('editor');
        $a = $this->albumDenganSampul();
        $b = $this->albumDenganSampul();
        $milikB = $b->fotoMedia()->first();

        $this->deleteJson('/admin/galleries/' . $a->id . '/media/' . $milikB->id)->assertNotFound();
    }

    public function test_sekretariat_hanya_mengelola_isi_album_miliknya()
    {
        $saya = $this->loginSebagai('sekretariat');
        $lain = User::factory()->role('editor')->create();
        $milikSaya = $this->albumDenganSampul(['user_id' => $saya->id]);
        $milikLain = $this->albumDenganSampul(['user_id' => $lain->id]);
        $fotoLain = $milikLain->fotoMedia()->first();

        $this->unggahFoto($milikSaya)->assertStatus(201);
        $this->unggahVideo($milikSaya)->assertStatus(201);

        $this->unggahFoto($milikLain)->assertForbidden();
        $this->unggahVideo($milikLain)->assertForbidden();
        $this->deleteJson('/admin/galleries/' . $milikLain->id . '/media/' . $fotoLain->id)->assertForbidden();
        $this->postJson('/admin/galleries/' . $milikLain->id . '/media/' . $fotoLain->id . '/pindah', ['arah' => 'turun'])->assertForbidden();
        $this->assertSame(1, $milikLain->fotoMedia()->count());
    }
}
