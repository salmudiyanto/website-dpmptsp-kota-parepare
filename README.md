<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/d/total.svg" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/v/stable.svg" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/license.svg" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Menjalankan Test

### Back end (PHPUnit)
Test memakai database terpisah `db_dpmptsp_parepare_test` (dibuat otomatis). Test **menolak berjalan** jika database
tidak berakhiran `_test`, sehingga database utama aman.

```bash
php artisan test                       # semua test back end (pastikan MySQL jalan)
php artisan test --filter=OpdTest      # satu file test
```

### Front end (Jest + Vue Test Utils)
```bash
npm test
```

Catatan temuan bug selama penulisan test: [tests/TEMUAN.md](tests/TEMUAN.md).

## URL tanpa `/public`

Portal dibuka tanpa `/public` di URL. URL lama dengan `/public` dialihkan permanen (301).

**Lokal (XAMPP, Apache):**
- `.htaccess` di root proyek meneruskan semua request ke folder `public`.
- Isi `.env`: `APP_URL=http://localhost/nama-folder` (tanpa garis miring di akhir). Alamat tautan dan aset mengikuti host yang dipakai pengunjung (localhost atau IP lokal); APP_URL hanya menentukan skema https.
- Buka `http://localhost/nama-folder/`, bukan `.../public/`.

**Production (Apache):**
1. Arahkan document root virtual host ke folder `public` proyek, dan aktifkan `AllowOverride All`.
2. `.env`: `APP_URL=https://dpmptsp.pareparekota.go.id` (tanpa garis miring di akhir), `APP_ENV=production`, `APP_DEBUG=false`.
3. Jika di belakang proxy/load balancer yang menangani HTTPS, atur `TrustProxies` (`app/Http/Middleware/TrustProxies.php`).
4. Alihkan `http://` ke `https://` di konfigurasi Apache.
5. Setelah `git pull`: `php artisan config:clear`, `php artisan view:clear`, lalu `php artisan config:cache` jika dipakai.
6. Pastikan `/.env`, `/composer.json`, dan `/vendor/autoload.php` tidak bisa dibuka (harus 404/403).

## Gambar berita dan galeri

Gambar sampul berita dan foto galeri diunggah lewat admin (jpg, jpeg, png, webp, maksimal 2 MB) dan disimpan di
`public/uploads/berita` dan `public/uploads/galeri`. Data lama yang gambarnya masih berupa URL diunduh dan dipindahkan
ke file upload dengan perintah berikut. Lakukan backup database lebih dulu.

```bash
php artisan gambar:migrasi-url --dry-run   # hanya menampilkan rencana
php artisan gambar:migrasi-url             # jalankan; aman diulang
```

Gambar yang gagal diunduh (mati, bukan gambar, atau lebih dari 5 MB) dilewati dan tetap berupa URL; ganti lewat form admin.

## Role Sekretariat

User dengan role **Sekretariat** (dibuat oleh Superadmin di menu Pengguna) dapat:
- mengunggah dokumen perencanaan dan pelaporan (Renja, Renstra, LKPJ, LKjIP, Perjanjian Kinerja, RKA/DPA, lainnya) di menu Unduhan. File wajib PDF, maksimal 10 MB. Dokumen tampil di `/unduhan` pada bagian "Dokumen Perencanaan & Pelaporan";
- menambah Warta Berita dan Galeri Dokumentasi, serta mengubah/menghapus **hanya yang ia buat sendiri**.

Setelah `git pull`, jalankan `php artisan migrate` (menambah role `sekretariat` dan kolom pembuat `user_id` di berita dan galeri).

## Banyak gambar per berita

Satu berita bisa punya sampai 10 gambar (jpg, jpeg, png, webp, maks 2 MB per gambar). Saat menambah berita, unggah gambar sampul
seperti biasa. Gambar tambahan diunggah di halaman **ubah berita**: pilih beberapa file sekaligus, browser mengirimnya satu per satu.
Gambar pertama dalam urutan adalah sampul (beranda dan daftar berita); gambar lain tampil di bawah isi berita.

Setelah `git pull`, jalankan `php artisan migrate` (membuat tabel `news_images` dan memindahkan gambar berita yang sudah ada).

## Master Izin & Syarat

- **Biaya / Retribusi**: pilih "Rp. 0,- (Gratis)" atau input manual (angka rupiah, tampil sebagai `Rp 50.000,-`).
- **Formulir terkait**: diunggah sebagai file PDF, DOC, atau DOCX (maks 5 MB) dan wajib untuk setiap izin. Izin lama yang formulirnya masih berupa URL harus diunggah ulang saat diubah.
- **Singkatan perizinan** (wajib, maks 20 karakter) tampil pada pencarian populer di beranda dan bisa dipakai mencari izin di Cek Persyaratan.

Setelah `git pull`, jalankan `php artisan migrate` (menambah kolom `singkatan` dan `biaya_nominal`).

## Formulir izin otomatis masuk ke Unduhan Formulir

File formulir yang diunggah di **Master Izin & Syarat** otomatis menjadi dokumen "Formulir [Nama Izin]" (kategori Formulir) di menu Unduhan dan halaman `/unduhan`. Satu file dipakai bersama: mengganti file di Master Izin memperbarui dokumen Unduhan, dan menghapus izin menghapus dokumennya. Di menu Unduhan, dokumen otomatis hanya bisa diubah judul, tanggal publikasi, dan statusnya.

Setelah `git pull`, jalankan:

```bash
php artisan migrate
php artisan unduhan:sinkron-formulir --dry-run   # lihat rencana
php artisan unduhan:sinkron-formulir             # buat dokumen untuk izin lama yang sudah punya file formulir (aman diulang)
```

## Lacak Perizinan (data asli lewat ODBC)

Halaman `/lacak-perizinan` membaca database perizinan (SQL Anywhere) lewat **ODBC 64-bit**, hanya dengan query SELECT. Alur status: `t_daftar` → `t_verifikasi_berkas` → `t_master_data` → `t_list_ijin` (aturannya ada di `app/Services/Kpp/StatusPerizinan.php`).

**Prasyarat server**
- Ekstensi PHP `odbc` dan `pdo_odbc` aktif.
- Driver SQL Anywhere 64-bit terpasang, dan **System DSN 64-bit** bernama `kpp` sudah dibuat (Windows: ODBC Data Source Administrator 64-bit).
- Sebaiknya memakai user database khusus baca.

**Pengaturan `.env`**
```
LACAK_ODBC_DSN=kpp
LACAK_ODBC_USER=
LACAK_ODBC_PASSWORD=
LACAK_ODBC_ENCODING=Windows-1252
```
User dan password boleh dikosongkan bila sudah tersimpan di DSN. Untuk mencoba di lokal, isi `LACAK_ODBC_DSN` dengan DSN 64-bit yang tersedia di mesin Anda (mis. `kpp2`). Setelah mengubah `.env` jalankan `php artisan config:clear`. Bila DSN kosong atau gagal tersambung, halaman menampilkan "Layanan pelacakan sedang tidak tersedia" dan detail kesalahannya hanya masuk ke log. Pencarian dibatasi 10 kali per menit per IP (`LACAK_MAKS_PER_MENIT`).

## Video pada Warta Berita

Admin bisa menambahkan **satu video MP4 (maksimal 50 MB)** pada setiap berita, di form tambah dan ubah berita. Video tampil di halaman detail berita setelah isi berita, sebelum foto lainnya. Sampul berita tetap gambar. File disimpan di `public/uploads/berita-video/` (tidak ikut git). Saat video diunggah, admin melihat layar progres (persen, kecepatan, perkiraan sisa waktu).

Setelah `git pull`, jalankan `php artisan migrate`.

**Pengaturan `php.ini` di server (wajib, bawaan XAMPP terlalu kecil)**
```
upload_max_filesize = 55M
post_max_size = 60M
max_execution_time = 300
max_input_time = 300
```
`post_max_size` harus lebih besar dari `upload_max_filesize`. Restart Apache setelah mengubah `php.ini`. Bila terlalu kecil, admin melihat pesan "Ukuran file terlalu besar" saat menyimpan.

## Album Galeri Dokumentasi (foto, video, caption)

Galeri dokumentasi berbentuk **album**: satu album berisi **1–20 foto** dan **0–3 video MP4 (maks. 50 MB per video)**, dengan satu caption (teks biasa, maks. 5.000 karakter). Foto urutan pertama otomatis menjadi sampul. Klik album di beranda atau `/galeri` membuka halaman detail `/galeri/{slug}`.

- Admin: menu **Galeri Dokumentasi**. Buat album dengan foto sampul, lalu tambah foto dan video lain di bagian **Isi Album** pada halaman ubah (langsung tersimpan; upload video menampilkan layar progres).
- File disimpan di `public/uploads/galeri` (foto) dan `public/uploads/galeri-video` (video, tidak ikut git).
- Pengaturan `php.ini` untuk video sama dengan video berita (lihat bagian "Video pada Warta Berita").

Setelah `git pull`, jalankan `php artisan migrate`. Foto galeri lama otomatis menjadi album berisi 1 foto.

## Statistik dan Tindak Lanjut Pengaduan

Halaman `/pengaduan` selain form aduan menampilkan **statistik** (total, **grafik batang** aduan masuk dan per status, jumlah dan persentase per status, rincian jenis pengaduan, filter tahun) dan **tabel tindak lanjut** (paginasi 10 baris, cari, filter status, tombol Detail).

- Data berasal dari tabel **`complaint_follow_ups`** (model `ComplaintFollowUp`), **terpisah** dari tabel `complaints` (aduan dari form website). Tidak ada sinkronisasi otomatis; isinya diisi admin dari semua kanal, online maupun offline.
- Dikelola di menu admin **Tindak Lanjut Pengaduan** (role `pengaduan` dan superadmin): tambah, ubah, hapus satu per satu, atau **Impor CSV**.
- Status: `proses`, `selesai`, `tidak_dapat_ditindaklanjuti`. Status `selesai` wajib punya balasan dan tanggal selesai; `tidak_dapat_ditindaklanjuti` wajib punya alasan pada balasan. Persentase penanganan = jumlah selesai / total.
- Nama lengkap dan isi pengaduan **tampil di halaman publik**; kontak (email/WhatsApp) tidak disimpan di tabel ini.
- **Impor CSV**: unduh template di halaman impor. Kolom: `tanggal_masuk, nama, jenis_izin, jenis_pengaduan, isi_pengaduan, tindak_lanjut, instansi, kanal, tanggal_selesai, status`. Pemisah koma atau titik koma, UTF-8, tanggal `YYYY-MM-DD` atau `DD/MM/YYYY`. Maksimal 1.000 baris dan 2 MB. Satu baris salah membatalkan seluruh impor (tidak ada data tersimpan) dan nomor barisnya ditampilkan. Data ganda tidak dideteksi.
- Setelah deploy jalankan `php artisan migrate`.
