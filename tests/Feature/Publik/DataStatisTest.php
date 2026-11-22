<?php

namespace Tests\Feature\Publik;

use App\Models\InvestmentProject;
use App\Models\NewsArticle;
use App\Models\PermitStep;
use App\Models\PermitType;
use App\Models\ServiceApp;
use App\Models\SiteSetting;
use Tests\TestCase;

/**
 * Perbaikan temuan pengujian data statis (issue #6).
 * Halaman publik hanya menampilkan data dari database; teks contoh/cadangan tidak boleh muncul.
 */
class DataStatisTest extends TestCase
{
    private function setting($key, $value)
    {
        SiteSetting::updateOrCreate(['key' => $key], [
            'group' => 'general',
            'type' => is_array($value) ? 'json' : 'text',
            'label' => $key,
            'value' => is_array($value) ? json_encode($value) : $value,
        ]);
    }

    /** Teks statis lama yang tidak boleh muncul lagi saat database kosong */
    private function teksStatisLama()
    {
        return [
            'Jl. Veteran No. 28',
            '(0421) 21102',
            'tel:042121102',
            'dpmptsp@pareparekota.go.id',
            '08.00',
            'instagram.com/dpmptsp_parepare',
            'facebook.com/dpmptspparepare',
            'oss.go.id',
            'pare_skpd',
            'simbg.pu.go.id',
            'lapor.go.id',
            'pareparekota.go.id/skm',
            'Data Simulasi',
            '88.65',
            'Sangat Baik (Kategori A)',
            'Saya Ingin Mengurus Izin',
            'Saya Ingin Berinvestasi',
            'Saluran Pengaduan Resmi',
            'Konsultasi Cepat via WhatsApp',
            'Mendorong Investasi,<br>',
            'hadir untuk memberikan pelayanan',
            'SIP Dokter',
            'Panduan 5 langkah',
            'Instan (&lt; 15 Menit)',
            '1 x 24 Jam',
            'maksimal 2 MB',
            'Stisyahbana',
            'Perwali Parepare No. 24',
            '120+',
            '24 Instansi',
            'Terverifikasi Sistem Pelayanan',
            'Kepastian Investasi',
            'Melayani &bull; Transparan',
            'episentrum niaga',
            'Berlangganan Kabar Perizinan',
            '-4.0104',
        ];
    }

    public function test_database_kosong_tidak_menampilkan_teks_statis_lama()
    {
        foreach (['/home', '/tentang-kami', '/alur-perizinan', '/cek-persyaratan', '/pengaduan', '/investasi', '/layanan'] as $url) {
            $respons = $this->get($url)->assertOk();
            foreach ($this->teksStatisLama() as $teks) {
                $respons->assertDontSee($teks, false);
            }
        }
    }

    public function test_tentang_kami_kosong_menampilkan_pesan_kosong_per_bagian()
    {
        $this->get('/tentang-kami')->assertOk()
            ->assertSee('Belum ada data latar belakang.')
            ->assertSee('Belum ada data dasar hukum.')
            ->assertSee('Belum ada data visi dan misi.')
            ->assertSee('Belum ada data tugas pokok dan fungsi.')
            ->assertSee('Belum ada data struktur organisasi.')
            ->assertSee('Belum ada data sumber daya dan fasilitas.')
            ->assertSee('Belum ada data integritas dan prestasi.');
    }

    public function test_tentang_kami_memakai_data_database_dan_alamat_settings()
    {
        $this->setting('instansi_alamat', 'AlamatKantorXyz 12');
        $this->setting('about_latar_belakang', ['judul' => 'LatarXyz', 'gambar' => 'images/bg.webp', 'tahun_berdiri' => '2099', 'teks' => "Paragraf satu\nParagraf dua"]);
        $this->setting('about_visi_misi', ['visi' => 'VisiXyz', 'misi' => ['MisiSatuXyz']]);

        $this->get('/tentang-kami')->assertOk()
            ->assertSee('LatarXyz')
            ->assertSee('AlamatKantorXyz 12')
            ->assertSee('2099')
            ->assertSee('Paragraf dua')
            ->assertSee('VisiXyz')
            ->assertSee('MisiSatuXyz')
            ->assertDontSee('Layanan Terpadu')
            ->assertDontSee('Belum ada data latar belakang.');
    }

