<?php

namespace Tests\Feature\Admin;

use App\Models\Download;
use App\Models\Opd;
use App\Models\PermitType;
use App\Support\GambarUnggah;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Formulir yang diunggah di Master Izin otomatis menjadi dokumen di Unduhan Formulir.
 */
class FormulirOtomatisTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('perizinan');
    }

    protected function tearDown(): void
    {
        foreach (PermitType::pluck('formulir_url')->merge(Download::pluck('file_path')) as $path) {
            if ($path && strpos($path, 'uploads/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    private function pdf($nama = 'formulir.pdf', $kb = 20)
    {
        return UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }

    private function dataIzin(array $ubah = [])
    {
        return array_merge([
            'nama' => 'Izin Otomatis',
            'singkatan' => 'IOT',
            'opd_id' => Opd::factory()->create()->id,
            'durasi' => '3 hari',
            'biaya_jenis' => 'gratis',
            'dasar_hukum' => 'Perwali 1',
            'formulir_file' => $this->pdf(),
            'syarat_list' => 'KTP',
            'is_active' => '1',
        ], $ubah);
    }

    /** Izin dengan file formulir yang sungguh ada (tanpa dokumen Unduhan) */
    private function izinDenganFile(array $atribut = [])
    {
        $path = GambarUnggah::simpanBerkas($this->pdf(), 'formulir', ['pdf', 'doc', 'docx']);

        return PermitType::factory()->create(array_merge(['formulir_url' => $path], $atribut));
    }

    // ---------- Sinkron di model ----------

    public function test_sinkron_membuat_satu_dokumen_dengan_isi_yang_benar()
    {
        $izin = $this->izinDenganFile(['nama' => 'Izin Praktik']);

        $this->assertSame('dibuat', $izin->sinkronkanUnduhan());

        $dokumen = Download::first();
        $this->assertSame($izin->id, $dokumen->permit_type_id);
        $this->assertSame('Formulir Izin Praktik', $dokumen->judul);
        $this->assertSame('Formulir', $dokumen->kategori);
        $this->assertSame($izin->formulir_url, $dokumen->file_path);
        $this->assertSame('PDF', $dokumen->tipe_file);
        $this->assertSame(Download::formatUkuran(filesize(public_path($izin->formulir_url))), $dokumen->ukuran_file);
        $this->assertSame(now()->toDateString(), $dokumen->tanggal_publikasi->toDateString());
        $this->assertTrue($dokumen->is_active);
    }

    public function test_sinkron_dua_kali_tidak_menggandakan()
    {
        $izin = $this->izinDenganFile();

        $this->assertSame('dibuat', $izin->sinkronkanUnduhan());
        $this->assertSame('sama', $izin->sinkronkanUnduhan());

        $this->assertSame(1, Download::count());
    }

    public function test_izin_tanpa_file_upload_tidak_dibuatkan_dokumen()
    {
        foreach ([null, '#', '-', 'https://contoh.test/formulir.pdf'] as $nilai) {
            $izin = PermitType::factory()->create(['formulir_url' => $nilai]);
            $this->assertSame('dilewati', $izin->sinkronkanUnduhan());
        }

        $this->assertSame(0, Download::count());
    }

    public function test_status_aktif_awal_mengikuti_izin()
    {
        $izin = $this->izinDenganFile(['is_active' => false]);
        $izin->sinkronkanUnduhan();

        $this->assertFalse(Download::first()->is_active);
    }

    public function test_pembaruan_tidak_menimpa_judul_tanggal_dan_status_yang_diubah_admin()
    {
        $izin = $this->izinDenganFile();
        $izin->sinkronkanUnduhan();
        $dokumen = Download::first();
        $dokumen->update(['judul' => 'Judul Ubahan', 'tanggal_publikasi' => '2025-01-02', 'is_active' => false]);

        $baru = GambarUnggah::simpanBerkas($this->pdf('baru.pdf', 40), 'formulir', ['pdf']);
        $izin->update(['formulir_url' => $baru, 'nama' => 'Nama Izin Berubah']);

        $this->assertSame('diperbarui', $izin->fresh()->sinkronkanUnduhan());

        $dokumen = $dokumen->fresh();
        $this->assertSame($baru, $dokumen->file_path);
        $this->assertSame('Judul Ubahan', $dokumen->judul);
        $this->assertSame('2025-01-02', $dokumen->tanggal_publikasi->toDateString());
        $this->assertFalse($dokumen->is_active);
    }

    public function test_simulasi_tidak_mengubah_data()
    {
        $izin = $this->izinDenganFile();

        $this->assertSame('dibuat', $izin->sinkronkanUnduhan(true));

        $this->assertSame(0, Download::count());
    }

    // ---------- Master Izin ----------

    public function test_menambah_izin_dengan_formulir_membuat_dokumen_di_unduhan_dan_halaman_publik()
    {
        $this->post('/admin/permits', $this->dataIzin())->assertSessionHasNoErrors();

        $izin = PermitType::first();
        $dokumen = Download::first();
        $this->assertSame(1, Download::count());
        $this->assertSame('Formulir Izin Otomatis', $dokumen->judul);
        $this->assertSame($izin->formulir_url, $dokumen->file_path);

        $this->get('/unduhan')->assertOk()->assertSee('Formulir Izin Otomatis');
    }

    public function test_mengganti_file_izin_memperbarui_dokumen_dan_menghapus_file_lama()
    {
        $this->post('/admin/permits', $this->dataIzin());
        $izin = PermitType::first();
        $lama = $izin->formulir_url;
        Download::first()->update(['judul' => 'Judul Ubahan Admin']);

        $this->put('/admin/permits/' . $izin->id, $this->dataIzin(['slug' => $izin->slug, 'opd_id' => $izin->opd_id, 'formulir_file' => $this->pdf('baru.pdf', 30)]))
            ->assertSessionHasNoErrors();

        $baru = $izin->fresh()->formulir_url;
        $dokumen = Download::first();
        $this->assertNotSame($lama, $baru);
        $this->assertSame(1, Download::count());
        $this->assertSame($baru, $dokumen->file_path);
        $this->assertSame('Judul Ubahan Admin', $dokumen->judul);
        $this->assertFileDoesNotExist(public_path($lama));
        $this->assertFileExists(public_path($baru));
    }

    public function test_mengubah_izin_tanpa_ganti_file_tidak_mengubah_atau_menambah_dokumen()
    {
        $this->post('/admin/permits', $this->dataIzin());
        $izin = PermitType::first();
        $dokumen = Download::first();

        $data = $this->dataIzin(['slug' => $izin->slug, 'opd_id' => $izin->opd_id, 'nama' => 'Nama Baru']);
        unset($data['formulir_file']);
        $this->put('/admin/permits/' . $izin->id, $data)->assertSessionHasNoErrors();

        $this->assertSame(1, Download::count());
        $this->assertSame($dokumen->file_path, $dokumen->fresh()->file_path);
        $this->assertSame('Formulir Izin Otomatis', $dokumen->fresh()->judul);
    }

    public function test_menghapus_izin_menghapus_dokumen_dan_file()
    {
        $this->post('/admin/permits', $this->dataIzin());
        $izin = PermitType::first();
        $path = $izin->formulir_url;

        $this->delete('/admin/permits/' . $izin->id)->assertRedirect('/admin/permits');

        $this->assertSame(0, Download::count());
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_form_izin_menyebut_formulir_otomatis_tampil_di_unduhan()
    {
        $this->get('/admin/permits/create')->assertOk()->assertSee('otomatis tampil di menu Unduhan Formulir');
    }

    // ---------- Menu Unduhan ----------

    private function dokumenOtomatis()
    {
        $izin = $this->izinDenganFile(['nama' => 'Izin Label Xyz']);
        $izin->sinkronkanUnduhan();

        return [$izin, Download::first()];
    }

    public function test_daftar_unduhan_menandai_dokumen_otomatis_dan_menyembunyikan_tombol_hapusnya()
    {
        list($izin, $dokumen) = $this->dokumenOtomatis();
        Download::factory()->create(['judul' => 'DokumenBiasaXyz']);

        $html = $this->get('/admin/downloads')->assertOk()
            ->assertSee('Otomatis dari izin:')
            ->assertSee('Izin Label Xyz')
            ->assertSee('DokumenBiasaXyz')
            ->getContent();

        // Hanya dokumen biasa yang punya formulir hapus
        $this->assertSame(1, substr_count($html, 'method="POST" onsubmit="return confirm'));
    }

    public function test_ubah_dokumen_otomatis_hanya_judul_tanggal_dan_status()
    {
        list($izin, $dokumen) = $this->dokumenOtomatis();
        $pathLama = $dokumen->file_path;

        $this->put('/admin/downloads/' . $dokumen->id, [
            'judul' => 'Judul Baru Otomatis',
            'tanggal_publikasi' => '2026-03-04',
            'kategori' => 'SOP',
            'file_path' => 'https://jahat.test/x.pdf',
            'tipe_file' => 'EXE',
            'ukuran_file' => '9 GB',
            'file_upload' => $this->pdf('ganti.pdf'),
        ])->assertRedirect('/admin/downloads')->assertSessionHasNoErrors();

        $dokumen = $dokumen->fresh();
        $this->assertSame('Judul Baru Otomatis', $dokumen->judul);
        $this->assertSame('2026-03-04', $dokumen->tanggal_publikasi->toDateString());
        $this->assertFalse($dokumen->is_active); // checkbox tidak dikirim = nonaktif
        $this->assertSame('Formulir', $dokumen->kategori);
        $this->assertSame($pathLama, $dokumen->file_path);
        $this->assertSame('PDF', $dokumen->tipe_file);
        $this->assertNotSame('9 GB', $dokumen->ukuran_file);
    }

    public function test_hapus_dokumen_otomatis_ditolak()
    {
        list($izin, $dokumen) = $this->dokumenOtomatis();

        $this->delete('/admin/downloads/' . $dokumen->id)
            ->assertRedirect('/admin/downloads')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('downloads', ['id' => $dokumen->id]);
        $this->assertFileExists(public_path($dokumen->file_path));
    }

    public function test_dokumen_biasa_tetap_bisa_diubah_dan_dihapus()
    {
        $biasa = Download::factory()->create(['judul' => 'BiasaLama']);

        $this->put('/admin/downloads/' . $biasa->id, ['judul' => 'BiasaBaru', 'kategori' => 'Formulir', 'tanggal_publikasi' => '2026-01-01'])
            ->assertRedirect('/admin/downloads')->assertSessionHasNoErrors();
        $this->assertSame('BiasaBaru', $biasa->fresh()->judul);

        $this->delete('/admin/downloads/' . $biasa->id)->assertRedirect('/admin/downloads');
        $this->assertDatabaseMissing('downloads', ['id' => $biasa->id]);
    }

    public function test_form_ubah_dokumen_otomatis_tidak_menampilkan_input_file()
    {
        list($izin, $dokumen) = $this->dokumenOtomatis();

        $this->get('/admin/downloads/' . $dokumen->id . '/edit')->assertOk()
            ->assertSee('dibuat <strong>otomatis dari Master Izin', false)
            ->assertDontSee('name="file_upload"', false)
            ->assertDontSee('name="file_path"', false)
            ->assertDontSee('<select name="kategori"', false)
            ->assertSee('name="judul"', false);

        $biasa = Download::factory()->create();
        $this->get('/admin/downloads/' . $biasa->id . '/edit')->assertOk()->assertSee('name="file_upload"', false);
    }

    public function test_sekretariat_tidak_melihat_dokumen_formulir_otomatis()
    {
        $this->dokumenOtomatis();
        $this->loginSebagai('sekretariat');

        $this->get('/admin/downloads')->assertOk()->assertDontSee('Otomatis dari izin:');
    }

    // ---------- Perintah izin lama ----------

    public function test_perintah_membuat_dokumen_untuk_izin_berfile_dan_melewati_yang_tidak()
    {
        $this->izinDenganFile(['nama' => 'Izin A']);
        $this->izinDenganFile(['nama' => 'Izin B']);
        PermitType::factory()->create(['nama' => 'Izin Tanpa File', 'formulir_url' => '-']);

        $this->artisan('unduhan:sinkron-formulir')->assertExitCode(0);

        $this->assertSame(2, Download::count());
        $this->assertSame(0, Download::where('judul', 'Formulir Izin Tanpa File')->count());
    }

    public function test_perintah_dijalankan_dua_kali_tidak_menggandakan()
    {
        $this->izinDenganFile();

        $this->artisan('unduhan:sinkron-formulir')->assertExitCode(0);
        $this->artisan('unduhan:sinkron-formulir')->assertExitCode(0);

        $this->assertSame(1, Download::count());
    }

    public function test_perintah_dry_run_tidak_mengubah_data()
    {
        $this->izinDenganFile();

        $this->artisan('unduhan:sinkron-formulir', ['--dry-run' => true])->assertExitCode(0);

        $this->assertSame(0, Download::count());
    }
}
