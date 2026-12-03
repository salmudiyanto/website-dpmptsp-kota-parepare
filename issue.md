# Rencana Pengujian: Data Statis di Portal Publik

> Dokumen ini adalah rencana tingkat tinggi. Rencana sebelumnya (role editor, nomor WhatsApp, data contoh, dashboard) sudah selesai dan tersimpan di riwayat git.
>
> Tugas ini **hanya menguji dan mencatat**. Jangan memperbaiki temuan apa pun. Perbaikan akan direncanakan terpisah berdasarkan hasil di bagian 8.

## 1. Tujuan

1. Menemukan semua data statis yang masih tampil di portal publik.
2. Mengelompokkan setiap temuan menjadi **Berat**, **Sedang**, atau **Ringan** berdasarkan urgensi perbaikannya.
3. Mencatat hasilnya di bagian 8 dokumen ini, supaya bisa langsung dipakai untuk menyusun rencana perbaikan.

## 2. Definisi Data Statis

**Data statis** adalah semua teks, angka, gambar, tautan, atau daftar yang tampil di halaman publik tetapi **tidak diambil dari database**, sehingga admin tidak bisa mengubahnya lewat panel admin.

Sumbernya bisa berupa:
- teks, angka, atau tautan yang ditulis langsung di file Blade (`resources/views`);
- data yang ditulis langsung di komponen Vue (`resources/js/components`);
- data dari file config, terutama `config/landing.php` dan `config/about.php`;
- nilai cadangan (fallback) yang tampil saat data database kosong;
- gambar atau file yang ditanam langsung di folder `public` dan tidak bisa diganti dari admin.

**Bukan data statis** (tidak perlu dicatat):
- Label antarmuka umum, misalnya tulisan tombol "Kirim", "Selengkapnya", "Cari", placeholder form, dan pesan validasi.
- Logo dan aset desain (ikon, ilustrasi dekoratif, warna).
- Teks yang sudah berasal dari database, termasuk dari menu Settings admin.

Jika ragu apakah sesuatu termasuk data statis, **catat saja** dan beri keterangan "ragu" di kolom catatan.

## 3. Aturan Wajib

1. **Jangan mengubah kode aplikasi** selama pengujian. Satu-satunya file yang diubah adalah `issue.md` ini.
2. **Jangan mengosongkan database utama** (`db_dpmptsp_parepare`). Gunakan database terpisah untuk uji kondisi kosong (lihat bagian 4).
3. Setiap temuan harus punya **bukti lokasi kode**, yaitu file dan, jika ada, key config atau nama variabel.
4. Satu temuan = satu baris di tabel hasil. Jika data yang sama muncul di beberapa halaman, cukup satu baris dengan semua lokasi disebut.
5. Pengelompokan wajib mengikuti kriteria di bagian 6, bukan selera pribadi.

## 4. Persiapan

1. Pastikan aplikasi berjalan di lokal (`php artisan serve`) dan aset sudah di-build.
2. Siapkan **dua kondisi data**:
   - **Kondisi A, database berisi:** database utama yang sudah di-seed.
   - **Kondisi B, database kosong:** database terpisah (misalnya `db_dpmptsp_parepare_kosong`) yang hanya dimigrasi tanpa seeder. Ubah `DB_DATABASE` di `.env` saat menguji kondisi ini, lalu kembalikan setelah selesai.
3. Pelajari daftar menu di panel admin. Ini penting untuk menilai apakah sebuah data **seharusnya** bisa diatur admin.

## 5. Langkah Pengujian

Kerjakan untuk **setiap halaman** di daftar bagian 5.1.

1. **Telusuri kode.** Buka route dan view halaman tersebut, termasuk section, partial, dan komponen Vue yang dipakainya. Tandai setiap data yang tidak berasal dari database.
2. **Cek di browser, kondisi A.** Buka halaman, lalu cocokkan apa yang tampil dengan hasil penelusuran kode. Coba ubah satu data lewat panel admin, lalu pastikan perubahan itu benar-benar tampil di halaman.
3. **Cek di browser, kondisi B.** Buka halaman yang sama dengan database kosong. Apa pun yang **masih tampil** selain label antarmuka umum hampir pasti data statis atau data cadangan.
4. **Catat** setiap temuan di tabel bagian 8 sesuai kelompoknya.
5. Centang halaman di bagian 5.1 setelah selesai.

