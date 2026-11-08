<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    private $url = '/admin/announcements';

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('superadmin');
    }

    private function dataGambar(array $ubah = [])
    {
        return array_merge([
            'judul' => 'Pengumuman Uji',
            'tipe_media' => 'gambar',
            'media_file' => $this->fileGambarPalsu('banner.jpg'),
            'urutan' => 1,
        ], $ubah);
    }

    public function test_index_kosong_dan_berisi()
    {
        $this->get($this->url)->assertOk();
        Announcement::factory()->create(['judul' => 'TampilXyz']);
        $this->get($this->url)->assertOk()->assertSee('TampilXyz');
    }

    public function test_form_tambah_dan_ubah_terbuka()
    {
        $this->get($this->url . '/create')->assertOk();
        $a = Announcement::factory()->create();
        $this->get("{$this->url}/{$a->id}/edit")->assertOk();
        $this->get($this->url . '/99999/edit')->assertNotFound();
    }

    public function test_simpan_gambar_valid_dan_label_bawaan()
    {
        $this->post($this->url, $this->dataGambar())->assertRedirect($this->url)->assertSessionHas('success');
        $a = Announcement::first();
        $this->assertSame('Lihat Selengkapnya', $a->tautan_label);
        $this->assertTrue($a->is_active);
        $this->assertFileExists(public_path($a->media_path));
    }

    public function test_gambar_wajib_untuk_tipe_gambar()
    {
        $this->post($this->url, $this->dataGambar(['media_file' => null]))->assertSessionHasErrors('media_file');
    }

    public function test_file_bukan_gambar_ditolak_untuk_tipe_gambar()
    {
        $this->post($this->url, $this->dataGambar(['media_file' => $this->filePdfPalsu()]))->assertSessionHasErrors('media_file');
    }

    public function test_simpan_video_upload_valid()
    {
        $video = UploadedFile::fake()->create('klip.mp4', 500, 'video/mp4');
        $this->post($this->url, ['tipe_media' => 'video_upload', 'media_file' => $video])->assertSessionHasNoErrors();
        $this->assertSame('video_upload', Announcement::first()->tipe_media);
    }

    public function test_video_wajib_untuk_tipe_video()
    {
        $this->post($this->url, ['tipe_media' => 'video_upload'])->assertSessionHasErrors('media_file');
    }

    public function test_youtube_tanpa_tautan_ditolak_dan_dengan_tautan_diterima()
    {
        $this->post($this->url, ['tipe_media' => 'youtube'])->assertSessionHasErrors('youtube_url');
        $this->post($this->url, ['tipe_media' => 'youtube', 'youtube_url' => 'https://youtu.be/abc123'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('announcements', ['tipe_media' => 'youtube', 'youtube_url' => 'https://youtu.be/abc123']);
    }

    public function test_tipe_media_di_luar_daftar_ditolak()
    {
        $this->post($this->url, $this->dataGambar(['tipe_media' => 'audio']))->assertSessionHasErrors('tipe_media');
    }

    public function test_tautan_url_harus_valid()
    {
        $this->post($this->url, $this->dataGambar(['tautan_url' => 'bukan url']))->assertSessionHasErrors('tautan_url');
        $this->post($this->url, $this->dataGambar(['tautan_url' => 'https://contoh.go.id']))->assertSessionHasNoErrors();
    }

    public function test_toggle_mengubah_status()
    {
        $a = Announcement::factory()->create(['is_active' => true]);
        $this->post("{$this->url}/{$a->id}/toggle")->assertSessionHas('success');
        $this->assertFalse($a->fresh()->is_active);
        $this->post("{$this->url}/{$a->id}/toggle");
        $this->assertTrue($a->fresh()->is_active);
        $this->post("{$this->url}/99999/toggle")->assertNotFound();
    }

    public function test_ubah_tanpa_file_baru_mempertahankan_media_lama()
    {
        $a = Announcement::factory()->create(['media_path' => 'uploads/announcements/lama.jpg']);
        $this->put("{$this->url}/{$a->id}", ['judul' => 'BaruXyz', 'tipe_media' => 'gambar', 'urutan' => 1])->assertRedirect($this->url);
        $this->assertDatabaseHas('announcements', ['id' => $a->id, 'judul' => 'BaruXyz', 'media_path' => 'uploads/announcements/lama.jpg']);
    }

    public function test_hapus_menghapus_data_dan_file()
    {
        $this->post($this->url, $this->dataGambar());
        $a = Announcement::first();
        $path = public_path($a->media_path);
        $this->assertFileExists($path);

        $this->delete("{$this->url}/{$a->id}")->assertRedirect($this->url);
        $this->assertDatabaseMissing('announcements', ['id' => $a->id]);
        $this->assertFileDoesNotExist($path);
        $this->delete($this->url . '/99999')->assertNotFound();
    }
}
