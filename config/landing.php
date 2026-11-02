<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Data Terpusat Landing Page DPMPTSP Kota Parepare
    |--------------------------------------------------------------------------
    | Seluruh data statis dan konfigurasi konten dirangkum di sini untuk
    | memudahkan pemeliharaan sebelum integrasi penuh dengan database / CMS.
    */

    'instansi' => [
        'nama' => 'DPMPTSP KOTA PAREPARE',
        'nama_lengkap' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kota Parepare',
        'pemerintah' => 'Pemerintah Kota Parepare',
        'tagline' => 'Melayani Perizinan, Mendorong Investasi, Membangun Parepare',
        'deskripsi' => 'DPMPTSP Kota Parepare hadir memberikan pelayanan perizinan yang mudah, cepat, transparan, dan berintegritas demi kemajuan kota dan kenyamanan berusaha.',
        'alamat' => 'Mall Pelayanan Publik (MPP), Jl. Veteran No. 28, Kel. Mallusetasi, Kec. Ujung, Kota Parepare, Sulawesi Selatan 91111',
        'telepon' => '(0421) 21102',
        'whatsapp' => '081234567890',
        'whatsapp_url' => 'https://wa.me/6281234567890?text=Halo%20Admin%20DPMPTSP%20Kota%20Parepare,%20saya%20ingin%20konsultasi%20layanan%20perizinan',
        'email' => 'dpmptsp@pareparekota.go.id',
        'jam_layanan' => [
            'senin_kamis' => 'Senin – Kamis: 08.00 – 15.30 WITA',
            'jumat' => 'Jumat: 08.00 – 15.00 WITA',
            'istirahat' => 'Istirahat: 12.00 – 13.00 WITA (Jumat: 11.30 – 13.00 WITA)',
            'sabtu_minggu' => 'Sabtu & Minggu: Libur Pelayanan Tatap Muka'
        ],
        'koordinat' => [
            'lat' => -4.0104,
            'lng' => 119.6251,
        ],
        'sosmed' => [
            'instagram' => 'https://instagram.com/dpmptsp_parepare',
            'facebook' => 'https://facebook.com/dpmptspparepare',
            'youtube' => 'https://youtube.com/@dpmptspparepare',
        ],
    ],

    // 1. Jalur Cepat
    'jalur_cepat' => [
        'perizinan' => [
            'badge' => 'Masyarakat & Pelaku Usaha',
            'judul' => 'Saya Ingin Mengurus Izin',
            'deskripsi' => 'Akses panduan langkah demi langkah, cek syarat dokumen berkas, dan masuki aplikasi perizinan OSS atau La-SIAP Online.',
            'tautan_cepat' => [
                ['label' => 'Buka OSS RBA (Berusaha)', 'url' => 'https://oss.go.id', 'eksternal' => true],
                ['label' => 'Cek Persyaratan Berkas', 'url' => '#cek-persyaratan', 'eksternal' => false],
                ['label' => 'Unduh Formulir & SOP', 'url' => '#unduhan', 'eksternal' => false],
            ],
            'cta_label' => 'Mulai Pengurusan Izin',
            'cta_url' => '#alur-perizinan',
        ],
        'investasi' => [
            'badge' => 'Calon Investor & Mitra',
            'judul' => 'Saya Ingin Berinvestasi',
            'deskripsi' => 'Eksplorasi potensi ekonomi Selat Makassar, proyek prioritas, kemudahan insentif daerah, dan data peluang investasi Parepare.',
            'tautan_cepat' => [
                ['label' => 'Peluang Proyek Strategis', 'url' => '#peluang-investasi', 'eksternal' => false],
                ['label' => 'Peta Geospasial Potensi', 'url' => '#peta-potensi', 'eksternal' => false],
                ['label' => 'Konsultasi Tim Promosi', 'url' => 'https://wa.me/6281234567890?text=Halo%20DPMPTSP%20Parepare,%20saya%20tertarik%20dengan%20peluang%20investasi', 'eksternal' => true],
            ],
            'cta_label' => 'Jelajahi Potensi Investasi',
            'cta_url' => '#mengapa-parepare',
        ],
    ],

    // 2. Layanan & Aplikasi
    'layanan_aplikasi' => [
        [
            'id' => 'oss',
            'nama' => 'OSS RBA',
            'pengelola' => 'Kementerian Investasi / BKPM RI',
            'kategori' => 'Perizinan',
            'deskripsi' => 'Pintu gerbang nasional penerbitan NIB dan izin berusaha berbasis risiko untuk seluruh skala usaha (UMK & Non-UMK).',
            'url' => 'https://oss.go.id',
            'badge' => 'Wajib Usaha',
            'icon' => 'building-office',
            'warna' => 'blue',
            'gambar' => 'images/aplikasi/oss-rba.svg',
        ],
        [
            'id' => 'lasiap',
            'nama' => 'La-SIAP Online',
            'pengelola' => 'DPMPTSP Kota Parepare',
            'kategori' => 'Perizinan',
            'deskripsi' => 'Aplikasi layanan sistem informasi administrasi perizinan terpadu Kota Parepare untuk izin daerah dan non-berusaha.',
            'url' => 'https://dpmptsp.pareparekota.go.id/pare_skpd/member/',
            'badge' => 'Izin Daerah',
            'icon' => 'document-check',
            'warna' => 'indigo',
            'gambar' => 'images/aplikasi/sicantik-cloud.svg',
        ],
        [
            'id' => 'simbg',
            'nama' => 'SIMBG',
            'pengelola' => 'Kementerian PUPR RI',
            'kategori' => 'Perizinan',
            'deskripsi' => 'Sistem Informasi Manajemen Bangunan Gedung untuk penerbitan Persetujuan Bangunan Gedung (PBG) & Sertifikat Laik Fungsi (SLF).',
            'url' => 'https://simbg.pu.go.id',
            'badge' => 'Tata Bangunan',
            'icon' => 'home-modern',
            'warna' => 'amber',
            'gambar' => 'images/aplikasi/simbg.svg',
        ],
        [
            'id' => 'sp4n',
            'nama' => 'SP4N-LAPOR!',
            'pengelola' => 'KemenPANRB, Kemendagri & Ombudsman',
            'kategori' => 'Pengaduan',
            'deskripsi' => 'Saluran resmi aspirasi dan pengaduan pelayanan publik nasional yang terhubung langsung ke pengelola pengaduan dinas.',
            'url' => 'https://www.lapor.go.id',
            'badge' => 'Pengaduan Resmi',
            'icon' => 'chat-bubble-alert',
            'warna' => 'rose',
            'gambar' => 'images/aplikasi/sp4n-lapor.svg',
        ],
        [
            'id' => 'investasi-parepare',
            'nama' => 'PIR Parepare',
            'pengelola' => 'DPMPTSP Kota Parepare',
            'kategori' => 'Investasi',
            'deskripsi' => 'Portal Informasi Regulasi & Potensi Investasi Kota Parepare memuat prospektus proyek, demografi, dan panduan insentif fiskal.',
            'url' => '#peluang-investasi',
            'badge' => 'Katalog Investasi',
            'icon' => 'chart-bar',
            'warna' => 'emerald',
            'gambar' => 'images/aplikasi/pir-parepare.svg',
        ],
        [
            'id' => 'helpdesk-dpmptsp',
            'nama' => 'Helpdesk Mandiri MPP',
            'pengelola' => 'DPMPTSP Kota Parepare',
            'kategori' => 'Konsultasi',
            'deskripsi' => 'Layanan asistensi pendampingan langsung bagi pelaku usaha mikro yang membutuhkan bimbingan teknis perizinan di MPP.',
            'url' => 'https://wa.me/6281234567890?text=Halo%20Helpdesk%20DPMPTSP%20Parepare,%20saya%20butuh%20panduan',
            'badge' => 'Bantuan Langsung',
            'icon' => 'user-group',
            'warna' => 'cyan',
            'gambar' => 'images/aplikasi/helpdesk-mpp.svg',
        ],
    ],

    // 3. Alur Perizinan
    'alur_perizinan' => [
        [
            'langkah' => '01',
            'judul' => 'Pembuatan Akun & NIK',
            'deskripsi' => 'Pemohon mendaftarkan hak akses di sistem perizinan (OSS atau La-SIAP Online) menggunakan NIK e-KTP dan email aktif.',
            'estimasi' => '15 Menit',
        ],
        [
            'langkah' => '02',
            'judul' => 'Pengisian Permohonan',
            'deskripsi' => 'Memilih jenis izin / KBLI bidang usaha, melengkapi data profil usaha, dan lokasi kegiatan di Kota Parepare.',
            'estimasi' => '30 Menit',
        ],
        [
            'langkah' => '03',
            'judul' => 'Unggah Dokumen Syarat',
            'deskripsi' => 'Mengunggah scan berkas persyaratan administratif dan kelengkapan teknis sesuai checklist perizinan.',
            'estimasi' => 'Sesuai Kesiapan',
        ],
        [
            'langkah' => '04',
            'judul' => 'Verifikasi & Validasi OPD',
            'deskripsi' => 'Petugas DPMPTSP dan OPD Teknis memeriksa berkas, tinjauan lapangan (jika disyaratkan), dan memberikan persetujuan.',
            'estimasi' => '1–3 Hari Kerja',
        ],
        [
            'langkah' => '05',
            'judul' => 'Penerbitan Izin Elektronik',
            'deskripsi' => 'Dokumen izin, NIB, atau sertifikat standar ditandatangani secara elektronik (BSrE) dan dapat diunduh mandiri.',
            'estimasi' => 'Instan Pasca Validasi',
        ],
    ],

    // 4. Cek Persyaratan (Data untuk Vue Component & Fallback Blade)
    'persyaratan' => [
        [
            'id' => 'sip-dokter',
            'kategori' => 'Kesehatan',
            'nama' => 'Surat Izin Praktik (SIP) Dokter',
            'durasi' => '3 Hari Kerja',
            'biaya' => 'Rp 0,- (Gratis)',
            'dasar_hukum' => 'Permenkes No. 2052/Menkes/Per/X/2011 & Perwali Parepare',
            'syarat' => [
                'Scan KTP Pemohon (Parepare / Keterangan Domisili)',
                'Scan Surat Tanda Registrasi (STR) Dokter yang masih berlaku dari KKI',
                'Surat Rekomendasi dari Organisasi Profesi (IDI Parepare)',
                'Surat Keterangan dari Pimpinan Fasilitas Pelayanan Kesehatan tempat berpraktik',
                'Pas foto berwarna terbaru ukuran 4x6 (latar merah)',
                'SIP pertama / kedua (jika mengajukan SIP kedua atau ketiga)',
            ],
            'formulir_url' => '#unduhan',
        ],
        [
            'id' => 'sip-apoteker',
            'kategori' => 'Kesehatan',
            'nama' => 'Surat Izin Praktik Apoteker (SIPA)',
            'durasi' => '3 Hari Kerja',
            'biaya' => 'Rp 0,- (Gratis)',
            'dasar_hukum' => 'Permenkes No. 889/Menkes/Per/V/2011 & Regulasi Daerah',
            'syarat' => [
                'Scan KTP Pemohon',
                'Scan STRA Apoteker yang masih berlaku dari KFN',
                'Surat Rekomendasi dari Organisasi Profesi (IAI Cabang Parepare)',
                'Surat pernyataan pimpinan faskes / apotek sebagai tempat pengabdian',
                'Pas foto berwarna terbaru ukuran 4x6',
                'Surat perjanjian kerja sama bagi apoteker pengelola apotek',
            ],
            'formulir_url' => '#unduhan',
        ],
        [
            'id' => 'pbg-gedung',
            'kategori' => 'Tata Bangunan & Konstruksi',
            'nama' => 'Persetujuan Bangunan Gedung (PBG)',
            'durasi' => '7–14 Hari Kerja',
            'biaya' => 'Sesuai Retribusi Daerah (Dihitung Sistem SIMBG)',
            'dasar_hukum' => 'PP No. 16 Tahun 2021 & Perda Kota Parepare tentang PBG',
            'syarat' => [
                'Bukti kepemilikan hak atas tanah (Sertifikat / Akta Jual Beli sah)',
                'KTP dan NPWP Pemilik Bangunan / Badan Usaha',
                'Surat Pernyataan Kesesuaian Tata Ruang (PKKPR / KRK)',
                'Gambar Rencana Teknis Arsitektur, Struktur, dan MEP dari perencana bersertifikat',
                'Surat persetujuan tetangga yang berbatasan langsung (untuk fungsi tertentu)',
                'Dokumen lingkungan hidup (SPPL / UKL-UPL sesuai skala fungsi gedung)',
            ],
            'formulir_url' => 'https://simbg.pu.go.id',
        ],
        [
            'id' => 'izin-reklame',
            'kategori' => 'Promosi & Pemasangan',
            'nama' => 'Izin Penyelenggaraan Reklame',
            'durasi' => '3–5 Hari Kerja',
            'biaya' => 'Sesuai Perda Pajak & Retribusi Daerah',
            'dasar_hukum' => 'Peraturan Daerah Kota Parepare tentang Reklame',
            'syarat' => [
                'Surat Permohonan Bermaterai Cukup',
                'Fotokopi KTP Pemohon / Penanggung Jawab',
                'Desain / Naskah materi reklame berwarna',
                'Denah dan foto lokasi titik penempatan reklame',
                'Surat izin pemilik lahan/bangunan (jika dipasang di properti privat)',
                'Rekomendasi teknis konstruksi dinas teknis (untuk reklame bando/billboard besar)',
            ],
            'formulir_url' => '#unduhan',
        ],
        [
            'id' => 'izin-klinik',
            'kategori' => 'Kesehatan',
            'nama' => 'Izin Operasional Klinik Pratama / Utama',
            'durasi' => '7 Hari Kerja',
            'biaya' => 'Rp 0,- (Gratis)',
            'dasar_hukum' => 'Permenkes No. 14 Tahun 2021 tentang Standar Kegiatan Usaha Faskes',
            'syarat' => [
                'NIB dan Izin Usaha dari sistem OSS RBA',
                'Profil klinik (visi, misi, jenis pelayanan, struktur organisasi, daftar nakes)',
                'Bukti kepemilikan gedung / sewa minimal 5 tahun beserta PBG/SLF',
                'Rekomendasi Teknis Visitasi Lapangan Dinas Kesehatan Kota Parepare',
                'Dokumen pengelolaan lingkungan (SPPL / UKL-UPL)',
                'Kerjasama pengolahan limbah B3 medis dengan pihak ketiga berizin',
            ],
            'formulir_url' => '#unduhan',
        ],
    ],

    // 5. Pusat Unduhan
    'unduhan' => [
        [
            'judul' => 'Formulir Permohonan Izin Praktik Tenaga Kesehatan (SIP)',
            'kategori' => 'Formulir',
            'tipe' => 'PDF',
            'ukuran' => '245 KB',
            'tanggal' => '15 Jan 2025',
            'unduh_count' => '1.240',
            'file_url' => '#',
        ],
        [
            'judul' => 'Standar Operasional Prosedur (SOP) Pelayanan Perizinan DPMPTSP',
            'kategori' => 'SOP',
            'tipe' => 'PDF',
            'ukuran' => '1.8 MB',
            'tanggal' => '10 Jan 2025',
            'unduh_count' => '980',
            'file_url' => '#',
        ],
        [
            'judul' => 'Standar Pelayanan Publik & Maklumat Pelayanan DPMPTSP Parepare',
            'kategori' => 'Standar Pelayanan',
            'tipe' => 'PDF',
            'ukuran' => '540 KB',
            'tanggal' => '05 Jan 2025',
            'unduh_count' => '860',
            'file_url' => '#',
        ],
        [
            'judul' => 'Buku Panduan Pengoperasian OSS Berbasis Risiko (OSS RBA) bagi Pelaku Usaha',
            'kategori' => 'Panduan',
            'tipe' => 'PDF',
            'ukuran' => '3.4 MB',
            'tanggal' => '20 Feb 2025',
            'unduh_count' => '2.150',
            'file_url' => '#',
        ],
        [
            'judul' => 'Formulir Permohonan Izin Penyelenggaraan Reklame Insidental & Tetap',
            'kategori' => 'Formulir',
            'tipe' => 'DOCX',
            'ukuran' => '115 KB',
            'tanggal' => '12 Jan 2025',
            'unduh_count' => '670',
            'file_url' => '#',
        ],
    ],

    // 6. Angka Kunci (Data Simulasi Periode 2025)
    'angka_kunci' => [
        'periode' => 'Tahun 2025 (Data Simulasi Kinerja)',
        'items' => [
            [
                'nilai' => '1.42',
                'prefix' => 'Rp ',
                'suffix' => ' T',
                'label' => 'Realisasi Investasi',
                'deskripsi' => 'Tercapai 108% dari target rencana strategis penanaman modal Kota Parepare.',
            ],
            [
                'nilai' => '4850',
                'prefix' => '',
                'suffix' => '+',
                'label' => 'Izin Berhasil Diterbitkan',
                'deskripsi' => 'Total NIB, izin berusaha, dan izin non-berusaha diterbitkan secara elektronik.',
            ],
            [
                'nilai' => '88.65',
                'prefix' => '',
                'suffix' => ' / 100',
                'label' => 'Indeks Kepuasan (IKM)',
                'deskripsi' => 'Predikat "Sangat Baik" (A) dari survei responden masyarakat di MPP.',
            ],
            [
                'nilai' => '2.4',
                'prefix' => '',
                'suffix' => ' Hari',
                'label' => 'Rata-rata Waktu Layanan',
                'deskripsi' => 'Kecepatan pemrosesan berkas terverifikasi hingga penerbitan izin tuntas.',
            ],
        ],
    ],

    // 7. Mengapa Parepare
    'mengapa_parepare' => [
        'badge' => 'Daya Tarik & Keunggulan Kompetitif',
        'headline' => 'Mengapa Memilih Berinvestasi di Kota Parepare?',
        'subheadline' => 'Simpul logistik utama di pesisir Selat Makassar dengan ekosistem 5 pelabuhan, struktur ekonomi jasa regional yang kuat, serta proyek investasi berstudi kelayakan (IPRO) yang siap ditawarkan.',
        'poin_keunggulan' => [
            [
                'nomor' => 'Faktor 01 • Geostrategis',
                'judul' => 'Posisi Geografis Strategis & Simpul Logistik Regional',
                'deskripsi' => 'Berada di tepi Selat Makassar, Parepare menjadi pintu gerbang utama distribusi barang dan transit lintas darat Trans-Sulawesi menuju kawasan utara Sulawesi Selatan (Ajatappareng), Sulawesi Barat, hingga Sulawesi Tengah, sekaligus ditetapkan sebagai pusat Kawasan Pengembangan Ekonomi Terpadu (KAPET).',
                'icon' => 'map',
                'badges' => [
                    'Pintu Gerbang Trans-Sulawesi',
                    'Pusat Kawasan KAPET',
                    'Simpul Distribusi Ajatappareng',
                    'Koridor Selat Makassar',
                ],
            ],
            [
                'nomor' => 'Faktor 02 • Infrastruktur & Maritim',
                'judul' => 'Ekosistem 5 Pelabuhan Spesifik & Aksesibilitas Darat',
                'deskripsi' => 'Daya tarik logistik Parepare ditopang oleh 5 pelabuhan dengan fungsi terdedikasi (penumpang antarpulau, peti kemas/kontainer, pelabuhan rakyat, pendaratan ikan, hingga distribusi energi), diperkuat jaringan jalan kota berstatus baik sepanjang 121 km serta pengembangan akses bandara terdekat.',
                'icon' => 'truck',
                'badges' => [
                    'Pelabuhan Nusantara (Penumpang)',
                    'Cappa Ujung (Peti Kemas)',
                    'Pelabuhan Lontange (Rakyat)',
                    'PPI Cempae (Perikanan)',
                    'Pelabuhan Khusus Pertamina',
                    '121 Km Jalan Kondisi Baik',
                ],
            ],
            [
                'nomor' => 'Faktor 03 • Kekuatan Ekonomi Makro',
                'judul' => 'Keunggulan Sektor Jasa, Perdagangan & Energi Terbarukan (Basis LQ)',
                'deskripsi' => 'Berdasarkan analisis Location Quotient (LQ), Parepare unggul sebagai pusat pelayanan regional bagi kabupaten sekitar pada sektor akomodasi, perdagangan, transportasi, kesehatan, dan pendidikan. Selain itu, sektor pengelolaan limbah memiliki nilai basis tinggi yang menjamin pasokan bahan baku (feedstock) investasi Waste-to-Energy.',
                'icon' => 'chart-bar',
                'badges' => [
                    'Akomodasi & Kuliner (LQ 4,81)',
                    'Perdagangan Besar/Eceran (LQ 3,14)',
                    'Bahan Baku Waste-to-Energy (LQ 2,55)',
                    'Kesehatan Regional (LQ 2,29)',
                    'Transportasi & Gudang (LQ 1,72)',
                    'Pendidikan (LQ 1,21)',
                ],
            ],
            [
                'nomor' => 'Faktor 04 • Pariwisata & Lanskap',
                'judul' => 'City Branding B.J. Habibie & Kombinasi Lanskap Pesisir–Perbukitan',
                'deskripsi' => 'Identitas kuat sebagai kota kelahiran Presiden ke-3 RI B.J. Habibie membuka peluang besar bagi wisata sejarah, edukasi, dan ekonomi kreatif. Didukung topografi unik perpaduan garis pantai dan perbukitan yang menyajikan panorama laut (viewpoint) ideal untuk investasi perhotelan, hunian, dan ekowisata bahari.',
                'icon' => 'sparkles',
                'badges' => [
                    'Kota Kelahiran B.J. Habibie',
                    'Wisata Sejarah, Edukasi & Kreatif',
                    'Panorama Laut & Perbukitan',
                    'Potensi Hotel, Hunian & Wisata Bahari',
                ],
            ],
            [
                'nomor' => 'Faktor 05 • Kepastian Regulasi & Kelayakan Finansial',
                'judul' => 'Dukungan Kemudahan Berusaha, Skema KPBU & Dokumen IPRO Teruji',
                'deskripsi' => 'Pemerintah Kota Parepare menjamin kemudahan perizinan berbasis risiko (OSS RBA) serta membuka skema Kerjasama Pemerintah dan Badan Usaha (KPBU / Public-Private Enterprise). Setiap proyek prioritas telah dilengkapi kajian Feasibility Study (FS) komprehensif dengan indikator kelayakan finansial yang positif dan siap ditawarkan kepada investor.',
                'icon' => 'shield-check',
                'badges' => [
                    'Kemudahan Perizinan OSS RBA',
                    'Skema Kemitraan KPBU / PPE',
                    'Feasibility Study (FS) Lengkap',
                    'Proyek Hotel Bintang 4',
                    'Proyek Waste-to-Energy',
                    'Proyek Rumah Pancing Terapung',
                ],
            ],
        ],
    ],

    // 8. Peluang & Sektor Investasi
    'peluang_investasi' => [
        [
            'slug' => 'kawasan-industri-pergudangan',
            'judul' => 'Pengembangan Kawasan Industri & Logistik Terpadu',
            'sektor' => 'Industri & Logistik',
            'nilai_investasi' => 'Rp 450 Miliar',
            'lokasi' => 'Kecamatan Bacukiki, Kota Parepare',
            'status' => 'Ready to Offer',
            'gambar' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Pengembangan hub pergudangan modern dan fasilitas pengolahan pasca panen komoditas unggulan kawasan Ajatappareng.',
            'highlight' => 'Dekat akses jalan lingkar luar dan Pelabuhan Nusantara.',
        ],
        [
            'slug' => 'revitalisasi-wisata-bahari-mattirotasi',
            'judul' => 'Waterfront Tourism & Culinary Center Mattirotasi',
            'sektor' => 'Pariwisata & Jasa',
            'nilai_investasi' => 'Rp 120 Miliar',
            'lokasi' => 'Pesisir Pantai Mattirotasi, Kec. Ujung',
            'status' => 'Feasibility Study Ready',
            'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Pembangunan destinasi pesisir terpadu mencakup marina rekreasi, pusat cinderamata, hotel butik bahari, dan kuliner khas.',
            'highlight' => 'Pemandangan langsung matahari terbenam Selat Makassar.',
        ],
        [
            'slug' => 'modernisasi-perikanan-cappa-ujung',
            'judul' => 'Cold Storage & Modern Marine Food Processing',
            'sektor' => 'Kelautan & Perikanan',
            'nilai_investasi' => 'Rp 85 Miliar',
            'lokasi' => 'Kawasan Pesisir Cappa Ujung, Kec. Soreang',
            'status' => 'Ready to Offer',
            'gambar' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
            'deskripsi' => 'Fasilitas pendingin berstandar ekspor dan industri pengolahan hasil laut segar tangkapan nelayan Selat Makassar.',
            'highlight' => 'Potensi pasokan bahan baku melimpah dari perairan Teluk Parepare.',
        ],
    ],

    // 9. Peta Potensi (Data Koordinat Proyek)
    'peta_potensi' => [
        'center' => [-4.0104, 119.6251],
        'zoom' => 13,
        'titik' => [
            [
                'id' => 1,
                'nama' => 'Kawasan Industri & Logistik Terpadu',
                'sektor' => 'Industri & Logistik',
                'nilai' => 'Rp 450 Miliar',
                'lat' => -4.0185,
                'lng' => 119.6450,
                'warna' => '#0B57D0',
            ],
            [
                'id' => 2,
                'nama' => 'Waterfront Tourism Mattirotasi',
                'sektor' => 'Pariwisata & Jasa',
                'nilai' => 'Rp 120 Miliar',
                'lat' => -4.0042,
                'lng' => 119.6178,
                'warna' => '#F9B219',
            ],
            [
                'id' => 3,
                'nama' => 'Cold Storage Perikanan Cappa Ujung',
                'sektor' => 'Kelautan & Perikanan',
                'lat' => -3.9920,
                'lng' => 119.6210,
                'nilai' => 'Rp 85 Miliar',
                'warna' => '#10B981',
            ],
            [
                'id' => 4,
                'nama' => 'Mall Pelayanan Publik (MPP) / Kantor DPMPTSP',
                'sektor' => 'Pusat Pelayanan Terpadu',
                'lat' => -4.0104,
                'lng' => 119.6251,
                'nilai' => 'Fasilitas Publik',
                'warna' => '#6366F1',
            ],
        ],
    ],

    // 10. Video Profil & Galeri
    'video_profil' => [
        'youtube_id' => 'kXh8a_4h5q0', // Placeholder video ID
        'judul' => 'Video Profil Pelayanan & Investasi DPMPTSP Kota Parepare',
        'durasi' => '04:15 Menit',
        'thumbnail' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
        'deskripsi' => 'Simak komitmen Pemerintah Kota Parepare dalam mewujudkan pelayanan perizinan prima yang transparan, akuntabel, dan ramah investasi.',
    ],
    'galeri' => [
        [
            'judul' => 'Pelayanan Tatap Muka di Mall Pelayanan Publik',
            'kategori' => 'Pelayanan',
            'gambar' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'judul' => 'Asistensi Pendampingan Penerbitan NIB bagi UMKM',
            'kategori' => 'Pendampingan',
            'gambar' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'judul' => 'Forum Konsultasi Publik Standar Pelayanan',
            'kategori' => 'Kegiatan',
            'gambar' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'judul' => 'Kunjungan Lapangan Tim Teknis Perizinan Berusaha',
            'kategori' => 'Teknis',
            'gambar' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'judul' => 'Layanan Mobil Keliling Perizinan Terpadu',
            'kategori' => 'Inovasi',
            'gambar' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'judul' => 'Sosialisasi Kepatuhan Pelaporan LKPM Penanaman Modal',
            'kategori' => 'Investasi',
            'gambar' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80',
        ],
    ],

    // 11. Berita & Pengumuman
    'berita' => [
        'featured' => [
            'slug' => 'dpmptsp-luncurkan-layanan-jemput-bola-nib-parepare',
            'judul' => 'DPMPTSP Kota Parepare Luncurkan Program Jemput Bola Pembuatan NIB Gratis bagi 1.000 Pelaku UMKM',
            'ringkasan' => 'Guna mendongkrak legalitas usaha skala mikro, DPMPTSP bekerjasama dengan kecamatan membuka gerai perizinan keliling di pusat keramaian kota.',
            'kategori' => 'Inovasi Layanan',
            'tanggal' => '12 Oktober 2025',
            'penulis' => 'Humas DPMPTSP',
            'gambar' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
        ],
        'items' => [
            [
                'slug' => 'realisasi-investasi-triwulan-parepare-tumbuh-positif',
                'judul' => 'Realisasi Penanaman Modal Parepare Triwulan III Tembus Rp 410 Miliar, Didominasi Sektor Perdagangan',
                'kategori' => 'Investasi',
                'tanggal' => '05 Oktober 2025',
                'gambar' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'slug' => 'jadwal-pelayanan-mpp-hari-libur-nasional',
                'judul' => 'Pengumuman Penyesuaian Jam Operasional Layanan Terpadu MPP Menjelang Hari Libur Resmi',
                'kategori' => 'Pengumuman',
                'tanggal' => '28 September 2025',
                'gambar' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'slug' => 'bimtek-lkpm-tahap-dua-pelaku-usaha',
                'judul' => 'Bimbingan Teknis Tata Cara Penyampaian LKPM Online bagi Perusahaan Menengah dan Besar',
                'kategori' => 'Bimtek',
                'tanggal' => '19 September 2025',
                'gambar' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=600&q=80',
            ],
        ],
    ],

    // 12. FAQ (Tanya Jawab Populer)
    'faq' => [
        [
            'pertanyaan' => 'Apa itu NIB dan bagaimana cara memperolehnya di DPMPTSP Parepare?',
            'jawaban' => 'Nomor Induk Berusaha (NIB) adalah identitas tunggal bagi pelaku usaha yang menggantikan TDP, API, dan akses kepabeanan. Pemohon dapat mengurus NIB secara mandiri melalui portal resmi oss.go.id atau memperoleh pendampingan langsung tanpa dipungut biaya di loket bantuan MPP Parepare.',
        ],
        [
            'pertanyaan' => 'Apakah proses pengurusan izin di DPMPTSP Kota Parepare dikenakan biaya?',
            'jawaban' => 'Mayoritas besar layanan perizinan (seperti NIB, izin praktik tenaga kesehatan, izin operasional klinik) adalah Rp 0,- (GRATIS). Biaya hanya dikenakan jika terdapat retribusi daerah resmi yang diatur oleh Undang-Undang dan Peraturan Daerah, seperti retribusi Persetujuan Bangunan Gedung (PBG) dan retribusi reklame.',
        ],
        [
            'pertanyaan' => 'Berapa lama standar waktu penerbitan perizinan berusaha berbasis risiko?',
            'jawaban' => 'Untuk tingkat risiko Rendah dan Menengah Rendah, NIB dan Sertifikat Standar otomatis terbit instan dari sistem OSS. Untuk risiko Menengah Tinggi dan Tinggi yang memerlukan verifikasi teknis lapangan oleh dinas terkait, waktu penyelesaian rata-rata adalah 3 sampai 7 hari kerja.',
        ],
        [
            'pertanyaan' => 'Bagaimana cara menyampaikan aduan jika saya mengalami hambatan pelayanan?',
            'jawaban' => 'Masyarakat dapat menyampaikan aduan resmi melalui saluran SP4N-LAPOR! pada tautan lapor.go.id, datang langsung ke meja pengaduan MPP, atau menghubungi petugas konsultasi via WhatsApp resmi di 0812-3456-7890.',
        ],
        [
            'pertanyaan' => 'Fasilitas apa saja yang disediakan bagi calon investor yang ingin menanamkan modal?',
            'jawaban' => 'Pemerintah Kota Parepare menyediakan pendampingan end-to-end, kemudahan fasilitas perizinan satu pintu di MPP, pemetaan geospasial lokasi potensi, serta fasilitas koordinasi lintas instansi teknis untuk mempercepat realisasi investasi.',
        ],
    ],

    // 13. Pengaduan & Konsultasi
    'pengaduan_konsultasi' => [
        'pengaduan' => [
            'judul' => 'Saluran Pengaduan Resmi (SP4N-LAPOR!)',
            'deskripsi' => 'Laporkan ketidaksesuaian pelayanan, indikasi maladministrasi, atau sampaikan saran perbaikan layanan publik secara aman, terpercaya, dan tertelusur secara nasional.',
            'url' => 'https://www.lapor.go.id',
            'cta' => 'Buat Laporan di SP4N-LAPOR!',
        ],
        'konsultasi' => [
            'judul' => 'Konsultasi Cepat via WhatsApp',
            'deskripsi' => 'Butuh kejelasan syarat perizinan atau panduan pengisian dokumen? Hubungi petugas helpdesk konsultasi perizinan kami pada hari dan jam kerja.',
            'nomor' => '+62 812-3456-7890',
            'url' => 'https://wa.me/6281234567890?text=Halo%20Admin%20DPMPTSP%20Kota%20Parepare,%20saya%20ingin%20konsultasi%20layanan',
            'cta' => 'Chat WhatsApp Petugas',
        ],
    ],

    // 14. Survei Kepuasan Masyarakat (SKM) Online
    'skm' => [
        'judul' => 'Survei Kepuasan Masyarakat (SKM) Online',
        'subjudul' => 'Partisipasi Anda Menentukan Kualitas Pelayanan Kami ke Depan',
        'deskripsi' => 'Sebagai wujud akuntabilitas dan komitmen peningkatan mutu pelayanan terpadu, mohon luangkan 2 menit waktu Anda untuk memberikan penilaian objektif atas layanan yang telah Anda terima.',
        'nilai_ikm' => '88.65',
        'predikat' => 'Mutu Pelayanan: A (Sangat Baik)',
        'periode' => 'Semester I – 2025',
        'url' => 'https://pareparekota.go.id/skm',
        'cta' => 'Isi Survei Kepuasan Sekarang',
    ],

    // 15. Instansi Terkait
    'instansi_terkait' => [
        [
            'nama' => 'Pemerintah Kota Parepare',
            'deskripsi' => 'Pemerintah Daerah Kota Parepare',
            'url' => 'https://pareparekota.go.id',
        ],
        [
            'nama' => 'Kementerian Investasi / BKPM',
            'deskripsi' => 'Badan Koordinasi Penanaman Modal Republik Indonesia',
            'url' => 'https://bkpm.go.id',
        ],
        [
            'nama' => 'KemenPANRB',
            'deskripsi' => 'Kementerian Pendayagunaan Aparatur Negara dan Reformasi Birokrasi',
            'url' => 'https://menpan.go.id',
        ],
        [
            'nama' => 'Pemerintah Provinsi Sulawesi Selatan',
            'deskripsi' => 'Pemerintah Daerah Provinsi Sulawesi Selatan',
            'url' => 'https://sulselprov.go.id',
        ],
        [
            'nama' => 'Ombudsman RI',
            'deskripsi' => 'Lembaga Pengawas Pelayanan Publik Republik Indonesia',
            'url' => 'https://ombudsman.go.id',
        ],
    ],
];