### 5.1 Daftar Halaman yang Wajib Diuji

**Bagian umum (tampil di semua halaman)**
- [x] Header dan menu navigasi
- [x] Footer
- [x] Modal pengumuman
- [x] Tombol Helpdesk WhatsApp melayang

**Beranda (`/`), uji bagian hero dan setiap section:**
- [x] Hero (bagian paling atas)
- [x] Jalur Cepat
- [x] Layanan Aplikasi
- [x] Alur Perizinan
- [x] Cek Persyaratan (komponen Vue)
- [x] Unduhan
- [x] Angka Kunci
- [x] Mengapa Parepare
- [x] Peluang Investasi
- [x] Peta Potensi (komponen Vue)
- [x] Video dan Galeri
- [x] Berita
- [x] FAQ
- [x] Pengaduan dan Konsultasi
- [x] Survei Kepuasan Masyarakat (SKM)
- [x] Kontak
- [x] Instansi Terkait

**Halaman tersendiri**
- [x] Tentang Kami (`/tentang-kami`)
- [x] Layanan (`/layanan`)
- [x] Alur Perizinan (`/alur-perizinan`)
- [x] Cek Persyaratan (`/cek-persyaratan`)
- [x] Unduhan (`/unduhan`)
- [x] Investasi (`/investasi`) dan detail investasi (`/investasi/{slug}`)
- [x] Berita (`/berita`) dan detail berita (`/berita/{slug}`)
- [x] FAQ (`/faq`)
- [x] Galeri (`/galeri`)
- [x] Pengaduan (`/pengaduan`)
- [x] Kontak (`/kontak`)

**Endpoint data untuk komponen Vue**
- [x] `/api/persyaratan`
- [x] `/api/peta-potensi`

## 6. Kriteria Pengelompokan

Tentukan kelompok dengan menjawab pertanyaan di bawah **secara berurutan**. Berhenti di kelompok pertama yang cocok.

### Berat: perbaiki segera
Pilih **Berat** jika salah satu ini benar:
- Data bisa **menyesatkan atau merugikan warga** jika salah, misalnya nomor telepon atau WhatsApp, email, alamat kantor, jam layanan, tautan ke aplikasi layanan, persyaratan izin, biaya, atau lama proses.
- Data adalah **data contoh atau palsu** yang tampil ke publik, misalnya nama orang fiktif, angka karangan, berita contoh, tautan `#`, atau tautan mati.
- Halaman **tetap menampilkan data cadangan** saat database kosong, sehingga warga tidak bisa membedakan data asli dan data contoh.
- Data **sudah punya menu admin**, tetapi halaman tidak memakai data dari menu tersebut. Artinya admin mengubah data, tetapi halaman tidak berubah.

### Sedang: perbaiki di tahap berikutnya
Pilih **Sedang** jika tidak masuk Berat, dan salah satu ini benar:
- Data benar, tetapi **cukup sering berubah** dan saat ini hanya bisa diubah oleh programmer, misalnya statistik, daftar mitra atau instansi, video profil, struktur organisasi, nama pejabat, atau daftar layanan.
- Data bersifat **informasi resmi** yang suatu saat perlu diperbarui, misalnya dasar hukum, visi misi, tupoksi, dan fasilitas.

### Ringan: perbaiki jika sempat
Pilih **Ringan** jika tidak masuk dua kelompok di atas, misalnya:
- Judul dan teks pengantar section.
- Teks penjelasan umum yang jarang berubah.
- Hal kosmetik, misalnya tahun hak cipta di footer.

## 7. Format Pencatatan

Setiap baris di tabel hasil berisi:

| Kolom | Isi |
| :-- | :-- |
| No | Nomor urut per kelompok, misalnya B1, S1, R1. |
| Halaman / Bagian | Tempat data tampil, misalnya "Beranda, section Angka Kunci". |
| Data yang Tampil | Contoh singkat datanya, misalnya "Jumlah investor: 1.250". |
| Sumber di Kode | File dan key atau variabel, misalnya `config/landing.php` key `angka_kunci`. |
| Tampil saat DB Kosong? | Ya atau Tidak. |
| Sudah Ada Menu Admin? | Ya (sebut nama menunya) atau Tidak. |
| Alasan Kelompok | Satu kalimat yang merujuk ke kriteria bagian 6. |
| Catatan | Opsional, misalnya "ragu" atau saran singkat. |

