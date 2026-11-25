# Temuan Selama Penulisan Test

Kode aplikasi **tidak diubah** untuk meloloskan test (sesuai issue.md bagian 11). Test yang terkait temuan
ditandai *skipped* dengan nomor temuan, supaya tidak hilang dari pantauan.

| # | Temuan | Dampak | Test terkait | Status |
| :-- | :-- | :-- | :-- | :-- |
| 1 | `GET /berita` mengirim `$articles` hasil `paginate(9)` ke view, tetapi `pages/berita.blade.php` hanya meng-include `sections.berita` (1 berita unggulan + 3 berita terbaru non-unggulan, dengan cadangan dari config). Variabel `$articles` tidak dipakai. | Paginasi tidak berfungsi; berita ke-5 dan seterusnya tidak pernah bisa dibuka dari daftar. | `Publik/BeritaTest::test_paginasi_9_per_halaman` (skip) | Sudah diperbaiki: arsip `/berita` berupa grid 9 per halaman + paginasi; berita contoh config tidak dipakai lagi di arsip dan detail (slug contoh 404, draft 404) |
| 2 | Banyak controller admin membaca field opsional langsung dari `$validated` (`slug`, `urutan`, `penulis`, `published_at`, `warna_marker`, `tipe_file`, `unduh_count`, dll.). Jika request tidak mengirim field itu, terjadi `Undefined index` (HTTP 500). Form HTML asli selalu mengirimnya, jadi baru muncul saat request dibuat manual/API. | Rawan error 500 untuk request tanpa field opsional. Perbaikan: `$validated['x'] ?? default`. | `Admin/PermitTest::test_slug_dan_urutan_boleh_tidak_dikirim_tanpa_error` (skip); payload test lain sengaja meniru form | Sudah diperbaiki: field opsional dibaca dengan `?? null`; tes skip diaktifkan, ditambah skenario field wajib saja |
| 3 | `DownloadController::update()` tidak memberi nilai bawaan untuk `tipe_file`, `ukuran_file`, `file_path` seperti `store()`. Jika dikosongkan, query gagal (`Column cannot be null`, HTTP 500). | Mengosongkan salah satu field itu saat mengubah dokumen menyebabkan error. | `Admin/DownloadTest::test_ubah_dengan_tipe_ukuran_path_kosong_tidak_error` (skip) | Sudah diperbaiki: field kosong mempertahankan nilai lama, `unduh_count` tidak ter-reset |
| 4 | `PetaPotensi.vue` tidak melewati titik tanpa `lat`/`lng`; Leaflet asli akan melempar "Invalid LatLng object". Saat ini aman hanya karena `/api/peta-potensi` menyaring lewat `forMap()`. | Risiko jika data titik dikirim dari sumber lain. | `Frontend/PetaPotensi.spec.js` (skip) | Sudah diperbaiki: computed `validPoints` di PetaPotensi.vue; aset sudah di-build |
| 5 | Section Peta Potensi di beranda dan `/investasi` masih memakai titik contoh dari `config('landing.peta_potensi')` saat database kosong (sudah dilaporkan sebelumnya). | Data dummy tampil di peta. | Belum ada test; menunggu keputusan | Sudah diperbaiki: 3 proyek dummy dihapus, titik kantor (`peta_potensi.kantor`) selalu tampil + proyek database; `Publik/PetaPotensiTest` |

## Perbedaan antara rencana (issue.md) dan kode sebenarnya

Test ditulis mengikuti perilaku kode saat ini:
- **Unduhan:** format file tidak dibatasi, hanya ukuran maksimal 20 MB. Yang diuji: batas ukuran.
- **Berita/Mitra:** gambar sampul/logo berupa **teks path**, bukan upload. Yang diuji: validasi field teks.
- **Login dengan username:** dicari lewat kolom `name` dahulu, lalu awalan email `@pareparekota.go.id`. Keduanya diuji.
- **`CekPersyaratan.vue`:** tidak ada aksi "klik lagi untuk menutup" dan tidak memakai axios (data dari props). Yang diuji: pencarian, filter OPD, pemilihan izin, centang, progres.
- **Dashboard** tidak menampilkan daftar pelanggan buletin. Sudah diperbaiki: `$latestSubscribers` tidak lagi dikirim ke view (angka `total_subscribers` tetap dikirim, tetapi belum ditampilkan).
- **Folder `tests/Feature/Publik`** (bukan `Public`), karena `Public` kata terlarang untuk namespace di PHP 7.

## Temuan Pengujian Data Statis (issue #6, 22 November 2026)

Temuan berikut bukan data statis, jadi tidak masuk tabel hasil di issue.md. Belum ada yang diperbaiki.

