# Rancangan Pengembangan: Unit Test untuk Seluruh Endpoint (Back End & Front End)

## 1. Tujuan
Membuat rangkaian test otomatis yang mencakup **seluruh endpoint** di `routes/web.php` (portal publik, API publik, login admin, dan seluruh menu CMS admin), ditambah test untuk **komponen Vue** di sisi front end.

Hasil yang diharapkan:
- Setiap perubahan kode bisa dicek dengan satu perintah, tanpa klik manual di browser.
- Bug yang pernah terjadi (data dummy tampil, `Undefined index`, `isNotEmpty() on array`, `&amp;` ganda, `Route [login] not defined`) tidak muncul lagi tanpa ketahuan.

---

## 2. Ringkasan Keputusan

| No | Hal | Keputusan |
| :--- | :--- | :--- |
| 1 | Lokasi test | Semua test disimpan di folder `tests/`. |
| 2 | Back end testing | **PHPUnit** bawaan Laravel 8 (`php artisan test`). Test endpoint di `tests/Feature`, test model/helper di `tests/Unit`. |
| 3 | Front end testing | **Jest + Vue Test Utils v1** (versi untuk Vue 2) untuk komponen `CekPersyaratan.vue` dan `PetaPotensi.vue`. Disimpan di `tests/Frontend`. |
| 4 | Konsistensi data | **Setiap skenario dimulai dari database kosong.** Gunakan trait `RefreshDatabase` di semua Feature test. Data yang dibutuhkan dibuat di dalam test itu sendiri (lewat factory). |
| 5 | Database test | **Database MariaDB terpisah** bernama `db_dpmptsp_parepare_test`. Tidak memakai SQLite karena beberapa migration memakai perintah khusus MySQL (`ALTER TABLE ... MODIFY`, `ENUM`). |
| 6 | Database utama | **Test tidak boleh menyentuh** `db_dpmptsp_parepare`. `RefreshDatabase` menghapus seluruh isi tabel. |
| 7 | Layanan eksternal | Email dan WhatsApp gateway **dipalsukan** (`Mail::fake()`, `Http::fake()`). Test tidak boleh mengirim pesan sungguhan. |
| 8 | Kompatibilitas | Kode test tetap mengikuti `rule.md`: sintaks PHP 7.3 (tanpa `fn()`, tanpa typed property). |

---

## 3. Persiapan Lingkungan Test

### 3.1 Back end
1. Buat database `db_dpmptsp_parepare_test` di container `db`, lewat phpMyAdmin atau perintah `mysql`.
2. Buat file `.env.testing` yang berisi koneksi ke database test (`DB_HOST=db`, `DB_DATABASE=db_dpmptsp_parepare_test`).
3. Di `phpunit.xml`, tambahkan `DB_DATABASE=db_dpmptsp_parepare_test` sebagai pengaman kedua.
4. Image Docker saat ini memakai `composer install --no-dev`, jadi PHPUnit belum terpasang. Tambahkan service baru `test` di `docker-compose.yml` dengan ketentuan:
   - memakai image yang sama;
   - mount seluruh folder project, supaya test terbaru langsung terbaca tanpa build ulang;
   - menjalankan `composer install` lengkap dengan dev dependency;
   - menjalankan `php artisan test`.
5. Hapus `tests/Feature/ExampleTest.php` dan `tests/Unit/ExampleTest.php` bawaan Laravel.

### 3.2 Front end
1. Tambahkan dev dependency: `jest`, `@vue/test-utils@1`, `vue-jest@4`, `babel-jest`, `@babel/preset-env`.
2. Buat konfigurasi Jest:
   - folder test: `tests/Frontend`;
   - file `.vue` diproses oleh `vue-jest`.
3. Tambahkan script `"test": "jest"` di `package.json`.
4. Jalankan lewat container Node, sama seperti saat build asset (`npm install` lalu `npm test`).

### 3.3 Factory (data contoh untuk test)
Saat ini hanya ada `UserFactory`. Buat factory untuk **setiap model** di `app/Models` supaya test bisa membuat data dengan cepat:

Opd, PermitType, PermitRequirement, PermitStep, ServiceApp, Download, KeyMetric, InvestmentFactor, InvestmentProject, Gallery, NewsArticle, Faq, Partner, NewsletterSubscriber, Complaint, Announcement, SiteSetting.

Tambahkan juga *state* yang sering dipakai, misalnya `nonaktif()`, `unggulan()`, `draft()`, dan untuk User: `role('perizinan')`.