---

## 8. Hasil Pengujian

> Diisi oleh pelaksana. Tanggal pengujian: 22 November 2026 · Pelaksana: Claude Code (Claude Opus 5.5)
>
> **Cara uji:** penelusuran kode seluruh halaman di bagian 5.1, lalu semua halaman dibuka di dua server lokal. Server pertama memakai database utama (kondisi A). Server kedua memakai database `db_dpmptsp_parepare_kosong` yang hanya dimigrasi (kondisi B). Database dipilih lewat variabel lingkungan, jadi `.env` tidak pernah diubah. Untuk meniru perubahan dari admin, beberapa setting diisi nilai uji **di database kosong** (bukan database utama), lalu halaman diperiksa ulang. Semua halaman terbuka dengan HTTP 200 di kedua kondisi. Detail berita dan detail investasi wajar 404 di kondisi B karena datanya tidak ada. Database uji sudah dihapus setelah selesai.

### 8.1 Berat

| No | Halaman / Bagian | Data yang Tampil | Sumber di Kode | Tampil saat DB Kosong? | Sudah Ada Menu Admin? | Alasan Kelompok | Catatan |
| :-- | :-- | :-- | :-- | :-- | :-- | :-- | :-- |
| B1 | Footer (semua halaman), section Kontak (beranda, Pengaduan, Kontak) | Alamat "Jl. Veteran No. 28", telepon "(0421) 21102", email, jam layanan "08.00–15.30 WITA" | Teks cadangan di `partials/footer.blade.php`; `config/landing.php` key `instansi` di `sections/kontak.blade.php` | Ya | Ya (Settings: alamat, telepon, email, jam layanan) | Kontak warga tetap tampil dari data cadangan saat Settings kosong. | Saat Settings terisi, nilainya ikut berubah (terbukti uji). |
| B2 | Section Kontak (beranda, Pengaduan, Kontak) | Tautan telepon `tel:042121102` | Ditulis langsung di `sections/kontak.blade.php` | Ya | Ya (Settings: telepon) | Menu admin ada, tetapi tautan tidak ikut berubah. | Uji: telepon diubah ke "(0421) 99999", teks berubah tetapi tautan tetap ke nomor lama. |
| B3 | Tentang Kami (keterangan foto gedung), schema SEO di section Kontak | "Jl. Veteran No. 28, Mallusetasi, Kec. Ujung" dan kode pos 91111 | Ditulis langsung di `pages/tentang-kami.blade.php` dan blok JSON-LD `sections/kontak.blade.php` | Ya | Ya (Settings: alamat) | Alamat kantor tidak ikut Settings. | Uji: alamat diubah, Tentang Kami tetap menampilkan alamat lama. |
| B4 | Section Kontak, Peta Potensi (beranda, Investasi), `/api/peta-potensi` | Koordinat kantor -4.0104, 119.6251 untuk peta, tautan Google Maps, schema SEO, dan pusat peta | Ditulis langsung di `sections/kontak.blade.php` dan `routes/web.php`; `config/landing.php` key `peta_potensi`; nilai bawaan di `PetaPotensi.vue` | Ya | Tidak (setting `instansi_koordinat` ada di database, tetapi tidak ada form dan tidak dipakai) | Lokasi kantor menyesatkan warga jika salah. | Uji: `instansi_koordinat` diubah, peta tidak berubah. Database seeder juga berisi proyek "Mall Pelayanan Publik (MPP) / Kantor DPMPTSP", sehingga titik kantor bisa muncul dua kali. |
| B5 | Header (tombol Portal Izin), footer kolom Perizinan dan Investasi & Info, halaman Pengaduan | Tautan OSS, La-SIAP Online, SIMBG, SP4N-LAPOR!, SKM | Ditulis langsung di `partials/header.blade.php`, `partials/footer.blade.php`, `pages/pengaduan.blade.php` | Ya | Ya (Layanan Aplikasi untuk OSS, La-SIAP, SIMBG, LAPOR; Settings SKM untuk URL survei) | Tautan aplikasi layanan tidak ikut menu admin. | |
| B6 | Beranda, section Angka Kunci | Badge "Tahun 2025 (Data Simulasi Kinerja)" | `config/landing.php` key `angka_kunci.periode` | Ya | Tidak | Data contoh tampil ke publik dengan kata "Simulasi". | Tampil di kondisi A dan B. |
| B7 | Beranda, section SKM | Nilai IKM 88.65, predikat "A (Sangat Baik)", periode "Semester I – 2025", label "Sangat Baik (Kategori A)" | `config/landing.php` key `skm` dipakai per isian yang kosong; label kategori ditulis langsung di `sections/skm.blade.php` | Ya | Ya (Settings: SKM) | Data cadangan tampil saat kosong, dan label kategori tidak ikut nilai dari admin. | Uji: nilai IKM diisi 55.10, label tetap "Sangat Baik (Kategori A)", predikat dan periode tetap dari config. |
| B8 | Beranda, section Jalur Cepat | Judul, deskripsi, tautan cepat (termasuk oss.go.id), dan tombol dua kartu | `config/landing.php` key `jalur_cepat` | Ya | Tidak (key `jalur_cepat_*` ada di database tanpa form) | Data cadangan tampil saat database kosong. | |
| B9 | Beranda, section Pengaduan & Konsultasi | Judul, deskripsi, tautan SP4N-LAPOR!, teks tombol | `config/landing.php` key `pengaduan_konsultasi` | Ya | Tidak (key `pengaduan_data` dan `konsultasi_data` ada di database tanpa form) | Data cadangan tampil saat database kosong. | Tombol WhatsApp sudah benar, disembunyikan saat nomor kosong. |
| B10 | Tentang Kami (seluruh bagian) | Latar belakang, dasar hukum, visi misi, tupoksi, pejabat lengkap dengan NIP, staf, fasilitas, prestasi (mis. "Capaian Realisasi Investasi Melampaui Target Daerah (132%)"), angka "2016", "120+", "24 Instansi" | `config/about.php` lewat `SiteSetting::getAboutData()`; nilai bawaan ditulis langsung di `pages/tentang-kami.blade.php` | Ya | Ya (Tentang Kami) | Data cadangan tampil saat database kosong. | Ragu: nama pejabat, NIP, dan prestasi perlu dicek keasliannya. Semua foto pejabat masih avatar contoh. |
| B11 | Detail Berita (`/berita/{slug}`) | Dua paragraf isi yang sama di semua berita; penulis selalu "Humas DPMPTSP"; ringkasan cadangan | Ditulis langsung di `pages/berita-detail.blade.php` | Tidak (halaman 404) | Ya (Berita: kolom isi dan penulis) | Isi artikel dari admin tidak ditampilkan dan diganti teks contoh. | Paling berdampak: warga tidak pernah melihat isi berita yang asli. |
| B12 | Detail Investasi (`/investasi/{slug}`) | Paragraf "Proyek ini dirancang guna mengoptimalkan konektivitas…" yang sama di semua proyek; "Skema Kerjasama: KPBU / Investasi Langsung"; tombol "Unduh Prospektus (PDF)" mengarah ke `#` | Ditulis langsung di `pages/investasi-detail.blade.php` | Tidak (halaman 404) | Ya (Peluang Investasi punya kolom deskripsi lengkap, skema kerja sama, dan file prospektus) | Data contoh dan tautan `#`, padahal kolom admin tersedia. | |
| B13 | Beranda, hero | Judul "Melayani Perizinan, Mendorong Investasi, Membangun Parepare"; subjudul cadangan; badge hero tidak tampil | `welcome.blade.php` | Ya | Ya (Settings: Hero) | Isian admin diabaikan. | Judul dari Settings diganti teks tetap jika isinya kosong **atau sama dengan nilai bawaan seeder**. Uji: badge hero diisi, tidak muncul di halaman. |
| B14 | Halaman Alur Perizinan | Tabel standar waktu OSS RBA: "Instan (< 15 Menit)", "3 – 5 Hari Kerja", "5 – 14 Hari Kerja" | Ditulis langsung di `pages/alur-perizinan.blade.php` | Ya | Tidak | Lama proses menyesatkan warga jika salah. | |
| B15 | Halaman Pengaduan dan Kontak | "Standar Respons Pelayanan: Maks. 1 x 24 Jam Kerja" | Ditulis langsung di `pages/pengaduan.blade.php` | Ya | Tidak | Janji waktu layanan menyesatkan warga jika salah. | |
| B16 | Beranda dan halaman Alur Perizinan | Subjudul "Panduan 5 langkah mudah…" | Ditulis langsung di `sections/alur-perizinan.blade.php` | Ya | Ya (Alur Perizinan) | Jumlah langkah diatur admin, tetapi angka "5" tetap. | Di kondisi B tertulis "5 langkah" padahal datanya kosong. |

