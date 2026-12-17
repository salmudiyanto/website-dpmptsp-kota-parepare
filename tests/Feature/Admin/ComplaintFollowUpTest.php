<?php

namespace Tests\Feature\Admin;

use App\Models\ComplaintFollowUp;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ComplaintFollowUpTest extends TestCase
{
    private const JUDUL = "tanggal_masuk;nama;jenis_izin;jenis_pengaduan;isi_pengaduan;tindak_lanjut;instansi;kanal;tanggal_selesai;status\n";

    protected function setUp(): void
    {
        parent::setUp();
        $this->loginSebagai('pengaduan');
    }

    private function data(array $ubah = [])
    {
        return array_merge([
            'tanggal_masuk' => now()->subDays(5)->toDateString(),
            'nama' => 'Budi Santoso',
            'jenis_izin' => 'IMB',
            'jenis_pengaduan' => 'Pelayanan',
            'isi_pengaduan' => 'Proses terlalu lama.',
            'kanal' => 'WhatsApp',
            'status' => 'proses',
        ], $ubah);
    }

    private function csv($isi, $nama = 'data.csv')
    {
        return UploadedFile::fake()->createWithContent($nama, $isi);
    }

    // ---------------- Akses ----------------

    public function test_role_lain_ditolak()
    {
        $this->loginSebagai('editor');
        $this->get('/admin/follow-ups')->assertRedirect();
        $this->get('/admin/follow-ups/impor')->assertRedirect();
        $this->get('/admin/follow-ups/template')->assertRedirect();
    }

    public function test_superadmin_boleh_akses()
    {
        $this->loginSebagai('superadmin');
        $this->get('/admin/follow-ups')->assertOk();
    }

    // ---------------- CRUD ----------------

    public function test_index_form_dan_pencarian()
    {
        $this->get('/admin/follow-ups')->assertOk();
        $this->get('/admin/follow-ups/create')->assertOk();

        ComplaintFollowUp::factory()->create(['nama' => 'PelaporAbcXyz']);
        ComplaintFollowUp::factory()->create(['nama' => 'LainnyaQrsXyz']);
        $this->get('/admin/follow-ups?cari=AbcXyz')->assertSee('PelaporAbcXyz')->assertDontSee('LainnyaQrsXyz');
    }

    public function test_tambah_data_valid_dan_teks_dirapikan()
    {
        $this->post('/admin/follow-ups', $this->data(['nama' => '  Budi    Santoso  ']))
            ->assertRedirect(route('admin.follow-ups.index'));

        $this->assertDatabaseHas('complaint_follow_ups', ['nama' => 'Budi Santoso', 'status' => 'proses']);
    }

    public function test_kolom_wajib()
    {
        $this->post('/admin/follow-ups', [])->assertSessionHasErrors(['tanggal_masuk', 'nama', 'jenis_izin', 'jenis_pengaduan', 'isi_pengaduan', 'kanal', 'status']);
    }

    public function test_tanggal_masuk_tidak_boleh_masa_depan()
    {
        $this->post('/admin/follow-ups', $this->data(['tanggal_masuk' => now()->addDay()->toDateString()]))->assertSessionHasErrors('tanggal_masuk');
    }

    public function test_status_selesai_mewajibkan_balasan_dan_tanggal_selesai()
    {
        $this->post('/admin/follow-ups', $this->data(['status' => 'selesai']))->assertSessionHasErrors(['tindak_lanjut', 'tanggal_selesai']);

        $this->post('/admin/follow-ups', $this->data([
            'status' => 'selesai',
            'tindak_lanjut' => 'Sudah beres.',
            'tanggal_selesai' => now()->toDateString(),
        ]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('complaint_follow_ups', ['status' => 'selesai']);
    }

    public function test_tidak_dapat_ditindaklanjuti_wajib_alasan_tanpa_tanggal_selesai()
    {
        $this->post('/admin/follow-ups', $this->data(['status' => 'tidak_dapat_ditindaklanjuti']))->assertSessionHasErrors('tindak_lanjut');

        $this->post('/admin/follow-ups', $this->data(['status' => 'tidak_dapat_ditindaklanjuti', 'tindak_lanjut' => 'Di luar kewenangan.']))
            ->assertSessionHasNoErrors();
    }

    public function test_tanggal_selesai_tidak_boleh_lebih_awal_dari_tanggal_masuk()
    {
        $this->post('/admin/follow-ups', $this->data([
            'status' => 'selesai',
            'tindak_lanjut' => 'x',
            'tanggal_masuk' => now()->subDays(2)->toDateString(),
            'tanggal_selesai' => now()->subDays(4)->toDateString(),
        ]))->assertSessionHasErrors('tanggal_selesai');
    }

    public function test_status_tidak_valid_ditolak()
    {
        $this->post('/admin/follow-ups', $this->data(['status' => 'ngawur']))->assertSessionHasErrors('status');
    }

    public function test_ubah_dan_hapus()
    {
        $item = ComplaintFollowUp::factory()->create(['nama' => 'LamaXyz']);

        $this->get("/admin/follow-ups/{$item->id}/edit")->assertOk()->assertSee('LamaXyz');
        $this->put("/admin/follow-ups/{$item->id}", $this->data(['nama' => 'BaruXyz']))->assertRedirect(route('admin.follow-ups.index'));
        $this->assertDatabaseHas('complaint_follow_ups', ['id' => $item->id, 'nama' => 'BaruXyz']);

        $this->delete("/admin/follow-ups/{$item->id}")->assertRedirect(route('admin.follow-ups.index'));
        $this->assertDatabaseMissing('complaint_follow_ups', ['id' => $item->id]);
    }

    // ---------------- Impor CSV ----------------

    public function test_halaman_impor_dan_template()
    {
        $this->get('/admin/follow-ups/impor')->assertOk();
        $respons = $this->get('/admin/follow-ups/template')->assertOk();
        $this->assertStringContainsString('tanggal_masuk;nama;jenis_izin', $respons->streamedContent());
    }

    public function test_impor_csv_titik_koma_dengan_bom_dan_dua_format_tanggal()
    {
        $isi = "\xEF\xBB\xBF" . self::JUDUL
            . "15/01/2026;Budi;IMB;Pelayanan;\"Isi\nmultibaris\";Beres;DPU;WA;20/01/2026;Selesai\n"
            . ";;;;;;;;;\n"
            . "2026-01-16;Siti;SIUP;Biaya;Lama;;;Telepon;;\n";

        $this->post('/admin/follow-ups/impor', ['berkas_csv' => $this->csv($isi)])
            ->assertRedirect(route('admin.follow-ups.index'));

        $this->assertSame(2, ComplaintFollowUp::count());
        $this->assertDatabaseHas('complaint_follow_ups', ['nama' => 'Budi', 'status' => 'selesai', 'tanggal_masuk' => '2026-01-15']);
        $this->assertDatabaseHas('complaint_follow_ups', ['nama' => 'Siti', 'status' => 'proses']);
    }

    public function test_impor_csv_pemisah_koma()
    {
        $isi = str_replace(';', ',', self::JUDUL) . "2026-01-16,Siti,SIUP,Biaya,Lama,Di luar kewenangan,,Telepon,,Tidak Dapat Ditindaklanjuti\n";

        $this->post('/admin/follow-ups/impor', ['berkas_csv' => $this->csv($isi)])->assertRedirect(route('admin.follow-ups.index'));
        $this->assertDatabaseHas('complaint_follow_ups', ['nama' => 'Siti', 'status' => 'tidak_dapat_ditindaklanjuti']);
    }

    public function test_satu_baris_salah_membatalkan_semua_dan_menyebut_nomor_baris()
    {
        $isi = self::JUDUL
            . "2026-01-16;Siti;SIUP;Biaya;Lama;;;Telepon;;proses\n"
            . "2026-01-17;;SIUP;Biaya;Lama;;;Telepon;;ngawur\n";

        $this->post('/admin/follow-ups/impor', ['berkas_csv' => $this->csv($isi)])
            ->assertRedirect(route('admin.follow-ups.import'))
            ->assertSessionHas('kesalahan_impor', function ($daftar) {
                return strpos(implode(' ', $daftar), 'Baris 3') !== false;
            });

        $this->assertSame(0, ComplaintFollowUp::count());
    }

    public function test_header_salah_file_kosong_dan_bukan_utf8_ditolak()
    {
        foreach ([
            "a;b\n1;2\n",
            self::JUDUL,
            self::JUDUL . "2026-01-16;Jos\xE9;SIUP;Biaya;Lama;;;Telepon;;\n",
        ] as $isi) {
            $this->post('/admin/follow-ups/impor', ['berkas_csv' => $this->csv($isi)])
                ->assertRedirect(route('admin.follow-ups.import'))
                ->assertSessionHas('kesalahan_impor');
        }
        $this->assertSame(0, ComplaintFollowUp::count());
    }

    public function test_lebih_dari_1000_baris_ditolak()
    {
        $isi = self::JUDUL . str_repeat("2026-01-16;Siti;SIUP;Biaya;Lama;;;Telepon;;\n", 1001);

        $this->post('/admin/follow-ups/impor', ['berkas_csv' => $this->csv($isi)])->assertSessionHas('kesalahan_impor');
        $this->assertSame(0, ComplaintFollowUp::count());
    }

    public function test_berkas_wajib_dan_harus_csv()
    {
        $this->post('/admin/follow-ups/impor', [])->assertSessionHasErrors('berkas_csv');
        $this->post('/admin/follow-ups/impor', ['berkas_csv' => UploadedFile::fake()->create('data.pdf', 10, 'application/pdf')])->assertSessionHasErrors('berkas_csv');
    }
}
