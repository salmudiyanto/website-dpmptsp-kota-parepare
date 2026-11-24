<?php

namespace Tests\Feature\Admin;

use App\Models\PermitType;

class PermitTest extends CrudAdminTestCase
{
    protected function url()
    {
        return '/admin/permits';
    }

    protected function modelClass()
    {
        return PermitType::class;
    }

    protected function tabel()
    {
        return 'permit_types';
    }

    protected function kolomJudul()
    {
        return 'nama';
    }

    protected function role()
    {
        return 'perizinan';
    }

    protected function punyaIsActive()
    {
        return true;
    }

    protected function tearDown(): void
    {
        // Bersihkan file formulir yang dibuat selama test
        foreach (\App\Models\PermitType::pluck('formulir_url') as $path) {
            if ($path && strpos($path, 'uploads/formulir/') === 0 && is_file(public_path($path))) {
                @unlink(public_path($path));
            }
        }
        parent::tearDown();
    }

    protected function fieldWajib()
    {
        return ['nama', 'singkatan', 'opd_id', 'durasi', 'biaya_jenis', 'dasar_hukum', 'formulir_file'];
    }

    /** Saat ubah, file formulir boleh dikosongkan jika izin sudah punya file unggahan */
    protected function fieldWajibUbah()
    {
        return ['nama', 'singkatan', 'opd_id', 'durasi', 'biaya_jenis', 'dasar_hukum'];
    }

    /** Izin yang sudah punya file formulir unggahan yang sungguh ada */
    protected function bikin(array $atribut = [])
    {
        $path = \App\Support\GambarUnggah::simpanBerkas($this->pdf(), 'formulir', ['pdf', 'doc', 'docx']);

        return parent::bikin(array_merge(['formulir_url' => $path, 'singkatan' => 'IZ'], $atribut));
    }

    private function pdf($nama = 'formulir.pdf', $kb = 20)
    {
        return \Illuminate\Http\UploadedFile::fake()->create($nama, $kb, 'application/pdf');
    }

    protected function dataValid()
    {
        return [
            'nama' => 'Izin Uji',
            'opd_id' => \App\Models\Opd::factory()->create()->id,
            'singkatan' => 'IU',
            'durasi' => '3 hari',
            'biaya_jenis' => 'gratis',
            'dasar_hukum' => 'Perwali 1',
            'formulir_file' => $this->pdf(),
            'syarat_list' => "KTP\nNPWP\nSurat Permohonan",
            'slug' => '',
            'urutan' => 1,
        ];
    }

    protected function dataUpdate($item)
    {
        $data = array_merge($this->dataValid(), ['slug' => $item->slug, 'opd_id' => $item->opd_id]);
        unset($data['formulir_file']);
        return $data;
    }

    // ---------- Biaya ----------

    public function test_biaya_gratis_tersimpan_dengan_nominal_nol_dan_teks_gratis()
    {
        $this->post($this->url(), $this->dataValid())->assertSessionHasNoErrors();

        $izin = PermitType::first();
        $this->assertSame(0, $izin->biaya_nominal);
        $this->assertSame('Rp 0,- (Gratis)', $izin->biaya);
    }