    public function test_kontak_tautan_telepon_koordinat_dan_schema_mengikuti_settings()
    {
        $this->setting('instansi_telepon', '(0421) 99999');
        $this->setting('instansi_alamat', 'AlamatKontakXyz');
        $this->setting('instansi_koordinat', ['lat' => '-4.5555', 'lng' => '119.7777']);

        $this->get('/pengaduan')->assertOk()
            ->assertSee('href="tel:042199999"', false)
            ->assertSee('(0421) 99999')
            ->assertSee('query=-4.5555,119.7777', false)
            ->assertSee('"streetAddress":"AlamatKontakXyz"', false)
            ->assertSee('"latitude":-4.5555', false);
    }

    public function test_kontak_kosong_menampilkan_pesan_dan_tanpa_peta()
    {
        $this->get('/pengaduan')->assertOk()
            ->assertSee('Belum ada data kontak.')
            ->assertSee('Lokasi kantor pada peta belum tersedia.')
            ->assertDontSee('id="officeMap"', false);
    }

    public function test_footer_memakai_settings_dan_menu_layanan_aplikasi()
    {
        $this->setting('instansi_deskripsi', 'DeskripsiFooterXyz');
        $this->setting('instansi_sosmed', ['instagram' => 'https://instagram.com/ujiXyz', 'facebook' => '', 'youtube' => '']);
        $this->setting('skm_data', ['url' => 'https://skm.example.go.id']);
        $this->setting('newsletter_data', ['judul' => 'NewsletterJudulXyz', 'deskripsi' => 'NewsletterDeskXyz']);
        $this->setting('instansi_moto_singkat', 'MotoSingkatXyz');
        ServiceApp::factory()->create(['nama' => 'AplikasiIzinXyz', 'kategori' => 'Perizinan', 'url' => 'https://izin.example.go.id']);
        ServiceApp::factory()->create(['nama' => 'AplikasiAduanXyz', 'kategori' => 'Pengaduan', 'url' => 'https://aduan.example.go.id']);

        $this->get('/faq')->assertOk()
            ->assertSee('DeskripsiFooterXyz')
            ->assertSee('https://instagram.com/ujiXyz', false)
            ->assertDontSee('aria-label="Facebook DPMPTSP"', false)
            ->assertSee('https://skm.example.go.id', false)
            ->assertSee('AplikasiIzinXyz')
            ->assertSee('AplikasiAduanXyz')
            ->assertSee('NewsletterJudulXyz')
            ->assertSee('MotoSingkatXyz')
            // Tombol Portal Izin di header memakai aplikasi Perizinan pertama
            ->assertSee('title="AplikasiIzinXyz"', false);
    }

    public function test_hero_memakai_settings_dan_jenis_izin()
    {
        $this->setting('hero_badge', 'BadgeHeroXyz');
        $this->setting('hero_headline', "Baris Satu Xyz\nBaris Akhir Xyz");
        $this->setting('hero_subheadline', 'SubheadlineXyz');
        PermitType::factory()->create(['nama' => 'IzinPopulerXyz']);

        $this->get('/home')->assertOk()
            ->assertSee('BadgeHeroXyz')
            ->assertSee('Baris Satu Xyz')
            ->assertSee('Baris Akhir Xyz')
            ->assertSee('SubheadlineXyz')
            ->assertSee('data-kata-kunci="IzinPopulerXyz"', false);
    }

    public function test_hero_judul_bawaan_seeder_tetap_ditampilkan_apa_adanya()
    {
        $this->setting('hero_headline', 'Kemudahan Berusaha & Investasi Terpadu di Kota Parepare');

        $this->get('/home')->assertOk()
            ->assertSee('Kemudahan Berusaha &amp; Investasi Terpadu di Kota Parepare', false)
            ->assertDontSee('Mendorong Investasi,<br>', false);
    }