### 8.2 Sedang

| No | Halaman / Bagian | Data yang Tampil | Sumber di Kode | Tampil saat DB Kosong? | Sudah Ada Menu Admin? | Alasan Kelompok | Catatan |
| :-- | :-- | :-- | :-- | :-- | :-- | :-- | :-- |
| S1 | Footer (semua halaman) | Tautan Instagram, Facebook, YouTube | Ditulis langsung di `partials/footer.blade.php` | Ya | Tidak (setting `instansi_sosmed` ada di database tanpa form dan tidak dipakai) | Bisa berubah, tetapi hanya bisa diubah programmer. | Uji: `instansi_sosmed` diubah, footer tetap memakai tautan lama. |
| S2 | Beranda, hero | Tombol pencarian populer: SIP Dokter, PBG Bangunan, Izin Reklame, Izin Klinik | Ditulis langsung di `welcome.blade.php` | Ya | Tidak | Daftar layanan bisa berubah dan hanya bisa diubah programmer. | Tombol tetap tampil walau jenis izin itu tidak ada di database. |
| S3 | Halaman Cek Persyaratan | Tips validasi berkas, termasuk "ukuran maksimal 2 MB per file" | Ditulis langsung di `pages/cek-persyaratan.blade.php` | Ya | Tidak | Informasi prosedur resmi yang suatu saat perlu diperbarui. | Ragu: bisa jadi Berat jika batas 2 MB tidak sesuai aturan yang berlaku. |
| S4 | Halaman Investasi | Paragraf "Fasilitas Insentif & Kepastian Berusaha" tentang keringanan pajak dan retribusi | Ditulis langsung di `pages/investasi.blade.php` | Ya | Tidak | Informasi kebijakan resmi yang perlu diperbarui. | |
| S5 | Halaman Pengaduan dan Kontak | Alur tindak lanjut pengaduan 3 langkah dan penjelasan SP4N-LAPOR! | Ditulis langsung di `pages/pengaduan.blade.php` | Ya | Tidak | Informasi prosedur resmi. | |
| S6 | Beranda dan Investasi, section Mengapa Parepare | Badge, judul, dan subjudul berisi klaim "ekosistem 5 pelabuhan" dan "IPRO" | `config/landing.php` key `mengapa_parepare` | Ya | Tidak | Informasi resmi yang berisi klaim faktual. | |

