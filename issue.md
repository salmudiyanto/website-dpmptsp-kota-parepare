# Rencana Perbaikan: Role Editor, Nomor WhatsApp, Data Contoh, dan Dashboard

> Dokumen ini adalah rencana tingkat tinggi. Rencana sebelumnya (perbaikan temuan test) sudah selesai dan tersimpan di riwayat git (commit `7f3d86a`).

## 1. Tujuan

1. Role `editor` bisa memakai menu konten di admin.
2. Semua tautan WhatsApp di portal publik memakai nomor dari menu Settings admin, bukan nomor contoh `6281234567890`.
3. Portal publik tidak lagi menampilkan data contoh (dummy) dari `config/landing.php` saat database kosong.
4. Dashboard admin tidak lagi mengirim data `$latestSubscribers` yang tidak dipakai.

## 2. Aturan Wajib

1. **Kompatibel PHP 7.3** (lihat `rule.md`): tanpa arrow function `fn()`, tanpa typed property, tanpa `match`, tanpa named argument, tanpa operator `?->`. Operator `??` boleh dipakai.
2. **Jangan mengubah struktur database** (tanpa migration baru). Role `editor` sudah ada di kolom `users.role`.
3. **Ikuti gaya tampilan yang sudah ada** (Tailwind, warna, font, dan tombol sesuai `rule.md`).
4. **Setiap perubahan harus disertai test.** Perbarui test lama yang ikut terpengaruh.
5. Kerjakan **satu bagian per commit** (bagian 4, 5, 6, dan 7) agar mudah ditinjau.
6. Jika menemukan hal di luar rencana ini, catat di `tests/TEMUAN.md`, jangan langsung diperbaiki.

## 3. Cara Menjalankan Test

```bash
# Back end (PHPUnit)
docker compose run --rm test

# Front end (Jest)
docker run --rm --user $(id -u):$(id -g) -e HOME=/tmp -v "$PWD":/app -w /app node:18 npm test
```

Setelah mengubah file `.vue` atau `.js` di `resources/js`, build ulang aset dengan `npm run production`.

---

## 4. Role Editor Mendapat Akses Menu Konten

**Masalah:** role `editor` ada di database, form pengguna, dan label role, tetapi tidak punya grup rute. Akun editor hanya bisa membuka dashboard.

**Keputusan:** editor boleh mengelola **Berita, Galeri, Pengumuman, dan FAQ**. Menu lain (Settings, Tentang Kami, Indikator, Mitra, Subscriber, Pengguna, dan menu role lain) tetap tertutup bagi editor. Superadmin tetap bisa membuka semuanya.

**Langkah:**
1. Di `routes/web.php`, pindahkan rute Berita, Galeri, Pengumuman (termasuk rute `toggle`), dan FAQ dari grup `role:superadmin` ke grup baru `role:editor`. Middleware `role` sudah otomatis meloloskan superadmin.
2. Di sidebar `resources/views/layouts/admin.blade.php`, tambahkan penanda untuk editor seperti penanda role lain (`$isPerizinan`, dll.), lalu tampilkan keempat menu tersebut untuk editor.
3. Pastikan warna badge role editor di sidebar tidak jatuh ke warna bawaan. Jika belum ada, tambahkan ke daftar warna badge.

**Test:**
- Editor bisa membuka keempat menu konten.
- Editor ditolak (redirect ke dashboard) saat membuka menu yang bukan haknya, misalnya Settings, Pengguna, Mitra, dan salah satu menu perizinan.
- Superadmin tetap bisa membuka keempat menu.
- Periksa `tests/Feature/Auth/AksesAdminTest.php` dan test menu terkait. Sesuaikan test yang sebelumnya menganggap menu ini khusus superadmin.

---

## 5. Nomor WhatsApp Diambil dari Settings Admin

**Masalah:** nomor contoh `6281234567890` ditulis langsung di beberapa tempat, padahal menu Settings admin sudah punya isian **Nomor WhatsApp Pelayanan** (`instansi_whatsapp`) dan **URL WhatsApp Konsultasi** (`instansi_whatsapp_url`).

Lokasi yang diketahui (cari ulang `6281234567890` dan `081234567890` untuk memastikan tidak ada yang terlewat):
- `resources/views/layouts/app.blade.php` (tombol Helpdesk WA melayang)
- `resources/views/pages/tentang-kami.blade.php`
- `resources/views/pages/investasi.blade.php`
- `resources/views/pages/investasi-detail.blade.php`
- `resources/views/sections/peluang-investasi.blade.php`
- `resources/views/pages/pengaduan.blade.php` (nilai cadangan)
- `resources/js/components/CekPersyaratan.vue`

**Keputusan:** sumber nomor yang sah hanya isian di menu Settings. Nomor asli diisi oleh admin lewat menu tersebut.

**Langkah:**
1. Buat **satu tempat** untuk mengambil nomor WA, misalnya method kecil di model `SiteSetting`. Method ini mengembalikan nomor dalam format internasional (`62xxx`) dan menghasilkan tautan `wa.me` (dengan atau tanpa teks pesan).
2. Ganti semua nomor yang ditulis langsung dengan method tersebut. Teks pesan bawaan di tiap tautan tetap dipertahankan.
3. `CekPersyaratan.vue` tidak bisa membaca Settings secara langsung. Kirim nomor/tautan WA lewat prop dari Blade, seperti data `items` saat ini.
4. Jika nomor di Settings kosong, **sembunyikan** tombol/tautan WA. Jangan tampilkan nomor contoh.
5. Hapus nomor contoh dari nilai cadangan (`config('landing.instansi.whatsapp_url', ...)` dan sejenisnya).
6. Build ulang aset.