### 3.4 Helper di `tests/TestCase.php`
- `loginSebagai($role)`: membuat user dengan role tertentu lalu login (`actingAs`).
- `fileGambarPalsu()` dan `filePdfPalsu()`: memakai `UploadedFile::fake()`.
- `tearDown`: menghapus file yang dibuat test di `public/uploads` dan `public/images/aplikasi`. Controller menyimpan file langsung ke `public_path()`, bukan lewat Storage, jadi `Storage::fake()` tidak cukup.

---

## 4. Struktur Folder

```
tests/
├── TestCase.php                  (helper bersama)
├── Feature/
│   ├── Publik/                   (halaman portal publik; bukan "Public" karena kata terlarang untuk namespace PHP)
│   ├── Api/                      (endpoint JSON)
│   ├── Auth/                     (login, logout, proteksi admin)
│   └── Admin/                    (satu file test per menu admin)
├── Unit/
│   └── Models/                   (scope, accessor, relasi)
└── Frontend/
    ├── CekPersyaratan.spec.js
    └── PetaPotensi.spec.js
```

Penamaan: satu file per endpoint/menu, contoh `tests/Feature/Admin/OpdTest.php`. Nama method menjelaskan skenario, contoh `test_opd_tidak_bisa_dihapus_jika_masih_dipakai_izin`.

---

## 5. Pola Skenario Umum

Supaya tidak menulis ulang di setiap bagian, pola berikut berlaku untuk **semua** menu admin bertipe CRUD (`Route::resource`).

### 5.1 Hak akses (wajib untuk setiap route admin)
| Skenario | Hasil yang diharapkan |
| :--- | :--- |
| Belum login | Diarahkan ke `admin.login` |
| Login dengan role yang **tidak** diizinkan | Diarahkan ke `admin.dashboard` dengan pesan error "Akses ditolak" |
| Login dengan role yang diizinkan | Halaman berhasil dibuka (200) |
| Login sebagai `superadmin` | Selalu bisa mengakses semua menu |
| User dengan `is_active = 0` | Tidak bisa login (lihat bagian Auth) |

Gunakan **data provider** PHPUnit untuk mengulang skenario per role, supaya test tidak berulang-ulang.

### 5.2 CRUD standar
| Aksi | Skenario |
| :--- | :--- |
| `index` | Data kosong → halaman tetap terbuka tanpa error. Ada data → data tampil di tabel. |
| `create` | Form terbuka (200). |
| `store` | Data valid → tersimpan di database dan redirect dengan pesan sukses. Field wajib kosong → error validasi, data tidak tersimpan. Batas panjang (`max`) dilanggar → error validasi. Pilihan di luar daftar (`in`) → error validasi. |
| `edit` | Form terbuka dan berisi data lama. ID tidak ada → 404. |
| `update` | Data valid → database berubah. Data tidak valid → database tidak berubah. |
| `destroy` | Data terhapus dari database. ID tidak ada → 404. |
| Checkbox `is_active` | Dicentang → `1`; tidak dikirim → `0`. |
| Upload file (jika ada) | File valid → tersimpan dan path tercatat. Format salah → ditolak. Ukuran melebihi batas → ditolak. |

### 5.3 Halaman publik
| Skenario | Hasil yang diharapkan |
| :--- | :--- |
| Database kosong | Halaman 200, tidak ada teks `Undefined`, tidak ada `&amp;amp;`, dan **tidak ada data dummy** untuk bagian yang sudah dibuat DB-only (lihat bagian 6). |
| Ada data aktif | Data tampil. |
| Ada data nonaktif | Data **tidak** tampil. |

---

## 6. Skenario per Endpoint — Back End

> Catatan untuk pelaksana: beberapa halaman publik **masih** memakai data cadangan dari `config/landing.php` saat database kosong (ditandai "fallback config"). Test cukup mencatat perilaku saat ini. Jika nanti fallback dihapus, test-nya ikut disesuaikan.

### 6.1 Portal Publik (`tests/Feature/Publik`)