### 8.3 Ringan

| No | Halaman / Bagian | Data yang Tampil | Sumber di Kode | Tampil saat DB Kosong? | Sudah Ada Menu Admin? | Alasan Kelompok | Catatan |
| :-- | :-- | :-- | :-- | :-- | :-- | :-- | :-- |
| R1 | Semua section beranda dan semua halaman | Badge, judul, dan subjudul section serta header halaman | Atribut `x-section-header` dan `x-page-header` di tiap view | Ya | Tidak | Judul dan teks pengantar section. | |
| R2 | Semua halaman (tag `<head>`) | Judul tab, meta description, dan keywords (mis. halaman Investasi menyebut "BACUKIKI" dan "Mattirotasi") | `layouts/app.blade.php` dan `@section('title')`/`meta_description` di tiap halaman | Ya | Tidak | Teks umum yang jarang berubah. | Tidak terlihat di halaman, tetapi terbaca mesin pencari. |
| R3 | Beranda, hero | Empat kartu fitur: Cepat & Mudah, Transparan, Terintegrasi, Dukung Investasi | Ditulis langsung di `welcome.blade.php` | Ya | Tidak | Teks penjelasan umum. | |
| R4 | Preloader dan footer | Tagline "Melayani • Transparan • Terintegrasi", deskripsi instansi di footer, teks ajakan newsletter | `layouts/app.blade.php`, `partials/footer.blade.php` | Ya | Tidak (setting `instansi_deskripsi` ada di database tanpa form dan tidak dipakai) | Teks penjelasan umum. | Uji: `instansi_deskripsi` diubah, footer tidak berubah. |
| R5 | Beberapa section | Label kecil "Terverifikasi Sistem Pelayanan" (Angka Kunci), "• Kepastian Investasi" (kartu faktor ke-5), "Saluran Aspirasi Resmi Nasional", "Bantuan Cepat Hari Kerja", keterangan peta "Mall Pelayanan Publik Parepare" | Ditulis langsung di section terkait | Sebagian (yang di Angka Kunci dan Mengapa Parepare hanya tampil jika ada data) | Tidak | Hal kosmetik dan label pendek. | Label "Terverifikasi Sistem Pelayanan" menempel di semua angka, termasuk angka hasil seeder. |
| R6 | Beranda dan Layanan, section Layanan Aplikasi | Tombol filter kategori: Semua, Perizinan, Investasi, Pengaduan | Ditulis langsung di `sections/layanan-aplikasi.blade.php` | Tidak (disembunyikan saat kosong) | Tidak (daftar kategori ada di kode model) | Hal kosmetik. | Kategori "Konsultasi" dari model tidak punya tombol filter. Dicatat juga di `tests/TEMUAN.md`. |