    public function test_biaya_manual_tersimpan_dengan_format_rupiah()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['biaya_jenis' => 'manual', 'biaya_nominal' => 50000]))->assertSessionHasNoErrors();

        $izin = PermitType::first();
        $this->assertSame(50000, $izin->biaya_nominal);
        $this->assertSame('Rp 50.000,-', $izin->biaya);
        $this->assertSame('Rp 1.250.000,-', PermitType::formatBiaya(1250000));
    }

    public function test_biaya_manual_tanpa_angka_nol_negatif_atau_bukan_angka_ditolak()
    {
        foreach ([null, '', 0, -5, 'abc', '12.5'] as $nilai) {
            $this->post($this->url(), array_merge($this->dataValid(), ['biaya_jenis' => 'manual', 'biaya_nominal' => $nilai]))
                ->assertSessionHasErrors('biaya_nominal');
        }
        $this->assertSame(0, PermitType::count());
    }

    public function test_jenis_biaya_di_luar_pilihan_ditolak()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['biaya_jenis' => 'lainnya']))->assertSessionHasErrors('biaya_jenis');
    }

    public function test_form_ubah_izin_lama_menebak_pilihan_biaya_dari_teks_lama()
    {
        $this->assertSame(['jenis' => 'gratis', 'nominal' => null], (new PermitType(['biaya' => '0']))->pilihanBiaya());
        $this->assertSame(['jenis' => 'gratis', 'nominal' => null], (new PermitType(['biaya' => 'Gratis']))->pilihanBiaya());
        $this->assertSame(['jenis' => 'manual', 'nominal' => 100000], (new PermitType(['biaya' => 'Rp 100.000']))->pilihanBiaya());
        $this->assertSame(['jenis' => 'manual', 'nominal' => 75000], (new PermitType(['biaya' => '1', 'biaya_nominal' => 75000]))->pilihanBiaya());
        $this->assertSame(['jenis' => null, 'nominal' => null], (new PermitType(['biaya' => '']))->pilihanBiaya());

        $izin = $this->bikin(['biaya' => '0', 'biaya_nominal' => null]);
        $this->get($this->url() . '/' . $izin->id . '/edit')->assertOk()
            ->assertSee('value="gratis" checked', false);
    }

    // ---------- Formulir (upload) ----------

    public function test_simpan_dengan_formulir_menyimpan_file_dan_path_relatif()
    {
        $this->post($this->url(), $this->dataValid())->assertSessionHasNoErrors();

        $izin = PermitType::first();
        $this->assertStringStartsWith('uploads/formulir/', $izin->formulir_url);
        $this->assertFileExists(public_path($izin->formulir_url));
        $this->assertSame(asset($izin->formulir_url), $izin->formulir_unduh_url);
    }

    public function test_formulir_docx_dan_doc_diterima()
    {
        $docx = \Illuminate\Http\UploadedFile::fake()->create('formulir.docx', 20, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->post($this->url(), array_merge($this->dataValid(), ['formulir_file' => $docx]))->assertSessionHasNoErrors();

        $this->assertStringEndsWith('.docx', PermitType::first()->formulir_url);
    }

    public function test_formulir_bukan_pdf_doc_docx_atau_lebih_dari_5mb_ditolak()
    {
        $jpg = \Illuminate\Http\UploadedFile::fake()->create('foto.jpg', 20, 'image/jpeg');
        $this->post($this->url(), array_merge($this->dataValid(), ['formulir_file' => $jpg]))->assertSessionHasErrors('formulir_file');
        $this->post($this->url(), array_merge($this->dataValid(), ['formulir_file' => $this->pdf('besar.pdf', 5200)]))->assertSessionHasErrors('formulir_file');

        $this->assertSame(0, PermitType::count());
    }

    public function test_ubah_izin_lama_tanpa_file_upload_wajib_mengunggah()
    {
        foreach ([null, '#', '-', 'https://contoh.test/formulir.pdf'] as $lama) {
            $izin = parent::bikin(['formulir_url' => $lama, 'singkatan' => 'LM']);
            $data = $this->dataUpdate($izin);

            $this->put($this->url() . '/' . $izin->id, $data)->assertSessionHasErrors('formulir_file');

            $data['formulir_file'] = $this->pdf();
            $this->put($this->url() . '/' . $izin->id, $data)->assertSessionHasNoErrors();
            $this->assertStringStartsWith('uploads/formulir/', $izin->fresh()->formulir_url);
        }
    }

    public function test_ubah_izin_yang_sudah_punya_file_tanpa_unggah_mempertahankan_file_lama()
    {
        $izin = $this->bikin();
        $lama = $izin->formulir_url;

        $this->put($this->url() . '/' . $izin->id, $this->dataUpdate($izin))->assertSessionHasNoErrors();

        $this->assertSame($lama, $izin->fresh()->formulir_url);
        $this->assertFileExists(public_path($lama));
    }

    public function test_ganti_file_menghapus_file_lama_dan_hapus_izin_menghapus_file()
    {
        $izin = $this->bikin();
        $lama = $izin->formulir_url;

        $data = $this->dataUpdate($izin);
        $data['formulir_file'] = $this->pdf('baru.pdf');
        $this->put($this->url() . '/' . $izin->id, $data)->assertSessionHasNoErrors();

        $baru = $izin->fresh()->formulir_url;
        $this->assertNotSame($lama, $baru);
        $this->assertFileDoesNotExist(public_path($lama));
        $this->assertFileExists(public_path($baru));

        $this->delete($this->url() . '/' . $izin->id)->assertRedirect($this->url());
        $this->assertFileDoesNotExist(public_path($baru));
    }

    public function test_alamat_unduh_kosong_tanpa_file_dan_url_lama_tetap_berfungsi()
    {
        $this->assertNull((new PermitType(['formulir_url' => '#']))->formulir_unduh_url);
        $this->assertNull((new PermitType(['formulir_url' => '-']))->formulir_unduh_url);
        $this->assertNull((new PermitType(['formulir_url' => null]))->formulir_unduh_url);
        $this->assertSame('https://contoh.test/f.pdf', (new PermitType(['formulir_url' => 'https://contoh.test/f.pdf']))->formulir_unduh_url);
    }

    public function test_api_persyaratan_memuat_alamat_unduh_dan_singkatan()
    {
        $izin = $this->bikin(['singkatan' => 'SIPX']);

        $this->getJson('/api/persyaratan')->assertOk()
            ->assertJsonFragment(['singkatan' => 'SIPX', 'formulir_unduh_url' => asset($izin->formulir_url)]);
    }

    // ---------- Singkatan ----------

    public function test_singkatan_wajib_dan_maksimal_20_karakter()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['singkatan' => '']))->assertSessionHasErrors('singkatan');
        $this->post($this->url(), array_merge($this->dataValid(), ['singkatan' => str_repeat('A', 21)]))->assertSessionHasErrors('singkatan');

        $izin = $this->bikin();
        $this->put($this->url() . '/' . $izin->id, array_merge($this->dataUpdate($izin), ['singkatan' => '']))->assertSessionHasErrors('singkatan');
        $this->assertSame(0, PermitType::where('nama', 'Izin Uji')->count());
    }

    public function test_singkatan_dirapikan_tampil_di_daftar_dan_form_menaruhnya_di_bawah_nama()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['singkatan' => '  SIPD  ']))->assertSessionHasNoErrors();
        $this->assertSame('SIPD', PermitType::first()->singkatan);

        $this->get($this->url())->assertOk()->assertSee('SIPD');

        $html = $this->get($this->url() . '/create')->assertOk()->getContent();
        $this->assertGreaterThan(strpos($html, 'name="nama"'), strpos($html, 'name="singkatan"'));
        $this->assertLessThan(strpos($html, 'name="slug"'), strpos($html, 'name="singkatan"'));
    }

    // ---------- Beranda ----------

    public function test_pencarian_populer_beranda_memakai_singkatan_dengan_nama_sebagai_cadangan()
    {
        parent::bikin(['nama' => 'Surat Izin Praktik Xyz', 'singkatan' => 'SIPXYZ', 'urutan' => 1]);
        parent::bikin(['nama' => 'Izin Tanpa Singkatan Xyz', 'singkatan' => null, 'urutan' => 2]);

        $this->get('/home')->assertOk()
            ->assertSee('data-kata-kunci="SIPXYZ"', false)
            ->assertDontSee('data-kata-kunci="Surat Izin Praktik Xyz"', false)
            ->assertSee('data-kata-kunci="Izin Tanpa Singkatan Xyz"', false);
    }

    public function test_opd_harus_ada_di_tabel_opds()
    {
        $this->post($this->url(), array_merge($this->dataValid(), ['opd_id' => 99999]))->assertSessionHasErrors('opd_id');
    }

    public function test_syarat_tersimpan_per_baris()
    {
        $this->post($this->url(), $this->dataValid());
        $izin = \App\Models\PermitType::first();
        $this->assertSame(['KTP', 'NPWP', 'Surat Permohonan'], $izin->requirements()->orderBy('urutan')->pluck('nama_syarat')->all());
    }

    public function test_ubah_mengganti_daftar_syarat()
    {
        $izin = $this->bikin();
        \App\Models\PermitRequirement::factory()->create(['permit_type_id' => $izin->id, 'nama_syarat' => 'Lama']);

        $this->put($this->url() . '/' . $izin->id, array_merge($this->dataUpdate($izin), ['syarat_list' => "Baru1\nBaru2"]));

        $this->assertSame(['Baru1', 'Baru2'], $izin->requirements()->orderBy('urutan')->pluck('nama_syarat')->all());
    }

    public function test_hapus_izin_ikut_menghapus_syaratnya()
    {
        $izin = $this->bikin();
        \App\Models\PermitRequirement::factory()->create(['permit_type_id' => $izin->id]);

        $this->delete($this->url() . '/' . $izin->id);
        $this->assertDatabaseCount('permit_requirements', 0);
    }

    public function test_index_menampilkan_nama_opd()
    {
        $opd = \App\Models\Opd::factory()->create(['nama_dinas' => 'Dinas Tampil Xyz']);
        $this->bikin(['opd_id' => $opd->id]);
        $this->get($this->url())->assertSee('Dinas Tampil Xyz');
    }

    public function test_slug_dibuat_otomatis_dan_harus_unik()
    {
        $this->post($this->url(), $this->dataValid());
        $this->assertSame('izin-uji', \App\Models\PermitType::first()->slug);

        $this->post($this->url(), array_merge($this->dataValid(), ['slug' => 'izin-uji']))->assertSessionHasErrors('slug');
    }

    public function test_slug_dan_urutan_boleh_tidak_dikirim_tanpa_error()
    {
        $data = $this->dataValid();
        unset($data['slug'], $data['urutan']);
        $this->post($this->url(), $data)->assertRedirect($this->url());
        $this->assertDatabaseHas('permit_types', ['nama' => 'Izin Uji', 'slug' => 'izin-uji', 'urutan' => 0]);
    }
}
