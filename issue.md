# Rencana Perubahan: Album Galeri Dokumentasi (Foto, Video, Caption, Halaman Detail)

> Dokumen ini adalah rencana tingkat tinggi. Rencana sebelumnya (video pada warta berita) tersimpan di riwayat git.

## 1. Tujuan

1. Galeri dokumentasi berubah dari **satu foto per item** menjadi **album**: satu album (mis. satu kegiatan) berisi beberapa foto dan video.
2. Video **diunggah sebagai file MP4**, bukan link.
3. Setiap album punya **caption** (cerita atau keterangan kegiatan).
4. Ada **halaman detail album** baru. Saat album di grid galeri diklik, pengunjung dibawa ke halaman ini, bukan lightbox.

## 2. Kondisi Saat Ini

- Tabel `galleries` (model `App\Models\Gallery`): satu baris = satu foto, dengan kolom `judul`, `kategori`, `gambar`, `tanggal_kegiatan`, `urutan`, `is_active`, `user_id`. Saat ini ada 3 data di database.
- Admin: `App\Http\Controllers\Admin\GalleryController` dan view `resources/views/admin/galleries/` (index dan form). Hak akses: role editor, sekretariat (hanya milik sendiri), dan superadmin (lihat `routes/web.php`).
- Publik:
  - Section `resources/views/sections/video-galeri.blade.php` dipakai di beranda (`/home`) dan halaman `/galeri`. Section ini menampilkan video profil YouTube (dari Settings) dan grid foto galeri. Klik foto membuka **lightbox**.
  - Halaman `resources/views/pages/galeri.blade.php` (route `galeri`) hanya meng-include section tersebut.
- Fitur serupa yang **bisa dijadikan contoh**:
  - Berita punya banyak foto (`news_images`, `NewsImageController`). Foto pertama menjadi sampul. Ada pengelola foto di halaman ubah (unggah banyak, atur urutan, hapus).
  - Berita punya video MP4 dengan **layar progres upload** (`resources/views/admin/news/form.blade.php`). Penanganan file terlalu besar ada di `app/Exceptions/Handler.php`.
  - Helper file: `App\Support\GambarUnggah` (`simpan`, `simpanBerkas`, `hapus`).
- Perintah `php artisan` `MigrasiGambarUrl` (`app/Console/Commands/MigrasiGambarUrl.php`) juga membaca kolom `galleries.gambar`.

## 3. Keputusan yang Sudah Disepakati

| Hal | Keputusan |
| :-- | :-- |
| Struktur | **Satu item galeri = satu album** berisi foto dan video |
| Sumber video | **Upload file MP4**, maksimal **50 MB** per video |
| Batas isi album | Maksimal **20 foto** dan **3 video** per album |
| Sampul album | **Foto urutan pertama** otomatis menjadi sampul. Album **wajib punya minimal 1 foto** |
| Caption | **Satu caption per album** (foto/video tidak punya keterangan sendiri) |
| Klik di grid galeri | **Langsung ke halaman detail album**. Lightbox di grid dihapus |
| Video profil YouTube di Settings | **Tidak berubah** (tetap seperti sekarang) |

## 4. Keputusan Teknis (ditetapkan dalam rencana ini)

| Hal | Keputusan |
| :-- | :-- |
| Alamat halaman detail | `/galeri/{slug}`, slug dibuat otomatis dari judul dan harus unik |
| Format caption | **Teks biasa** (textarea), paragraf dipisah baris kosong, maksimal 5.000 karakter. Ditampilkan dengan escape (bukan HTML) |
| Penyimpanan media | Tabel baru untuk isi album (foto dan video), kolom `galleries.gambar` tetap dipakai sebagai salinan path sampul (pola yang sama dengan berita) |
| Folder file | Foto: `public/uploads/galeri`. Video: `public/uploads/galeri-video` |
| Data lama | Setiap foto galeri yang sudah ada otomatis menjadi **album berisi 1 foto** |
| Daftar album di `/galeri` | **12 album per halaman** (pagination Laravel) |
| Album nonaktif | Tidak tampil di grid; halaman detailnya **404** |

Jika pelaksana menemukan alasan kuat untuk menyimpang dari tabel ini, catat di `tests/TEMUAN.md` dan konfirmasi ke pemilik proyek terlebih dahulu.