### 8.4 Ringkasan

| Kelompok | Jumlah Temuan |
| :-- | :-- |
| Berat | 16 |
| Sedang | 6 |
| Ringan | 6 |

**Catatan pelaksana:**
- Bagian yang sudah bersih dari data statis: Layanan Aplikasi, Unduhan dan Regulasi, Angka Kunci (nilai), Peluang Investasi, Video dan Galeri, Berita (daftar), FAQ, Instansi Terkait, Modal Pengumuman, tombol WhatsApp melayang, komponen Cek Persyaratan, dan endpoint `/api/persyaratan`.
- Database hasil seeder juga berisi banyak data contoh, misalnya gambar stok Unsplash dan angka simulasi. Data itu berasal dari database, jadi tidak dihitung sebagai data statis. Rinciannya ada di `tests/TEMUAN.md`.

---

## 9. Di Luar Cakupan

- Halaman panel admin (`/admin/...`).
- Perbaikan temuan. Tugas ini hanya menguji dan mengelompokkan.
- Masalah lain yang bukan data statis, misalnya bug tampilan atau error. Jika menemukannya, catat singkat di `tests/TEMUAN.md`.

## 10. Kriteria Selesai

- [x] Semua halaman di bagian 5.1 sudah dicentang.
- [x] Setiap halaman sudah diuji dalam kondisi database berisi dan kosong.
- [x] Setiap temuan punya sumber di kode dan alasan kelompok.
- [x] Tabel ringkasan di bagian 8.4 sudah diisi.
- [x] `.env` sudah dikembalikan ke database utama.
- [x] Tidak ada perubahan kode aplikasi selain `issue.md`.

---

## 11. Status Perbaikan

> Dikerjakan 22 November 2026. Atas keputusan pemilik proyek, **S4, S6, R1, R2, dan R3 tidak diperbaiki**. Untuk R5, tindakannya hanya menghapus label "Terverifikasi Sistem Pelayanan" dan "• Kepastian Investasi".
>
> Prinsip perbaikan: halaman publik hanya menampilkan data dari database. Data yang sebelumnya ditulis langsung kini bisa diatur di admin, dan bagian yang kosong disembunyikan atau menampilkan pesan kosong.

