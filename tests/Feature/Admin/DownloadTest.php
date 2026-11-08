<?php

namespace Tests\Feature\Admin;

use App\Models\Download;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    private $url = '/admin/downloads';

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('perizinan');
    }

    private function data(array $ubah = [])
    {
        return array_merge([
            'judul' => 'Formulir Uji',
            'kategori' => 'Formulir',
            'tanggal_publikasi' => '2026-01-15',
            // field opsional yang selalu dikirim form (lihat TEMUAN #2)
            'nomor_regulasi' => '',
            'tipe_file' => '',
            'ukuran_file' => '',
            'file_path' => '',
            'unduh_count' => 0,
        ], $ubah);
    }

    public function test_index_kosong_dan_berisi()
    {
        $this->get($this->url)->assertOk();
        Download::factory()->create(['judul' => 'DokTampilXyz']);
        $this->get($this->url)->assertOk()->assertSee('DokTampilXyz');
    }

    public function test_form_tambah_dan_ubah_terbuka()
    {
        $this->get($this->url . '/create')->assertOk();
        $d = Download::factory()->create();
        $this->get("{$this->url}/{$d->id}/edit")->assertOk();
        $this->get($this->url . '/99999/edit')->assertNotFound();
    }

    public function test_simpan_tanpa_file_memakai_nilai_bawaan()
    {
        $this->post($this->url, $this->data())->assertRedirect($this->url)->assertSessionHas('success');
        $this->assertDatabaseHas('downloads', ['judul' => 'Formulir Uji', 'tipe_file' => 'PDF', 'file_path' => '#']);
    }

    public function test_simpan_dengan_upload_file()
    {
        $file = UploadedFile::fake()->create('panduan.pdf', 100, 'application/pdf');
        $this->post($this->url, $this->data(['file_upload' => $file]))->assertRedirect($this->url);

        $d = Download::first();
        $this->assertStringStartsWith('uploads/downloads/', $d->file_path);
        $this->assertFileExists(public_path($d->file_path));
        $this->assertSame('PDF', $d->tipe_file);
    }

    public function test_file_lebih_dari_20mb_ditolak()
    {
        $file = UploadedFile::fake()->create('besar.pdf', 21000, 'application/pdf');
        $this->post($this->url, $this->data(['file_upload' => $file]))->assertSessionHasErrors('file_upload');
        $this->assertSame(0, Download::count());
    }

    /** @dataProvider providerFieldWajib */
    public function test_field_wajib($field)
    {
        $this->post($this->url, $this->data([$field => '']))->assertSessionHasErrors($field);
    }

    public function providerFieldWajib()
    {
        return ['judul' => ['judul'], 'kategori' => ['kategori'], 'tanggal_publikasi' => ['tanggal_publikasi']];
    }

    public function test_tanggal_tidak_valid_ditolak()
    {
        $this->post($this->url, $this->data(['tanggal_publikasi' => 'bukan-tanggal']))->assertSessionHasErrors('tanggal_publikasi');
    }

    public function test_checkbox_is_active()
    {
        $this->post($this->url, $this->data(['judul' => 'AktifXyz', 'is_active' => '1']));
        $this->post($this->url, $this->data(['judul' => 'MatiXyz']));
        $this->assertDatabaseHas('downloads', ['judul' => 'AktifXyz', 'is_active' => 1]);
        $this->assertDatabaseHas('downloads', ['judul' => 'MatiXyz', 'is_active' => 0]);
    }

    public function test_regulasi_daerah_muncul_di_blok_regulasi_publik()
    {
        $this->post($this->url, $this->data(['judul' => 'RegulasiBaruXyz', 'kategori' => 'Regulasi Daerah', 'nomor_regulasi' => 'Perda 5/2026', 'is_active' => '1']));
        $this->get('/unduhan')->assertSee('RegulasiBaruXyz')->assertSee('Perda 5/2026');
    }

    public function test_ubah_dan_hapus()
    {
        $d = Download::factory()->create(['judul' => 'LamaXyz']);
        // Form ubah selalu terisi nilai lama untuk tiga field ini
        $isiForm = ['tipe_file' => 'PDF', 'ukuran_file' => '1 MB', 'file_path' => '#'];
        $this->put("{$this->url}/{$d->id}", $this->data(array_merge(['judul' => 'BaruXyz'], $isiForm)))->assertRedirect($this->url);
        $this->assertDatabaseHas('downloads', ['id' => $d->id, 'judul' => 'BaruXyz']);

        $this->delete("{$this->url}/{$d->id}")->assertRedirect($this->url);
        $this->assertDatabaseMissing('downloads', ['id' => $d->id]);
        $this->delete($this->url . '/99999')->assertNotFound();
    }

    public function test_ubah_dengan_tipe_ukuran_path_kosong_mempertahankan_nilai_lama()
    {
        $doc = Download::factory()->create([
            'tipe_file' => 'DOCX', 'ukuran_file' => '2 MB', 'file_path' => 'uploads/downloads/lama.docx', 'unduh_count' => 7,
        ]);

        $this->put($this->url . '/' . $doc->id, $this->data(['judul' => 'JudulBaruXyz', 'unduh_count' => '']))
            ->assertRedirect($this->url);

        $doc = $doc->fresh();
        $this->assertSame('JudulBaruXyz', $doc->judul);
        $this->assertSame('DOCX', $doc->tipe_file);
        $this->assertSame('2 MB', $doc->ukuran_file);
        $this->assertSame('uploads/downloads/lama.docx', $doc->file_path);
        $this->assertSame(7, (int) $doc->unduh_count);
    }

    public function test_ubah_tanpa_mengirim_unduh_count_jumlah_tetap()
    {
        $doc = Download::factory()->create(['unduh_count' => 12]);
        $data = $this->data(['judul' => 'TanpaCountXyz']);
        unset($data['unduh_count']);

        $this->put($this->url . '/' . $doc->id, $data)->assertRedirect($this->url);

        $this->assertSame(12, (int) $doc->fresh()->unduh_count);
    }

    public function test_ubah_dengan_file_baru_mengganti_path_tipe_dan_ukuran()
    {
        $doc = Download::factory()->create(['tipe_file' => 'DOCX', 'file_path' => 'uploads/downloads/lama.docx']);

        $this->put($this->url . '/' . $doc->id, $this->data([
            'file_upload' => UploadedFile::fake()->create('baru.pdf', 10),
        ]))->assertRedirect($this->url);

        $doc = $doc->fresh();
        $this->assertSame('PDF', $doc->tipe_file);
        $this->assertStringContainsString('baru.pdf', $doc->file_path);
        $this->assertNotSame('uploads/downloads/lama.docx', $doc->file_path);
        @unlink(public_path($doc->file_path));
    }
}
