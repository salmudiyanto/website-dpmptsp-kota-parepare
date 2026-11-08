<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SiteSetting;
use App\Models\ServiceApp;
use App\Models\PermitStep;
use App\Models\PermitType;
use App\Models\PermitRequirement;
use App\Models\Opd;
use App\Models\Download;
use App\Models\KeyMetric;
use App\Models\InvestmentFactor;
use App\Models\InvestmentProject;
use App\Models\Gallery;
use App\Models\NewsArticle;
use App\Models\Faq;
use App\Models\Partner;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Multi-role Admin Users (Superadmin, Pengaduan, Perizinan, Penanaman Modal)
        User::firstOrCreate(
            ['email' => 'admin@pareparekota.go.id'],
            [
                'name' => 'Administrator DPMPTSP',
                'password' => Hash::make('admin123'),
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'adminpare@pareparekota.go.id'],
            [
                'name' => 'adminpare',
                'password' => Hash::make('MppLasiap#123'),
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );

        // Operator Pengaduan
        User::firstOrCreate(
            ['email' => 'pengaduan@pareparekota.go.id'],
            [
                'name' => 'Operator Pengaduan',
                'password' => Hash::make('pengaduan123'),
                'role' => 'pengaduan',
                'is_active' => true,
            ]
        );

        // Operator Perizinan
        User::firstOrCreate(
            ['email' => 'perizinan@pareparekota.go.id'],
            [
                'name' => 'Operator Perizinan',
                'password' => Hash::make('perizinan123'),
                'role' => 'perizinan',
                'is_active' => true,
            ]
        );

        // Operator Penanaman Modal
        User::firstOrCreate(
            ['email' => 'penanamanmodal@pareparekota.go.id'],
            [
                'name' => 'Operator Penanaman Modal',
                'password' => Hash::make('investasi123'),
                'role' => 'penanaman_modal',
                'is_active' => true,
            ]
        );

        $landing = config('landing');

        // 2. Site Settings (General, Hero, Jalur Cepat, Video, Pengaduan, SKM)
        if (isset($landing['instansi'])) {
            $instansi = $landing['instansi'];
            $settings = [
                ['group' => 'general', 'key' => 'instansi_nama', 'value' => $instansi['nama'], 'type' => 'text', 'label' => 'Nama Singkat Instansi'],
                ['group' => 'general', 'key' => 'instansi_nama_lengkap', 'value' => $instansi['nama_lengkap'], 'type' => 'text', 'label' => 'Nama Lengkap Instansi'],
                ['group' => 'general', 'key' => 'instansi_pemerintah', 'value' => $instansi['pemerintah'], 'type' => 'text', 'label' => 'Pemerintah Daerah'],
                ['group' => 'general', 'key' => 'instansi_tagline', 'value' => $instansi['tagline'], 'type' => 'text', 'label' => 'Tagline Utama'],
                ['group' => 'general', 'key' => 'instansi_deskripsi', 'value' => $instansi['deskripsi'], 'type' => 'textarea', 'label' => 'Deskripsi Instansi'],
                ['group' => 'general', 'key' => 'instansi_alamat', 'value' => $instansi['alamat'], 'type' => 'textarea', 'label' => 'Alamat Kantor'],
                ['group' => 'general', 'key' => 'instansi_telepon', 'value' => $instansi['telepon'], 'type' => 'text', 'label' => 'Nomor Telepon'],
                ['group' => 'general', 'key' => 'instansi_whatsapp', 'value' => $instansi['whatsapp'], 'type' => 'text', 'label' => 'Nomor WhatsApp'],
                ['group' => 'general', 'key' => 'instansi_whatsapp_url', 'value' => $instansi['whatsapp_url'], 'type' => 'text', 'label' => 'Tautan WhatsApp'],
                ['group' => 'general', 'key' => 'instansi_email', 'value' => $instansi['email'], 'type' => 'text', 'label' => 'Email Resmi'],
                ['group' => 'general', 'key' => 'instansi_jam_layanan', 'value' => json_encode($instansi['jam_layanan']), 'type' => 'json', 'label' => 'Jam Layanan Operasional'],
                ['group' => 'general', 'key' => 'instansi_koordinat', 'value' => json_encode($instansi['koordinat']), 'type' => 'json', 'label' => 'Koordinat Peta Kantor'],
                ['group' => 'general', 'key' => 'instansi_sosmed', 'value' => json_encode($instansi['sosmed']), 'type' => 'json', 'label' => 'Akun Media Sosial'],
            ];

            foreach ($settings as $s) {
                SiteSetting::updateOrCreate(['key' => $s['key']], $s);
            }
        }

        // Hero Settings
        SiteSetting::updateOrCreate(
            ['key' => 'hero_badge'],
            ['group' => 'hero', 'value' => 'PORTAL RESMI PELAYANAN & INVESTASI', 'type' => 'text', 'label' => 'Hero Badge Text']
        );
        SiteSetting::updateOrCreate(
            ['key' => 'hero_headline'],
            ['group' => 'hero', 'value' => 'Kemudahan Berusaha & Investasi Terpadu di Kota Parepare', 'type' => 'text', 'label' => 'Hero Headline']
        );
        SiteSetting::updateOrCreate(
            ['key' => 'hero_subheadline'],
            ['group' => 'hero', 'value' => 'Layanan perizinan cepat, transparan, dan terintegrasi digital untuk masyarakat dan investor di Kota Cinta Habibie Ainun.', 'type' => 'textarea', 'label' => 'Hero Subheadline']
        );

        // Jalur Cepat Settings
        if (isset($landing['jalur_cepat'])) {
            SiteSetting::updateOrCreate(
                ['key' => 'jalur_cepat_perizinan'],
                [
                    'group' => 'jalur_cepat',
                    'value' => json_encode($landing['jalur_cepat']['perizinan']),
                    'type' => 'json',
                    'label' => 'Jalur Cepat - Perizinan'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'jalur_cepat_investasi'],
                [
                    'group' => 'jalur_cepat',
                    'value' => json_encode($landing['jalur_cepat']['investasi']),
                    'type' => 'json',
                    'label' => 'Jalur Cepat - Investasi'
                ]
            );
        }

        // Video Profil Settings
        if (isset($landing['video_profil'])) {
            SiteSetting::updateOrCreate(
                ['key' => 'video_profil_data'],
                [
                    'group' => 'video_profil',
                    'value' => json_encode($landing['video_profil']),
                    'type' => 'json',
                    'label' => 'Video Profil & Deskripsi'
                ]
            );
        }

        // Pengaduan & Konsultasi Settings
        if (isset($landing['pengaduan_konsultasi'])) {
            SiteSetting::updateOrCreate(
                ['key' => 'pengaduan_data'],
                [
                    'group' => 'pengaduan_konsultasi',
                    'value' => json_encode($landing['pengaduan_konsultasi']['pengaduan']),
                    'type' => 'json',
                    'label' => 'Data Saluran Pengaduan'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'konsultasi_data'],
                [
                    'group' => 'pengaduan_konsultasi',
                    'value' => json_encode($landing['pengaduan_konsultasi']['konsultasi']),
                    'type' => 'json',
                    'label' => 'Data Konsultasi WhatsApp'
                ]
            );
        }

        // SKM Settings
        if (isset($landing['skm'])) {
            SiteSetting::updateOrCreate(
                ['key' => 'skm_data'],
                [
                    'group' => 'skm',
                    'value' => json_encode($landing['skm']),
                    'type' => 'json',
                    'label' => 'Data Survei Kepuasan Masyarakat (SKM)'
                ]
            );
        }

        // About Settings (Profil & Tentang Kami)
        $aboutConfig = config('about');
        if ($aboutConfig) {
            SiteSetting::updateOrCreate(
                ['key' => 'about_latar_belakang'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['latar_belakang']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Latar Belakang'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_dasar_hukum'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['dasar_hukum']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Dasar Hukum'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_visi_misi'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['visi_misi']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Visi Misi dan Moto'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_tugas_fungsi'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['tupoksi']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Tugas Pokok dan Fungsi'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_struktur'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['struktur']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Struktur Organisasi dan Profil Pejabat'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_fasilitas'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['fasilitas']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Sumber Daya dan Fasilitas Layanan'
                ]
            );
            SiteSetting::updateOrCreate(
                ['key' => 'about_integritas'],
                [
                    'group' => 'about',
                    'value' => json_encode($aboutConfig['integritas']),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Komitmen Integritas dan Prestasi'
                ]
            );
        }

        // 3. Service Apps
        if (isset($landing['layanan_aplikasi'])) {
            foreach ($landing['layanan_aplikasi'] as $idx => $app) {
                ServiceApp::updateOrCreate(
                    ['nama' => $app['nama']],
                    [
                        'pengelola' => $app['pengelola'],
                        'kategori' => $app['kategori'],
                        'badge' => $app['badge'],
                        'deskripsi' => $app['deskripsi'],
                        'gambar' => isset($app['gambar']) ? $app['gambar'] : null,
                        'url' => $app['url'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 4. Permit Steps
        if (isset($landing['alur_perizinan'])) {
            foreach ($landing['alur_perizinan'] as $idx => $step) {
                PermitStep::updateOrCreate(
                    ['nomor_langkah' => $step['langkah']],
                    [
                        'judul' => $step['judul'],
                        'deskripsi' => $step['deskripsi'],
                        'estimasi_waktu' => $step['estimasi'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 5. Permit Types & Requirements
        if (isset($landing['persyaratan'])) {
            foreach ($landing['persyaratan'] as $idx => $item) {
                $opd = Opd::firstOrCreate(['nama_dinas' => $item['kategori']]);

                $permit = PermitType::updateOrCreate(
                    ['slug' => $item['id']],
                    [
                        'opd_id' => $opd->id,
                        'nama' => $item['nama'],
                        'durasi' => $item['durasi'],
                        'biaya' => $item['biaya'],
                        'dasar_hukum' => $item['dasar_hukum'],
                        'formulir_url' => $item['formulir_url'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );

                if (isset($item['syarat']) && is_array($item['syarat'])) {
                    PermitRequirement::where('permit_type_id', $permit->id)->delete();
                    foreach ($item['syarat'] as $sIdx => $syaratText) {
                        PermitRequirement::create([
                            'permit_type_id' => $permit->id,
                            'nama_syarat' => $syaratText,
                            'is_wajib' => true,
                            'urutan' => $sIdx + 1,
                        ]);
                    }
                }
            }
        }

        // 6. Downloads
        if (isset($landing['unduhan'])) {
            foreach ($landing['unduhan'] as $idx => $unduh) {
                $cleanCount = (int) str_replace(['.', ','], '', $unduh['unduh_count']);
                Download::updateOrCreate(
                    ['judul' => $unduh['judul']],
                    [
                        'kategori' => $unduh['kategori'],
                        'tipe_file' => $unduh['tipe'],
                        'ukuran_file' => $unduh['ukuran'],
                        'file_path' => $unduh['file_url'],
                        'unduh_count' => $cleanCount,
                        'tanggal_publikasi' => '2025-01-15',
                        'is_active' => true,
                    ]
                );
            }
        }

        // 7. Key Metrics
        if (isset($landing['angka_kunci']['items'])) {
            foreach ($landing['angka_kunci']['items'] as $idx => $met) {
                KeyMetric::updateOrCreate(
                    ['label' => $met['label']],
                    [
                        'prefix' => $met['prefix'],
                        'nilai' => $met['nilai'],
                        'suffix' => $met['suffix'],
                        'deskripsi' => $met['deskripsi'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 8. Investment Factors
        if (isset($landing['mengapa_parepare']['poin_keunggulan'])) {
            foreach ($landing['mengapa_parepare']['poin_keunggulan'] as $idx => $fac) {
                $isFull = ($idx === 4); // Faktor 05 is full width
                InvestmentFactor::updateOrCreate(
                    ['nomor_label' => $fac['nomor']],
                    [
                        'judul' => $fac['judul'],
                        'deskripsi' => $fac['deskripsi'],
                        'icon' => $fac['icon'],
                        'badges' => $fac['badges'],
                        'is_highlight_full' => $isFull,
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 9. Investment Projects (combining peluang_investasi & koordinat)
        $coords = [];
        if (isset($landing['peta_potensi']['titik'])) {
            foreach ($landing['peta_potensi']['titik'] as $t) {
                $coords[$t['nama']] = $t;
            }
        }

        if (isset($landing['peluang_investasi'])) {
            foreach ($landing['peluang_investasi'] as $idx => $inv) {
                $lat = null;
                $lng = null;
                $warna = '#0B57D0';

                // Map coordinates by matching or default
                if ($idx === 0) {
                    $lat = -4.0185;
                    $lng = 119.6450;
                    $warna = '#0B57D0';
                } elseif ($idx === 1) {
                    $lat = -4.0042;
                    $lng = 119.6178;
                    $warna = '#F9B219';
                } elseif ($idx === 2) {
                    $lat = -3.9920;
                    $lng = 119.6210;
                    $warna = '#10B981';
                }

                InvestmentProject::updateOrCreate(
                    ['slug' => $inv['slug']],
                    [
                        'judul' => $inv['judul'],
                        'sektor' => $inv['sektor'],
                        'nilai_investasi' => $inv['nilai_investasi'],
                        'lokasi' => $inv['lokasi'],
                        'status' => $inv['status'],
                        'gambar' => $inv['gambar'],
                        'deskripsi_singkat' => $inv['deskripsi'],
                        'deskripsi_lengkap' => $inv['deskripsi'] . ' Proyek strategis ini dirancang untuk memperkuat pertumbuhan ekonomi daerah, membuka lapangan kerja baru, dan memberikan nilai tambah optimal bagi para investor dengan dukungan penuh infrastruktur dan regulasi daerah.',
                        'highlight' => $inv['highlight'],
                        'skema_kerjasama' => 'KPBU / Investasi Langsung',
                        'file_prospektus' => null,
                        'lat' => $lat,
                        'lng' => $lng,
                        'warna_marker' => $warna,
                        'tampil_di_peta' => true,
                        'is_featured' => true,
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // Add MPP point to investment projects for the map
        InvestmentProject::updateOrCreate(
            ['slug' => 'kantor-mpp-dpmptsp'],
            [
                'judul' => 'Mall Pelayanan Publik (MPP) / Kantor DPMPTSP',
                'sektor' => 'Pusat Pelayanan Terpadu',
                'nilai_investasi' => 'Fasilitas Publik',
                'lokasi' => 'Jl. Veteran No. 28, Kota Parepare',
                'status' => 'Beroperasi Penuh',
                'gambar' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
                'deskripsi_singkat' => 'Pusat layanan perizinan dan konsultasi investasi terpadu satu atap bagi masyarakat dan dunia usaha.',
                'deskripsi_lengkap' => 'Mall Pelayanan Publik Kota Parepare mengintegrasikan puluhan gerai layanan perizinan dan instansi vertikal demi kenyamanan dan efisiensi waktu masyarakat serta pelaku usaha.',
                'highlight' => 'Layanan terintegrasi puluhan instansi di satu lokasi.',
                'skema_kerjasama' => 'Fasilitas Pemerintah Kota',
                'lat' => -4.0104,
                'lng' => 119.6251,
                'warna_marker' => '#6366F1',
                'tampil_di_peta' => true,
                'is_featured' => false,
                'urutan' => 99,
                'is_active' => true,
            ]
        );

        // 10. Galleries
        if (isset($landing['galeri'])) {
            foreach ($landing['galeri'] as $idx => $g) {
                Gallery::updateOrCreate(
                    ['judul' => $g['judul']],
                    [
                        'kategori' => $g['kategori'],
                        'gambar' => $g['gambar'],
                        'tanggal_kegiatan' => '2025-02-01',
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 11. News Articles
        if (isset($landing['berita']['featured'])) {
            $f = $landing['berita']['featured'];
            NewsArticle::updateOrCreate(
                ['slug' => $f['slug']],
                [
                    'judul' => $f['judul'],
                    'kategori' => $f['kategori'],
                    'ringkasan' => $f['ringkasan'],
                    'konten' => '<p>' . $f['ringkasan'] . '</p><p>Pemerintah Kota Parepare melalui Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu terus berinovasi untuk memberikan pelayanan prima kepada masyarakat. Program ini dihadirkan untuk mendekatkan layanan legalitas berusaha secara langsung ke titik-titik kegiatan ekonomi warga.</p>',
                    'gambar' => $f['gambar'],
                    'penulis' => isset($f['penulis']) ? $f['penulis'] : 'Humas DPMPTSP',
                    'is_featured' => true,
                    'views_count' => 540,
                    'published_at' => '2025-10-12 09:00:00',
                    'status' => 'published',
                ]
            );
        }

        if (isset($landing['berita']['items'])) {
            foreach ($landing['berita']['items'] as $b) {
                NewsArticle::updateOrCreate(
                    ['slug' => $b['slug']],
                    [
                        'judul' => $b['judul'],
                        'kategori' => $b['kategori'],
                        'ringkasan' => $b['judul'],
                        'konten' => '<p>' . $b['judul'] . '. Berita selengkapnya dapat dikonfirmasi melalui tim Humas DPMPTSP Kota Parepare.</p>',
                        'gambar' => $b['gambar'],
                        'penulis' => 'Humas DPMPTSP',
                        'is_featured' => false,
                        'views_count' => 120,
                        'published_at' => '2025-10-05 10:00:00',
                        'status' => 'published',
                    ]
                );
            }
        }

        // 12. FAQs
        if (isset($landing['faq'])) {
            foreach ($landing['faq'] as $idx => $f) {
                Faq::updateOrCreate(
                    ['pertanyaan' => $f['pertanyaan']],
                    [
                        'jawaban' => $f['jawaban'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 13. Partners
        if (isset($landing['instansi_terkait'])) {
            foreach ($landing['instansi_terkait'] as $idx => $p) {
                Partner::updateOrCreate(
                    ['nama' => $p['nama']],
                    [
                        'singkatan' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $p['nama']), 0, 2)),
                        'logo' => null,
                        'deskripsi' => $p['deskripsi'],
                        'url' => $p['url'],
                        'urutan' => $idx + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