| Endpoint | Skenario khusus (selain pola 5.3) |
| :--- | :--- |
| `GET /` (home) | DB kosong: Aplikasi Layanan → "belum ada", Peluang Investasi → "Belum ada data peluang investasi.", Faktor Keunggulan → "Belum ada data faktor keunggulan.", Unduhan → "Belum ada data dokumen unduhan.". Section Video/SKM tidak error walau setting tidak lengkap (mis. tanpa `thumbnail`/`judul`). Badge "Daya Tarik & Keunggulan" tidak tampil sebagai `&amp;`. Peluang di beranda hanya yang **unggulan + aktif**. Pengumuman aktif tampil sebagai modal. Kunjungan tercatat di `visitor_logs`. |
| `GET /tentang-kami` | Tampil dengan data `SiteSetting` maupun tanpa data. |
| `GET /layanan` | DB kosong → pesan belum ada aplikasi, tanpa tombol filter dan tanpa link "Lihat Semua". Hanya aplikasi aktif yang tampil. Banner Maklumat: setting kosong → disembunyikan. Ada file PDF → tombol "Unduh SK Standar Pelayanan" tampil. File tidak ada di disk → tombol tidak tampil. |
| `GET /alur-perizinan` | Ada data → tampil urut. DB kosong → fallback config. |
| `GET /cek-persyaratan` | Ada data → tampil beserta nama OPD. DB kosong → fallback config. |
| `GET /unduhan` | Dokumen biasa dan "Regulasi Daerah" tampil di blok terpisah. DB kosong → "Belum ada data regulasi." dan pesan kosong untuk daftar dokumen. Dokumen nonaktif tidak tampil. |
| `GET /unduhan/{id}/download` | File lokal ada → file terunduh dan `unduh_count` bertambah 1. `file_path` berupa URL `http` → redirect ke URL tersebut. File tidak ada / `#` → redirect ke `/unduhan`. ID tidak ada → redirect ke `/unduhan` tanpa error. |
| `GET /investasi` | DB kosong → pesan kosong, 0 kartu. Hanya proyek aktif yang tampil. |
| `GET /investasi/{slug}` | Slug ada → 200. Slug tidak ada → 404. Slug dummy dari config (mis. `kawasan-industri-pergudangan`) → **404**. |
| `GET /berita` | Hanya berita `published`, berita `draft` tidak tampil. Paginasi 9 per halaman (halaman 2 berisi sisanya). |
| `GET /berita/{slug}` | Slug ada → 200 dan `views_count` bertambah 1. Slug tidak ada di DB tetapi ada di config → tampil (fallback config). Slug tidak ada di mana pun → 404. |
| `GET /faq` | Hanya FAQ aktif. DB kosong → fallback config. |
| `GET /galeri` | Hanya galeri aktif. DB kosong → fallback config. |
| `GET /pengaduan` | Form terbuka (200). |
| `POST /pengaduan` | Data valid dengan email → tersimpan, status `menunggu`, pesan sukses. Valid dengan WhatsApp saja → tersimpan. Tanpa email **dan** tanpa WhatsApp → error `kontak`. `nama_lengkap` kosong → error. `isi_aduan` kurang dari 10 karakter → error. Email format salah → error. |
| `GET /kontak` | Redirect ke `/pengaduan`. |
| `POST /newsletter/subscribe` | Email baru → tersimpan. Email yang sama dikirim dua kali → tetap 1 baris (tidak dobel). Email tidak valid → error validasi. Request JSON → respons JSON `success: true`. Request biasa → redirect back dengan pesan sukses. |

### 6.2 API Publik (`tests/Feature/Api`)

| Endpoint | Skenario |
| :--- | :--- |
| `GET /api/persyaratan` | DB kosong → array kosong `[]`. Ada data → JSON berisi izin aktif saja, lengkap dengan `requirements` dan `nama_opd`. Izin nonaktif tidak ikut. |
| `GET /api/peta-potensi` | Struktur JSON selalu punya `center`, `zoom`, `titik`. DB kosong → `titik` kosong. Hanya proyek yang punya koordinat (scope `forMap`) yang ikut. |

### 6.3 Autentikasi (`tests/Feature/Auth`)

| Endpoint | Skenario |
| :--- | :--- |
| `GET /admin/login` | Tamu → form tampil. Sudah login → redirect ke dashboard. |
| `POST /admin/login` | Login dengan email benar → masuk dashboard. Login dengan username (tanpa `@pareparekota.go.id`) → masuk dashboard. Password salah → kembali dengan error. User nonaktif → ditolak. Field kosong → error validasi. **Lebih dari 5 percobaan per menit → 429** (throttle). |
| `POST /admin/logout` | Session berakhir dan redirect ke login dengan pesan sukses. |
| Akses admin tanpa login | Semua URL `/admin/*` redirect ke `admin.login`, **bukan** error `Route [login] not defined`. |
| `GET /admin` | Redirect ke `/admin/dashboard`. |

### 6.4 Admin — Dashboard (semua role)

| Endpoint | Skenario |
| :--- | :--- |
| `GET /admin/dashboard` | Setiap role (`superadmin`, `pengaduan`, `perizinan`, `penanaman_modal`, `editor`) bisa membuka. DB kosong → angka statistik 0 tanpa error. |

### 6.5 Admin — Role `pengaduan` (+ superadmin)

