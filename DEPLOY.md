# Panduan Deploy ke Server XAMPP (Windows Server 2012)

Target: aplikasi diakses di `https://alamat.go.id/website/` (tanpa `/public`).
Caranya memakai **Alias Apache** yang menunjuk langsung ke folder `public/`, sehingga file `.env`, `app/`, dan `vendor/` tidak bisa diakses dari web.

Docker hanya dipakai di komputer lokal. Di server, aplikasi berjalan di XAMPP biasa.

## 0. Prasyarat di server

| Kebutuhan | Keterangan |
| :-- | :-- |
| XAMPP PHP 7.4 | Versi yang sama dengan Docker lokal (PHP ^7.3 sesuai composer.json) |
| Visual C++ 2017 Redistributable (x64) | Wajib untuk PHP 7.4 di Windows. Di Windows Server 2012 mungkin perlu update **KB2999226** terlebih dahulu |
| Composer 2.2.x | Versi 2.3 ke atas menolak PHP 7.x. Unduh `composer-setup` versi 2.2 LTS |
| Git for Windows | Opsional. Tanpa Git, salin kode lewat zip (lihat langkah 1) |

Node.js **tidak diperlukan**: JS dan CSS hasil build sudah ada di repo (`public/js/app.js`, `public/css/app.css`).

## 1. Siapkan kode

Letakkan aplikasi **di luar `htdocs`**, misalnya `C:\apps\website-parepare`, agar tidak pernah terbuka lewat web.

Dengan Git:
```bat
cd C:\apps
git clone https://github.com/salmudiyanto/website-dpmptsp-kota-parepare.git website-parepare
cd website-parepare
git checkout main
```

Tanpa Git: jalankan di komputer lokal, lalu salin hasilnya ke server lewat Remote Desktop.
```bash
git archive --format=zip -o website-parepare.zip main
```
Ekstrak zip itu ke `C:\apps\website-parepare`.

Pasang dependency (tanpa paket pengembangan):
```bat
cd C:\apps\website-parepare
C:\xampp\php\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install --no-dev --optimize-autoloader
```
Jika `composer` sudah ada di PATH, cukup `composer install --no-dev --optimize-autoloader`. Pastikan Composer memakai PHP XAMPP, bukan PHP lain.

## 2. Ekstensi dan batas upload PHP

Edit `C:\xampp\php\php.ini`:
```ini
extension=pdo_mysql
extension=mbstring
extension=fileinfo
extension=openssl
extension=zip
upload_max_filesize=20M
post_max_size=25M
```
Batas 20 MB dibutuhkan menu Unduhan. Hapus tanda `;` di depan baris yang sudah ada.

## 3. Database

1. Di **komputer lokal**, ekspor database yang sudah berisi data terbaru:
   ```bash
   docker compose exec db mysqldump -uroot -proot db_dpmptsp_parepare > db_dpmptsp_parepare.sql
   ```
2. Salin `db_dpmptsp_parepare.sql` ke server (copy-paste lewat Remote Desktop).
3. Di server buka `http://localhost/phpmyadmin`:
   - Buat database `db_dpmptsp_parepare` (collation `utf8mb4_unicode_ci`).
   - **Buat user khusus** (bukan `root`) dengan hak penuh hanya pada database tersebut, dengan password kuat.
   - Pilih database lalu **Import** file SQL.
4. Jangan jalankan `php artisan db:seed` di server: seeder menanam data contoh.

## 4. File `.env`

```bat
cd C:\apps\website-parepare
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
```
Edit `.env`:
```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alamat.go.id/website

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_dpmptsp_parepare
DB_USERNAME=<user khusus dari langkah 3>
DB_PASSWORD=<password user itu>
```
`APP_URL` harus memuat `/website`. `APP_DEBUG=false` wajib di produksi agar pesan error tidak membocorkan isi kode.

Lalu jalankan migrasi (aman diulang; hanya menjalankan yang belum ada):
```bat
C:\xampp\php\php.exe artisan migrate --force
```