    public function test_skm_kategori_dihitung_dari_nilai_ikm()
    {
        $this->setting('skm_data', ['judul' => 'SkmJudulXyz', 'nilai_ikm' => '55.10']);
        $this->get('/home')->assertOk()
            ->assertSee('SkmJudulXyz')
            ->assertSee('Tidak Baik (Kategori D)')
            ->assertDontSee('Sangat Baik (Kategori A)');

        $this->setting('skm_data', ['judul' => 'SkmJudulXyz', 'nilai_ikm' => '80']);
        $this->get('/home')->assertOk()->assertSee('Baik (Kategori B)');
    }

    public function test_kategori_ikm_sesuai_rentang_permenpan()
    {
        $this->assertSame('Sangat Baik (Kategori A)', SiteSetting::kategoriIkm('88.31'));
        $this->assertSame('Baik (Kategori B)', SiteSetting::kategoriIkm('88.30'));
        $this->assertSame('Baik (Kategori B)', SiteSetting::kategoriIkm('76,61'));
        $this->assertSame('Kurang Baik (Kategori C)', SiteSetting::kategoriIkm(65));
        $this->assertSame('Tidak Baik (Kategori D)', SiteSetting::kategoriIkm(30));
        $this->assertNull(SiteSetting::kategoriIkm(''));
        $this->assertNull(SiteSetting::kategoriIkm('abc'));
        $this->assertNull(SiteSetting::kategoriIkm(101));
    }

    public function test_jalur_cepat_dan_pengaduan_konsultasi_dari_settings()
    {
        $this->setting('instansi_whatsapp', '0811000111');
        $this->setting('jalur_cepat_perizinan', [
            'badge' => 'BadgeJalurXyz', 'judul' => 'JalurIzinXyz', 'deskripsi' => 'DeskJalurXyz',
            'tautan_cepat' => [['label' => 'TautanSatuXyz', 'url' => '#unduhan'], ['label' => '', 'url' => '#kosong']],
            'cta_label' => 'CtaJalurXyz', 'cta_url' => '#alur-perizinan',
        ]);
        $this->setting('pengaduan_data', ['judul' => 'KartuAduanXyz', 'url' => 'https://aduan.example.go.id', 'cta' => 'CtaAduanXyz']);
        $this->setting('konsultasi_data', ['judul' => 'KartuKonsultasiXyz', 'pesan' => 'Halo Uji']);

        $this->get('/home')->assertOk()
            ->assertSee('JalurIzinXyz')
            ->assertSee('TautanSatuXyz')
            ->assertDontSee('#kosong', false)
            ->assertSee('CtaJalurXyz')
            ->assertSee('KartuAduanXyz')
            ->assertSee('https://aduan.example.go.id', false)
            ->assertSee('KartuKonsultasiXyz')
            ->assertSee('https://wa.me/62811000111?text=Halo%20Uji', false);
    }

    public function test_section_jalur_cepat_pengaduan_dan_skm_disembunyikan_saat_kosong()
    {
        $this->get('/home')->assertOk()
            ->assertDontSee('id="jalur-cepat"', false)
            ->assertDontSee('id="pengaduan-konsultasi"', false)
            ->assertDontSee('id="skm"', false);
    }

    public function test_detail_berita_menampilkan_isi_dan_penulis_dari_database()
    {
        $artikel = NewsArticle::factory()->create([
            'slug' => 'berita-uji-xyz',
            'penulis' => 'PenulisXyz',
            'konten' => '<p>IsiBeritaXyz</p><script>alert(1)</script><p onclick="jahat()">Kedua</p>',
        ]);

        $this->get('/berita/' . $artikel->slug)->assertOk()
            ->assertSee('IsiBeritaXyz')
            ->assertSee('PenulisXyz')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('onclick="jahat()"', false)
            ->assertDontSee('Kepala dinas menyampaikan')
            ->assertDontSee('Humas DPMPTSP');
    }