| Menu | Skenario khusus |
| :--- | :--- |
| Pengaduan (`complaints`: index, show, reply, destroy) | Index: filter status dan pencarian kata kunci bekerja. Show: detail tampil. Reply valid → jawaban tersimpan dan status berubah; email terkirim ke pelapor (cek `Mail::fake`); WhatsApp terkirim jika gateway diisi (cek `Http::fake`); gateway kosong → tidak mengirim WA dan tidak error; gateway error/timeout → jawaban tetap tersimpan. Reply kurang dari 5 karakter → error. Destroy → data terhapus. Role `perizinan` → ditolak. |

### 6.6 Admin — Role `perizinan` (+ superadmin)

| Menu | Skenario khusus (selain pola 5.2) |
| :--- | :--- |
| Aplikasi Layanan (`service-apps`) | `kategori` harus dari daftar `ServiceApp::KATEGORI`. `badge` boleh kosong atau dari `ServiceApp::BADGE`. **Tambah tanpa gambar → ditolak** dengan pesan "Gambar aplikasi wajib dipilih...". Tambah dengan path gambar teks (tanpa file) → diterima. Edit record yang sudah punya gambar tanpa upload ulang → gambar lama tetap. Edit data lama yang kategorinya di luar daftar → tetap bisa disimpan. File bukan gambar / lebih dari 2 MB → ditolak. |
| Alur Perizinan (`permit-steps`) | Urutan tersimpan dan tampil urut. |
| OPD (`opds`) | `nama_dinas` wajib. **OPD yang masih dipakai izin tidak bisa dihapus** (pesan error menyebut jumlah izin, data tetap ada). OPD tanpa izin → bisa dihapus. Role `penanaman_modal` → ditolak. |
| Master Izin & Syarat (`permits`) | `opd_id` wajib dan harus ada di tabel `opds`. Daftar persyaratan ikut tersimpan / terupdate / terhapus. Index menampilkan nama OPD. Field opsional (`slug`, `urutan`) boleh tidak dikirim tanpa memunculkan error/notice. |
| Unduhan (`downloads`) | Upload file maksimal 20 MB. Format tidak diizinkan → ditolak. Kategori "Regulasi Daerah" tersimpan dan muncul di blok regulasi halaman publik. |

### 6.7 Admin — Role `penanaman_modal` (+ superadmin)

| Menu | Skenario khusus |
| :--- | :--- |
| Faktor Keunggulan (`investment-factors`) | Data aktif muncul di section "Mengapa Parepare". Data nonaktif tidak muncul. |
| Proyek Investasi (`investment-projects`) | Slug unik. Flag unggulan → tampil di beranda. Koordinat diisi → muncul di `/api/peta-potensi`. Role `perizinan` → ditolak. |

### 6.8 Admin — Khusus `superadmin`

| Menu | Skenario khusus |
| :--- | :--- |
| Pengaturan Web (`settings` GET/PUT) | Semua grup setting tersimpan ke `site_settings`. **Maklumat Pelayanan**: upload PDF valid → tersimpan di `uploads/maklumat/`. File bukan PDF / lebih dari 10 MB → ditolak. Upload PDF baru → file lama terhapus. Centang "hapus file" → file terhapus dan setting dikosongkan. File di luar `uploads/maklumat/` tidak pernah ikut terhapus. Role selain superadmin → ditolak. |
| Tentang Kami (`about` GET/PUT) | Data tersimpan dan tampil di `/tentang-kami`. |
| Indikator Capaian (`key-metrics`) | Pola CRUD standar. Data tampil di section Angka Kunci beranda. |
| Pengumuman (`announcements` + `toggle`) | `tipe_media` hanya `gambar`, `video_upload`, `youtube`. `tautan_url` harus URL valid. Toggle mengubah status aktif ↔ nonaktif. Pengumuman aktif tampil di beranda. |
| Berita (`news`) | Slug unik. Status `draft` tidak tampil di publik. Upload gambar sampul tervalidasi. |
| Galeri (`galleries`) | Data tanpa `thumbnail` tidak membuat halaman publik error. |
| FAQ (`faqs`) | Pola CRUD standar. |
| Mitra (`partners`) | Pola CRUD standar, termasuk validasi logo. |
| Pelanggan Buletin (`subscribers`: index, destroy) | Daftar tampil, hapus bekerja. |
| Pengguna (`users`) | Email unik (saat edit, email miliknya sendiri tetap boleh). Password minimal 6 karakter dan disimpan dalam bentuk hash. Edit tanpa password → password lama tetap. Role harus salah satu dari 5 role. **Tidak bisa menghapus akun sendiri** (data tetap ada, ada pesan error). |

---