## 5. Aturan Wajib

1. **Kompatibel PHP 7.3 dan Laravel 8** (lihat `rule.md`): tanpa arrow function `fn()`, typed property, `match`, named argument, atau `?->`.
2. Halaman publik memakai **Blade (SSR)** untuk SEO, sesuai `rule.md`: semantic HTML, meta description, Open Graph (gambar = sampul album), dan JSON-LD.
3. **Ikuti pola yang sudah ada** di fitur berita (pengelola foto, video dengan layar progres, helper `GambarUnggah`). Jangan membuat cara baru bila pola lama bisa dipakai.
4. Batas 20 foto dan 3 video dicek **di server**, bukan hanya di form.
5. File diberi **nama acak** buatan sistem. File **wajib dihapus** dari server saat media dihapus, diganti, atau albumnya dihapus.
6. Data lama **tidak boleh hilang**: 3 foto galeri yang ada harus tetap tampil sebagai album setelah migrasi.
7. Tidak menambah package composer atau npm baru.
8. **Setiap perubahan disertai test.** Test hanya boleh dijalankan pada database berakhiran `_test`, dan **cadangkan folder `public/uploads` sebelum menjalankan test**. Pernah terjadi file unggahan asli terhapus oleh test.
9. Kerjakan **satu bagian per commit** (bagian 6 sampai 11) agar mudah ditinjau.
10. Masalah di luar rencana ini dicatat di `tests/TEMUAN.md`, jangan langsung diperbaiki.

## 6. Struktur Data dan Migrasi Data Lama

**Langkah:**
1. Tambahkan ke tabel `galleries`:
   - `slug` (unik): alamat halaman detail;
   - `caption` (teks, boleh kosong).
2. Buat tabel baru untuk isi album (mis. `gallery_media`, model `GalleryMedia`) dengan isi kurang lebih: album pemilik (relasi ke `galleries`, ikut terhapus bila album dihapus), jenis (`foto` atau `video`), path file, dan urutan.
3. Di migration, untuk setiap baris `galleries` yang sudah ada:
   - buat slug dari judul (pastikan unik, mis. tambahkan angka di belakang bila sama);
   - salin `gambar` menjadi media **foto urutan 1**.
4. Di model `Gallery`: tambahkan relasi ke isi album (foto dan video terpisah, masing-masing terurut), konstanta batas (`MAKS_FOTO = 20`, `MAKS_VIDEO = 3`), dan method untuk menyalin foto pertama ke kolom `gambar` (sampul), seperti `rapikanDanSinkronkanSampul()` di `NewsArticle`.
5. Pastikan perintah `MigrasiGambarUrl` tetap berjalan (kolom `gambar` masih ada). Bila perlu, sesuaikan agar juga memperbarui media foto yang terkait.

**Test:**
- Migration berjalan dan bisa dibatalkan (`migrate:rollback`).
- Data galeri lama menjadi album dengan 1 foto, slug terisi dan unik, sampul tidak berubah.

---

## 7. Admin: Tambah dan Ubah Album

Alurnya mengikuti berita: **buat album dulu, lalu kelola isinya di halaman ubah.**

**Langkah:**
1. **Form tambah album:** judul, kategori (dropdown lama), tanggal kegiatan, caption (textarea), status aktif, urutan, dan **foto sampul (wajib)**. Foto ini menjadi foto urutan 1. Setelah disimpan, arahkan ke **halaman ubah album** agar admin bisa langsung menambah foto dan video lain.
2. **Form ubah album:** kolom yang sama (kecuali foto sampul), ditambah:
   - **Pengelola foto**: unggah banyak foto sekaligus (antrean satu per satu), atur urutan (naik/turun), hapus. Foto pertama ditandai "Sampul". Foto terakhir tidak bisa dihapus (album wajib punya minimal 1 foto). Tiru `NewsImageController` dan skrip pengelola gambar di form berita.
   - **Pengelola video**: daftar video yang sudah ada (pratinjau kecil + tombol hapus) dan tombol tambah video. Upload video **satu per satu** dengan **layar progres** (persen, MB terkirim, perkiraan sisa waktu, tombol Batalkan) seperti di form berita. Tombol tambah nonaktif bila sudah 3 video.
   - Penghitung "x / 20 foto" dan "x / 3 video".