| # | Temuan | Dampak |
| :-- | :-- | :-- |
| 6 | Form pencarian di hero beranda mengirim kata kunci ke `/layanan?q=...`, tetapi halaman Layanan tidak membaca parameter `q`. | Pencarian dari hero tidak menyaring apa pun. |
| 7 | Tautan "Kebijakan Privasi" di footer mengarah ke `/faq`. | Tautan menyesatkan karena tidak ada halaman kebijakan privasi. |
| 8 | Form newsletter di footer menampilkan pesan sukses juga saat permintaan gagal, misalnya email tidak valid atau server error. | Pengunjung mengira sudah berlangganan padahal tidak tercatat. |
| 9 | Section Mengapa Parepare hanya menampilkan 5 faktor keunggulan pertama. Faktor ke-6 dan seterusnya dari menu admin tidak tampil. | Data admin hilang tanpa pemberitahuan. |
| 10 | Kategori "Konsultasi" ada di `ServiceApp::KATEGORI`, tetapi tidak punya tombol filter di section Layanan Aplikasi. | Aplikasi berkategori Konsultasi hanya terlihat di filter "Semua". |
| 11 | Beberapa setting ada di database tetapi tidak punya form di menu Settings: `instansi_deskripsi`, `instansi_sosmed`, `instansi_koordinat`, `jalur_cepat_perizinan`, `jalur_cepat_investasi`, `pengaduan_data`, `konsultasi_data`. | Admin tidak bisa mengubah data itu. Sebagian juga tidak dipakai halaman. |
| 12 | Database hasil seeder berisi data contoh: gambar stok Unsplash untuk proyek investasi, berita, galeri, dan thumbnail video; angka capaian simulasi; berita fiktif; video profil dengan YouTube ID contoh `kXh8a_4h5q0`. | Jika seeder dijalankan di production, data contoh tampil ke publik. Perlu keputusan apakah seeder dipakai di production. |
| 13 | Seeder membuat proyek investasi "Mall Pelayanan Publik (MPP) / Kantor DPMPTSP", sementara Peta Potensi juga selalu menambah titik kantor dari config. | Titik kantor bisa tampil dua kali di peta. |
| 14 | Test maklumat di `Admin/SettingTest` (unggah PDF SK Standar Pelayanan) gagal secara acak di lingkungan Windows/XAMPP. Di kode sebelum perbaikan data statis, ketujuh test maklumat gagal. Setelah perbaikan, 2 sampai 3 test masih gagal. | Hasil `php artisan test` tidak pernah 100% hijau di lokal. Belum diselidiki; kemungkinan terkait pemindahan file unggahan di Windows. |
| 15 | Menjalankan PHPUnit menghapus file bawaan yang tercatat di git, yaitu `public/images/aplikasi/*` dan `public/uploads/announcements/sample_pengumuman.svg`. Penyebabnya test hapus data (mis. Layanan Aplikasi) ikut menghapus file gambar yang dipakai factory, misalnya `images/aplikasi/oss-rba.svg`. | Setelah test, file harus dipulihkan dengan `git checkout -- public/images/aplikasi public/uploads/announcements`. Perbaikan: factory/test sebaiknya memakai file salinan sementara. |
| 16 | Form tambah/ubah user di admin tidak punya pilihan role **Editor**, padahal controller dan database menerimanya. Mengubah user Editor lewat form membuat pilihan role kosong (tersimpan sebagai role pertama yang terpilih browser). | User Editor bisa berganti role tanpa disadari saat diedit. |
| 17 | Middleware `role:` menolak akses dengan **redirect ke dashboard + pesan error**, bukan respons 403. Rencana issue #14 menyebut 403. Pemeriksaan kepemilikan data (berita, galeri, dokumen) memakai 403 sungguhan. | Perilaku penolakan menu (redirect) berbeda dari penolakan data (403). |
| 18 | Nama file unggahan Unduhan memakai `time()` + nama asli, sehingga dua unggahan bernama sama dalam satu detik bisa bentrok dan menghasilkan error 500 di Windows. Sudah diperbaiki dengan menambah string acak pada nama file. | Unggahan gagal acak pada nama file yang sama. |
| 19 | Rencana issue #21 menyebut kolom `t_list_ijin.tgl_verifikasii2` (dua huruf i), tetapi kolom sebenarnya `tgl_verifikasi2` (satu i). Kode memakai `tgl_verifikasi2`. | Memakai ejaan di rencana akan membuat query error. |
| 20 | Di database kpp, `t_daftar.kd_verifikasi` juga berisi nilai **8** (sekitar 2.000 baris) dan **100** (1 baris) yang tidak ada di aturan status. Keduanya ditampilkan sebagai "Sedang diproses". Nilai `t_list_ijin.kd_verifikasi2`/`kd_validasi` juga berisi `2`. | Status berkas dengan kode tersebut kurang informatif; perlu penjelasan arti kode dari pemilik data. |
| 21 | Sebagian `t_daftar.kodeijin` tidak punya pasangan di `tmenu.fcode`, sehingga nama izin kosong (ditampilkan "-"). `t_daftar.tgldaftar` bertipe teks berformat `dd/mm/yyyy`, bukan tanggal, dan sebagian tanggal rekomendasi/verifikasi terlihat janggal (mis. tahun 2027). | Nama izin atau tanggal bisa tampil kosong/aneh untuk data tertentu. |
| 22 | Di laptop pengembang, DSN `kpp` (32-bit) menghasilkan error "architecture mismatch" pada PHP 64-bit; DSN `kpp2` yang 64-bit bisa dipakai. Untuk `PDO ODBC`, nama DSN ditulis `odbc:NAMA` (bentuk `odbc:DSN=NAMA` gagal). Dua `no_berkas` ganda ditemukan di `t_master_data` (dipakai yang terbaru). | Salah mengisi DSN membuat Lacak Perizinan menampilkan "layanan tidak tersedia". |