## 7. Unit Test Model (`tests/Unit/Models`)

Fokus pada logika di model, tanpa HTTP:
- Scope `active()`, `featured()`, `published()`, `forMap()` hanya mengembalikan data yang sesuai.
- `PermitType::nama_opd` mengembalikan nama dinas OPD terkait.
- `ServiceApp::gambar_url` menghasilkan URL yang benar untuk path lokal maupun URL `http`.
- `SiteSetting::get()` mengembalikan nilai default jika key tidak ada.
- Relasi `Opd` ↔ `PermitType` dan `PermitType` ↔ `PermitRequirement` bekerja dua arah.

---

## 8. Skenario Front End (`tests/Frontend`)

Sebelum setiap skenario, mock `axios` direset dan komponen di-mount ulang (tidak ada state yang terbawa dari skenario sebelumnya).

### 8.1 `CekPersyaratan.vue`
- Data dari props kosong → pesan "tidak ada data" tampil.
- Data berisi beberapa izin → daftar tampil.
- Pencarian teks → hanya izin yang cocok yang tampil. Pencarian tanpa hasil → pesan kosong.
- Filter per OPD → hanya izin dari OPD tersebut yang tampil.
- `getKategori()` memakai `nama_opd`, lalu `kategori` jika `nama_opd` kosong, lalu string kosong jika keduanya kosong.
- Klik satu izin → daftar persyaratannya tampil. Klik lagi / tutup → tersembunyi.
- Izin tanpa persyaratan → tidak error.

### 8.2 `PetaPotensi.vue`
- Props `points` kosong → komponen tetap ter-render tanpa error.
- Props berisi titik → jumlah marker sesuai jumlah titik. Library peta di-mock, cukup dicek fungsi pembuat marker dipanggil sebanyak jumlah titik.
- Klik marker / item daftar → detail titik yang benar tampil.
- Titik tanpa koordinat → dilewati tanpa error.

---

## 9. Cara Menjalankan (target akhir)

| Perintah | Fungsi |
| :--- | :--- |
| `docker compose run --rm test` | Menjalankan seluruh test back end |
| `docker compose run --rm test php artisan test --filter=OpdTest` | Menjalankan satu file test |
| `npm test` (di container Node) | Menjalankan seluruh test front end |

Tuliskan langkah ini juga di `README.md`.

---

## 10. Urutan Pengerjaan yang Disarankan

1. Persiapan lingkungan (bagian 3.1 & 3.2), lalu pastikan satu test kosong berhasil jalan.
2. Factory semua model dan helper `TestCase` (bagian 3.3 & 3.4).
3. Test Auth dan hak akses (6.3 & pola 5.1). Ini fondasi untuk test admin lainnya.
4. Test portal publik dan API (6.1 & 6.2).
5. Test menu admin per role (6.4 – 6.8).
6. Unit test model (7).
7. Test front end (8).
8. Dokumentasi cara menjalankan (9).

Kerjakan per bagian dan pastikan semua test **hijau** sebelum lanjut ke bagian berikutnya.

---

## 11. Hal yang Perlu Diperhatikan

- **Jangan mengubah kode aplikasi supaya test lolos** tanpa diskusi. Jika test menemukan bug, catat dulu di daftar temuan dan laporkan.
- Jangan memakai data dari `db_dpmptsp_parepare.sql` di dalam test. Semua data dibuat lewat factory.
- Test tidak boleh bergantung pada urutan eksekusi. Setiap test harus bisa dijalankan sendiri.
- Pastikan tidak ada file sisa upload test di folder `public/` setelah test selesai.
- Di luar cakupan: test browser end-to-end (Laravel Dusk / Cypress). Bisa direncanakan terpisah jika dibutuhkan.

---

## 12. Kriteria Selesai

- [x] Database test terpisah sudah dibuat dan test tidak pernah menyentuh database utama.
- [x] Service `test` di Docker dan script `npm test` sudah tersedia.
- [x] Factory tersedia untuk semua model.
- [x] Setiap route di `routes/web.php` punya minimal satu test (cek dengan `php artisan route:list`).
- [x] Setiap route admin punya test hak akses (tamu, role ditolak, role diizinkan).
- [x] Setiap skenario dimulai dari database kosong (`RefreshDatabase`).
- [x] Email dan WhatsApp dipalsukan, tidak ada pesan sungguhan yang terkirim.
- [x] Test front end untuk `CekPersyaratan.vue` dan `PetaPotensi.vue` lolos.
- [x] Seluruh test lolos (hijau) dan langkah menjalankannya terdokumentasi di `README.md`.
- [x] Daftar bug yang ditemukan selama penulisan test sudah dilaporkan.