3. **Slug:** terisi otomatis dari judul saat tambah. Di form ubah, slug boleh diedit dan harus unik.
4. **Validasi** (pesan dalam Bahasa Indonesia):
   - foto: jpg, jpeg, png, webp, maksimal 2 MB;
   - video: MP4, maksimal 50 MB;
   - menolak penambahan bila album sudah berisi 20 foto atau 3 video;
   - caption maksimal 5.000 karakter.
5. **Hapus album:** hapus semua file foto dan video milik album.
6. **Daftar album di admin:** tampilkan sampul kecil, judul, kategori, tanggal, jumlah foto dan video, dan status aktif. Ubah teks yang masih menyebut "foto" menjadi "album" (mis. "Album dokumentasi berhasil ditambahkan.").
7. **Hak akses tidak berubah:** editor dan superadmin bisa mengelola semua album, sekretariat hanya album miliknya. Semua aksi media (unggah, urut, hapus) juga harus memeriksa hak ini.
8. Untuk upload video, gunakan penanganan "file terlalu besar" yang sudah ada di `Handler.php`.

**Test (feature):**
- Tambah album dengan foto sampul: album dan foto urutan 1 tersimpan, slug terisi, lalu diarahkan ke halaman ubah.
- Tambah album tanpa foto ditolak.
- Unggah foto ke album: tersimpan. Foto ke-21 ditolak.
- Unggah video MP4: tersimpan. Video ke-4 ditolak. File bukan MP4 atau di atas 50 MB ditolak.
- Ubah urutan foto: foto pertama yang baru menjadi sampul (`galleries.gambar` ikut berubah).
- Hapus foto atau video: file terhapus. Foto terakhir tidak bisa dihapus.
- Hapus album: semua file foto dan video terhapus.
- Sekretariat tidak bisa mengelola album milik user lain (termasuk unggah atau hapus media).

---

## 8. Halaman Publik: Daftar Album

**Langkah:**
1. Section `video-galeri.blade.php` (beranda dan `/galeri`):
   - grid menampilkan **album** (sampul, judul, tanggal, kategori, dan lencana jumlah, mis. "12 foto · 2 video");
   - album yang punya video diberi ikon play kecil di sampulnya;
   - klik kartu album membuka **halaman detail** (`/galeri/{slug}`). **Hapus lightbox lama** dari section ini;
   - di beranda tetap dibatasi beberapa album terbaru, dengan tautan "Lihat Semua Album" ke `/galeri`.
2. Halaman `/galeri`: tampilkan semua album aktif, **12 per halaman** dengan pagination. Video profil YouTube tetap tampil seperti sekarang.
3. Urutan album: mengikuti kolom `urutan`, lalu tanggal kegiatan terbaru.

**Test (feature):**
- Album aktif tampil dengan tautan ke halaman detailnya. Album nonaktif tidak tampil.
- Lencana jumlah foto dan video benar.
- Pagination: album ke-13 ada di halaman 2.
- Beranda tetap tampil normal, dengan atau tanpa album.

---

## 9. Halaman Publik: Detail Album

**Langkah:**
1. Route baru `galeri.detail` (`/galeri/{slug}`). Album tidak ada atau nonaktif menghasilkan **404**.
2. Isi halaman (urutan dari atas):
   1. breadcrumb (Beranda › Galeri › judul album);
   2. judul, kategori, tanggal kegiatan;
   3. **caption** (teks biasa, paragraf dan baris baru dipertahankan, aman dari HTML);
   4. **video** (bila ada): pemutar `<video>` bawaan browser dengan `controls`, `preload="metadata"`, tidak autoplay, responsif, dan sampul album sebagai `poster`;
   5. **grid foto**: klik foto membuka tampilan besar di halaman ini (boleh memakai pola lightbox di `berita-detail.blade.php`, dengan tombol sebelumnya/berikutnya);
   6. **album lainnya** (mis. 3–4 album terbaru selain album ini) dan tombol kembali ke `/galeri`.