**Test:**
- Halaman publik memuat nomor yang diisi di Settings, dan nomor `6281234567890` tidak muncul lagi.
- Nomor berawalan `0` diubah menjadi `62` pada tautan.
- Nomor kosong di Settings: tombol WA tidak tampil dan halaman tetap terbuka tanpa error.
- Jest: `CekPersyaratan.vue` memakai tautan WA dari prop dan menyembunyikan tautan jika prop kosong.

---

## 6. Hapus Data Contoh dari Config saat Database Kosong

**Masalah:** saat database kosong, beberapa bagian portal masih menampilkan data contoh dari `config/landing.php`:

| Lokasi | Data contoh yang dipakai |
| :-- | :-- |
| Route `/alur-perizinan` | `landing.alur_perizinan` |
| Route `/cek-persyaratan` | `landing.persyaratan` |
| Route `/faq` | `landing.faq` |
| Section `angka-kunci` (beranda) | `landing.angka_kunci.items` |
| Section `instansi-terkait` (beranda) | `landing.instansi_terkait` |

**Keputusan:** data hanya diambil dari database. Jika kosong, **section tetap tampil** dengan judulnya dan **pesan kosong yang sopan**, misalnya "Belum ada data alur perizinan." Ini berlaku di beranda dan di halaman tersendiri.

**Langkah:**
1. Di route-route pada tabel, hapus blok "jika kosong, pakai config".
2. Di section terkait, hapus fallback ke config dan tambahkan tampilan pesan kosong. Judul dan teks pengantar section yang memang berasal dari config (bukan data contoh) boleh tetap dipakai.
3. `CekPersyaratan.vue` harus menampilkan pesan kosong jika `items` kosong, bukan panel yang rusak. Komentar tentang "data cadangan config" di komponen ini juga diperbarui.
4. **Jangan hapus key di `config/landing.php`** sebelum memeriksa `database/seeders/DatabaseSeeder.php`. Seeder memakai config tersebut untuk mengisi data awal. Hapus key hanya jika benar-benar tidak dipakai di mana pun.
5. Titik kantor di Peta Potensi (`landing.peta_potensi.kantor`) **tetap dipertahankan**. Ini bukan data contoh.

**Test:**
- Database kosong: `/alur-perizinan`, `/cek-persyaratan`, `/faq`, dan beranda terbuka tanpa error, menampilkan pesan kosong, dan tidak memuat teks data contoh dari config.
- Database berisi data: data dari database tampil seperti biasa.
- Jest: `CekPersyaratan.vue` dengan `items` kosong menampilkan pesan kosong.
- Perbarui test lama yang selama ini mengharapkan data contoh muncul.

---

## 7. Dashboard Tidak Lagi Mengirim `$latestSubscribers`

**Masalah:** `DashboardController` mengambil 5 pelanggan buletin terbaru dan mengirimnya ke view, tetapi view tidak menampilkannya. Ini query yang terbuang.

**Langkah:**
1. Di `app/Http/Controllers/Admin/DashboardController.php`, hapus query `$latestSubscribers` dan hapus variabel itu dari data yang dikirim ke view.
2. Statistik `total_subscribers` **tetap dipertahankan**.
3. Perbarui catatan terkait di `tests/TEMUAN.md` (bagian "Perbedaan antara rencana dan kode").

> Catatan: `total_subscribers` juga belum ditampilkan di view dashboard (hanya dikirim). Itu dibiarkan apa adanya.

**Test:** dashboard tetap terbuka untuk semua role, juga saat sudah ada data pelanggan buletin.

---

## 8. Di Luar Cakupan

- Data contoh di halaman **Tentang Kami** (`config/about.php`). Isinya dianggap konten resmi, bukan data contoh.
- Pengaturan konten statis lain di `config/landing.php` (judul section, teks pengantar, informasi instansi).
- File `db_dpmptsp_parepare.sql` yang dirujuk `docker-compose.yml` tetapi tidak ada di repo.

---

## 9. Kriteria Selesai

- [x] Editor bisa mengelola Berita, Galeri, Pengumuman, dan FAQ, dan ditolak di menu lain.
- [x] Nomor `6281234567890` / `081234567890` tidak ada lagi di kode tampilan. Semua tautan WA memakai Settings.
- [x] Tombol WA tersembunyi jika nomor di Settings kosong.
- [x] Tidak ada data contoh dari config yang tampil saat database kosong. Pesan kosong tampil sebagai gantinya.
- [ ] Seeder tetap berjalan normal (`php artisan migrate:fresh --seed`).
- [x] `$latestSubscribers` tidak lagi dikirim ke dashboard.
- [ ] PHPUnit dan Jest lolos 100%.
- [x] Aset sudah di-build ulang dengan `npm run production`.
- [x] Kode tetap kompatibel PHP 7.3.