    public function test_isi_berita_teks_biasa_diubah_menjadi_paragraf()
    {
        $artikel = new NewsArticle(['konten' => "Baris & satu\n\nParagraf dua"]);
        $this->assertSame('<p>Baris &amp; satu</p><p>Paragraf dua</p>', $artikel->kontenAman());
    }

    public function test_detail_investasi_memakai_kolom_proyek()
    {
        $proyek = InvestmentProject::factory()->create([
            'slug' => 'proyek-uji-xyz',
            'deskripsi_lengkap' => 'DeskripsiLengkapXyz',
            'skema_kerjasama' => 'SkemaXyz',
            'file_prospektus' => 'https://prospektus.example.go.id/file.pdf',
        ]);

        $this->get('/investasi/' . $proyek->slug)->assertOk()
            ->assertSee('DeskripsiLengkapXyz')
            ->assertSee('SkemaXyz')
            ->assertSee('https://prospektus.example.go.id/file.pdf', false)
            ->assertDontSee('Trans-Sulawesi')
            ->assertDontSee('KPBU / Investasi Langsung');
    }

    public function test_detail_investasi_tanpa_prospektus_dan_skema_menyembunyikan_keduanya()
    {
        $proyek = InvestmentProject::factory()->create(['slug' => 'proyek-polos-xyz', 'skema_kerjasama' => null, 'file_prospektus' => null]);

        $this->get('/investasi/' . $proyek->slug)->assertOk()
            ->assertDontSee('Unduh Prospektus')
            ->assertDontSee('Skema Kerjasama');
    }

    public function test_halaman_perizinan_dan_pengaduan_memakai_settings()
    {
        $this->setting('standar_risiko_data', [['tingkat' => 'TingkatXyz', 'judul' => 'StandarXyz', 'waktu' => 'WaktuXyz', 'deskripsi' => 'KetXyz'], ['judul' => '']]);
        $this->setting('tips_berkas_data', [['judul' => 'TipsXyz', 'isi' => 'IsiTipsXyz']]);
        $this->setting('pengaduan_halaman_data', ['alur' => [['judul' => 'LangkahXyz', 'deskripsi' => 'KetLangkahXyz']], 'standar_respons' => 'ResponsXyz', 'lapor_deskripsi' => 'LaporXyz']);
        $this->setting('pengaduan_data', ['url' => 'https://aduan.example.go.id']);

        $this->get('/alur-perizinan')->assertOk()->assertSee('StandarXyz')->assertSee('Waktu: WaktuXyz');
        $this->get('/cek-persyaratan')->assertOk()->assertSee('1. TipsXyz')->assertSee('IsiTipsXyz');
        $this->get('/pengaduan')->assertOk()
            ->assertSee('LangkahXyz')
            ->assertSee('ResponsXyz')
            ->assertSee('LaporXyz')
            ->assertSee('https://aduan.example.go.id', false);
    }

    public function test_angka_kunci_periode_dari_settings_dan_subjudul_alur_mengikuti_jumlah_langkah()
    {
        $this->setting('angka_kunci_periode', 'PeriodeXyz');
        PermitStep::factory()->count(3)->create();

        $this->get('/home')->assertOk()
            ->assertSee('PeriodeXyz')
            ->assertSee('Panduan 3 langkah');
    }

    public function test_filter_layanan_aplikasi_mengikuti_kategori_data()
    {
        ServiceApp::factory()->create(['kategori' => 'Konsultasi']);
        ServiceApp::factory()->create(['kategori' => 'Perizinan']);

        $this->get('/layanan')->assertOk()
            ->assertSee('data-kategori="Konsultasi" onclick', false)
            ->assertSee('data-kategori="Perizinan" onclick', false)
            ->assertDontSee('data-kategori="Investasi" onclick', false);
    }
}