3. SEO: `<title>` dan meta description dari judul dan potongan caption, Open Graph image = sampul album, dan JSON-LD (mis. `ImageGallery`).
4. Tampilan rapi di HP: grid foto 2 kolom, video selebar layar.
5. Pastikan skrip interaktif (lightbox) tetap berfungsi setelah Vue memasang `#app`. Taruh skrip di `@push('scripts')` dan jalankan setelah DOM siap. Lihat catatan di `sections/unduhan.blade.php`: Vue membuat ulang DOM di dalam `#app` sehingga event listener yang dipasang lebih awal akan hilang.

**Test (feature):**
- Detail album aktif tampil: judul, caption, semua foto, dan video.
- Caption berisi `<script>` tampil sebagai teks biasa.
- Album nonaktif atau slug salah menghasilkan 404.
- Album tanpa video tidak menampilkan tag `<video>`.
- Meta Open Graph memakai sampul album.

---

## 10. Batas Upload dan Dokumentasi

**Langkah:**
1. Pengaturan `php.ini` untuk video 50 MB sudah ada (lihat `README.md` bagian video berita, dan `docker/php.ini`). Pastikan juga berlaku untuk galeri, tanpa perubahan tambahan.
2. Tambahkan `public/uploads/galeri-video/` ke `.gitignore`.
3. Tambahkan ke `README.md`: ringkasan fitur album galeri, batas isi album, dan langkah setelah `git pull` (`php artisan migrate`).

---

## 11. Pengujian Manual

Uji di lokal (Docker atau XAMPP), lalu di server production:
- [ ] Setelah migrate, 3 foto galeri lama tampil sebagai 3 album dan detailnya bisa dibuka.
- [ ] Buat album baru dengan foto sampul, lalu tambah 5 foto sekaligus dan 1 video sekitar 40 MB. Layar progres tampil selama upload.
- [ ] Coba tambah foto ke-21 dan video ke-4: ditolak dengan pesan jelas.
- [ ] Ubah urutan foto: sampul di grid ikut berubah.
- [ ] Hapus video dan foto: file hilang dari folder upload.
- [ ] Hapus album: semua file album terhapus.
- [ ] Klik album di beranda dan di `/galeri`: membuka halaman detail, tidak muncul lightbox.
- [ ] Di halaman detail: caption tampil rapi, video bisa diputar, foto bisa diperbesar dan digeser sebelumnya/berikutnya.
- [ ] Buka di HP (Android dan iPhone): grid, video, dan tampilan besar foto berfungsi.
- [ ] Login sebagai sekretariat: hanya bisa mengelola album milik sendiri.
- [ ] Bagikan tautan album ke WhatsApp: pratinjau memakai sampul album.

## 12. Hasil Pengujian

> Diisi oleh pelaksana. Tanggal: ____ · Pelaksana: ____

| Bagian | Hasil (Lolos / Gagal) | Catatan |
| :-- | :-- | :-- |
| 6. Struktur data dan migrasi | | |
| 7. Admin: album, foto, video | | |
| 8. Publik: daftar album | | |
| 9. Publik: detail album | | |
| 11. Pengujian manual (lokal) | | |
| 11. Pengujian manual (production) | | |
| PHPUnit dan Jest | | |

---

## 13. Di Luar Cakupan

- Video dari link (YouTube dan sebagainya) di dalam album.
- Keterangan atau caption per foto/video.
- Kompresi atau konversi video otomatis di server.
- Perubahan pada video profil YouTube di menu Settings.
- Komentar, like, atau unduh massal album.
- Mengubah fitur berita.

## 14. Kriteria Selesai

- [ ] Galeri berbentuk album: satu album berisi 1–20 foto dan 0–3 video MP4 (maks. 50 MB per video).
- [ ] Foto urutan pertama otomatis menjadi sampul album.
- [ ] Album punya caption, dan tampil aman (teks biasa) di halaman detail.
- [ ] Klik album di beranda dan `/galeri` membuka halaman detail `/galeri/{slug}`. Lightbox lama di grid sudah dihapus.
- [ ] Data galeri lama tetap tampil sebagai album berisi 1 foto.
- [ ] File terhapus saat media atau album dihapus.
- [ ] Hak akses sekretariat (hanya milik sendiri) berlaku untuk album dan isinya.
- [ ] Halaman detail memenuhi aturan SEO di `rule.md`.
- [ ] Semua test lama dan baru lolos. Kode tetap kompatibel PHP 7.3.