## 5. Berkas unggahan

Salin dari komputer lokal ke server (isinya tidak ada di git):
- `public/uploads/` (pengumuman, unduhan, maklumat, logo mitra)
- `public/images/aplikasi/` (logo aplikasi layanan)

Tanpa ini, tautan gambar dan dokumen di database akan menuju file yang tidak ada.

## 6. Konfigurasi Apache: Alias `/website`

Buka `C:\xampp\apache\conf\extra\httpd-xampp.conf` (atau `httpd.conf`) dan tambahkan di bagian bawah:
```apache
Alias /website "C:/apps/website-parepare/public"

<Directory "C:/apps/website-parepare/public">
    AllowOverride All
    Options -Indexes +FollowSymLinks
    Require all granted
</Directory>
```
Pastikan `LoadModule rewrite_module modules/mod_rewrite.so` aktif (tanpa `#`) di `httpd.conf`. Restart Apache dari XAMPP Control Panel.

Uji `https://alamat.go.id/website/`. Jika beranda terbuka tetapi halaman lain (`/website/layanan`, `/website/admin/login`) menghasilkan 404, buka `public/.htaccess` di server dan tambahkan satu baris di bawah `RewriteEngine On`:
```apache
RewriteBase /website/
```

## 7. Izin folder

Pada Windows biasanya tidak perlu diatur. Jika upload atau log gagal, beri hak **Modify** untuk user yang menjalankan Apache pada folder:
`storage`, `bootstrap\cache`, `public\uploads`, `public\images\aplikasi`.

## 8. Cache produksi

```bat
C:\xampp\php\php.exe artisan config:cache
C:\xampp\php\php.exe artisan route:cache
C:\xampp\php\php.exe artisan view:cache
```

## 9. Pemeriksaan setelah deploy

- [ ] `/website/` tampil dengan gambar, CSS, dan JS (tidak ada 404 di tab Network browser).
- [ ] Tautan menu dan tombol (termasuk "Lihat Katalog" pada popup Peta Potensi) tetap berada di bawah `/website/`.
- [ ] `/website/admin/login` bisa masuk, lalu coba unggah satu logo mitra dan satu dokumen Unduhan.
- [ ] `/website/.env` dan `/website/composer.json` menghasilkan **404** (bukan isi file).
- [ ] Ganti password semua akun admin bawaan jika masih sama dengan data pengembangan.

## 10. Update berikutnya

Simpan sebagai `C:\apps\update.bat`:
```bat
cd C:\apps\website-parepare
git pull origin main
C:\xampp\php\php.exe C:\ProgramData\ComposerSetup\bin\composer.phar install --no-dev --optimize-autoloader
C:\xampp\php\php.exe artisan migrate --force
C:\xampp\php\php.exe artisan config:cache
C:\xampp\php\php.exe artisan route:cache
C:\xampp\php\php.exe artisan view:cache
```
Backup database (Export di phpMyAdmin) dan folder `public\uploads` sebelum menjalankan update yang berisi migration baru.

## Masalah umum

| Gejala | Penyebab / solusi |
| :-- | :-- |
| Halaman putih atau error 500 | Lihat `storage\logs\laravel.log`. Sering karena `.env` belum benar atau folder `storage` tidak bisa ditulis |
| Perubahan `.env` tidak berpengaruh | Jalankan `artisan config:clear`, lalu `config:cache` lagi |
| Perubahan tampilan tidak muncul | Jalankan `artisan view:clear` |
| CSS/JS tidak termuat (404) | `APP_URL` belum memuat `/website`, atau Alias belum benar |
| Upload dokumen gagal | `upload_max_filesize` / `post_max_size` di php.ini belum diubah, atau Apache belum direstart |
| Login admin terus kembali ke halaman login | Jam server tidak sinkron, atau `APP_URL` memakai `http` sementara situs diakses lewat `https` |