| No | Status | Tindakan |
| :-- | :-- | :-- |
| B1 | Selesai | Footer dan section Kontak hanya memakai Settings. Isian kosong disembunyikan, dan section Kontak menampilkan "Belum ada data kontak." |
| B2 | Selesai | Tautan `tel:` dibuat dari nomor telepon di Settings. |
| B3 | Selesai | Keterangan foto gedung di Tentang Kami dan schema SEO memakai alamat dari Settings. |
| B4 | Selesai | Koordinat kantor diambil dari Settings (isian baru Latitude/Longitude). Peta kantor, Google Maps, schema, titik kantor Peta Potensi, pusat peta, dan `/api/peta-potensi` ikut berubah. Tanpa koordinat, peta kantor diganti pesan. |
| B5 | Selesai | Tombol Portal Izin di header dan tautan Perizinan/Pengaduan di footer diambil dari menu Layanan Aplikasi. Tautan SKM dari Settings SKM. Tautan SP4N-LAPOR! di halaman Pengaduan dari Settings Pengaduan. |
| B6 | Selesai | Badge periode Angka Kunci memakai isian baru "Label Periode Angka Capaian" dan tersembunyi jika kosong. |
| B7 | Selesai | SKM tanpa cadangan config. Label kategori dihitung otomatis dari nilai IKM (PermenPAN-RB No. 14 Tahun 2017). Form SKM ditambah judul, deskripsi, dan teks tombol. |
| B8 | Selesai | Jalur Cepat tanpa cadangan config. Form admin baru untuk kedua kartu. Section tersembunyi jika kosong. |
| B9 | Selesai | Pengaduan & Konsultasi tanpa cadangan config. Form admin baru, termasuk teks pesan awal WhatsApp. |
| B10 | Selesai | Tentang Kami tanpa cadangan `config/about.php`. Setiap bagian menampilkan pesan kosong jika belum diisi. Nilai bawaan "2016", "120+", "24 Instansi" dihapus dari halaman dan form admin. **Keaslian nama pejabat, NIP, dan prestasi tetap perlu dicek oleh dinas.** |
| B11 | Selesai | Detail berita menampilkan isi dan penulis dari database. Isi HTML disaring (hanya tag format dasar, tanpa skrip dan atribut event). |
| B12 | Selesai | Detail investasi memakai deskripsi lengkap, skema kerja sama, dan file prospektus dari database. Form admin ditambah isian file prospektus. Tombol prospektus tersembunyi jika kosong. |
| B13 | Selesai | Hero memakai judul dari Settings apa adanya (termasuk badge). Baris terakhir judul diberi aksen. Judul kosong memakai Tagline Utama. Isian judul di admin diubah menjadi textarea. |
| B14 | Selesai | Tabel standar waktu OSS RBA diatur dari Settings (grup Informasi Perizinan). |
| B15 | Selesai | Standar respons pengaduan diatur dari Settings (grup Pengaduan & Konsultasi). |
| B16 | Selesai | Subjudul Alur Perizinan menghitung jumlah langkah dari database. |
| S1 | Selesai | Ikon media sosial memakai isian baru URL Instagram/Facebook/YouTube dan hanya tampil jika diisi. |
| S2 | Selesai | Tombol pencarian populer di hero diambil dari 4 jenis izin aktif. |
| S3 | Selesai | Tips berkas diatur dari Settings (grup Informasi Perizinan). |
| S4 | Tidak dikerjakan | Dikecualikan pemilik proyek. |
| S5 | Selesai | Alur tindak lanjut pengaduan dan keterangan SP4N-LAPOR! diatur dari Settings. |
| S6 | Tidak dikerjakan | Dikecualikan pemilik proyek. |
| R1, R2, R3 | Tidak dikerjakan | Dikecualikan pemilik proyek. |
| R4 | Selesai | Moto layar pembuka, deskripsi footer, dan teks ajakan newsletter diatur dari Settings. |
| R5 | Selesai | Label "Terverifikasi Sistem Pelayanan" dan "• Kepastian Investasi" dihapus. Label lain di R5 tidak diubah. |
| R6 | Selesai | Tombol filter Layanan Aplikasi dibuat dari kategori yang dipakai data, sehingga "Konsultasi" ikut muncul. |

**Catatan penerapan:**
- Isi awal untuk setting baru (moto, newsletter, standar risiko, tips berkas, halaman pengaduan) ada di `database/seeders/PengaturanKontenSeeder.php`. Seeder ini hanya membuat key yang belum ada, jadi aman dijalankan di server: `php artisan db:seed --class=PengaturanKontenSeeder`.
- Isi awal B14 dan B15 masih memakai teks lama (mis. "Maks. 1 x 24 Jam Kerja"). Dinas perlu memastikan nilainya benar lewat menu Settings.
- Setelah deploy, periksa atau isi isian baru di Settings: koordinat kantor, URL media sosial, label periode Angka Capaian, dan teks pesan WhatsApp konsultasi.
- Test baru: `tests/Feature/Publik/DataStatisTest.php`, tambahan di `tests/Feature/Admin/SettingTest.php`, `tests/Feature/Publik/PetaPotensiTest.php`, dan `tests/Frontend/PetaPotensi.spec.js`.
