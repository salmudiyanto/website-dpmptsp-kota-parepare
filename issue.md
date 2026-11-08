# Rencana Perbaikan Temuan Test (tests/TEMUAN.md)

> Dokumen ini adalah rencana tingkat tinggi untuk memperbaiki 5 temuan di `tests/TEMUAN.md`.
> Rencana test yang sudah selesai dipindahkan ke `tests/RENCANA-TEST.md`.

## 1. Tujuan

- Memperbaiki 5 bug/kekurangan yang ditemukan saat menulis test.
- Menghapus data contoh (dummy) berita dan peta potensi yang masih tampil di portal publik.
- Mengaktifkan kembali test yang saat ini di-*skip* karena temuan tersebut, dan memastikan semua test lolos.

## 2. Aturan Wajib

1. **Kompatibel PHP 7.3** (lihat `rule.md`): tanpa arrow function `fn()`, tanpa typed property, tanpa `match`, tanpa named argument, tanpa operator `?->`. Operator `??` boleh dipakai.
2. **Jangan mengubah struktur database** (tanpa migration baru, tanpa mengubah kolom).
3. **Ikuti gaya tampilan yang sudah ada** (Tailwind, warna, font, dan tombol sesuai `rule.md`). Komponen kartu berita di beranda boleh dijadikan acuan.
4. **Setiap perbaikan harus disertai test.** Untuk test yang sedang di-*skip*, hapus `markTestSkipped(...)`-nya lalu pastikan lolos.
5. Kerjakan **satu temuan per commit** agar mudah ditinjau.
6. Jika menemukan hal di luar rencana ini, catat di `tests/TEMUAN.md`, jangan langsung diperbaiki.

## 3. Cara Menjalankan Test

```bash
# Back end (PHPUnit)
docker compose run --rm test

# Front end (Jest)
docker run --rm --user $(id -u):$(id -g) -e HOME=/tmp -v "$PWD":/app -w /app node:18 npm test
```

Kondisi awal sebelum perbaikan: PHPUnit 477 lolos, 5 skip. Jest 21 lolos, 1 skip.

Setelah mengubah file `.vue` atau `.js` di `resources/js`, build ulang aset (`npm run production`) agar `public/js/app.js` ikut terbarui.

---

## 4. Temuan #1: Paginasi Halaman Arsip `/berita`

**Masalah:** route `/berita` sudah mengirim `$articles` (9 per halaman), tetapi view `pages/berita.blade.php` hanya meng-include section beranda (1 unggulan + 3 terbaru). Berita lama tidak bisa diakses dari daftar.

**Keputusan:** halaman arsip menampilkan **grid kartu, 9 berita per halaman, urut terbaru, dengan paginasi**. Section berita di beranda **tidak diubah**.

**Langkah:**
1. Di `resources/views/pages/berita.blade.php`, ganti `@include('sections.berita')` dengan grid kartu yang meng-*loop* `$articles`.
   - Setiap kartu berisi gambar sampul, kategori, judul, tanggal terbit, ringkasan singkat, dan tautan ke `/berita/{slug}`.
   - Semua berita terbit tampil di grid, termasuk berita unggulan.
   - Grid responsif: 1 kolom di HP, 2 kolom di tablet, 3 kolom di desktop.
2. Tambahkan tombol paginasi di bawah grid (`$articles->links()`). Pastikan tampilannya sesuai Tailwind; jika perlu, pakai view paginasi Tailwind bawaan Laravel.
3. Pastikan urutan data dari route adalah **terbaru dahulu** (`published_at` menurun). Jika scope `published()` belum mengurutkan, tambahkan pengurutan di route.
4. Jika tidak ada berita, tampilkan pesan kosong, misalnya "Belum ada berita yang diterbitkan."

**Test:**
- Aktifkan kembali `Publik/BeritaTest::test_paginasi_9_per_halaman`.
- Tambahkan skenario:
  - Halaman 2 menampilkan berita ke-10 dan seterusnya.
  - Berita draft / belum terbit tidak tampil.
  - Urutan terbaru di atas.
  - Pesan kosong tampil saat tidak ada berita.

---

## 5. Hapus Berita Contoh di `/berita` dan Detail Berita

**Masalah:** jika database kosong, `/berita` dan `/berita/{slug}` memakai berita contoh dari `config('landing.berita')`.

**Keputusan:** berita contoh **tidak dipakai lagi** di halaman arsip dan halaman detail.

**Langkah:**
1. Halaman arsip `/berita`: cukup selesaikan Temuan #1. Halaman ini tidak lagi memakai config, jadi saat database kosong yang tampil adalah pesan kosong.
2. Route `/berita/{slug}` di `routes/web.php`: hapus blok yang mencari slug di `config('landing.berita')`. Jika artikel tidak ditemukan di database, langsung `abort(404)`.
3. Pertimbangkan juga agar berita **draft** tidak bisa dibuka lewat slug oleh publik (cukup pakai scope `published()`).
4. Periksa apakah view `pages/berita-detail.blade.php` punya kode khusus untuk data berbentuk array (dari config). Jika ada, sederhanakan agar hanya menangani model `NewsArticle`.
5. **Jangan hapus** `config('landing.berita')` dulu, karena section berita di beranda masih memakainya (lihat bagian 10, Di Luar Cakupan).

**Test** (di `Publik/BeritaTest`):
- Slug berita contoh dari config sekarang menghasilkan 404.
- Slug berita draft menghasilkan 404.
- Slug berita terbit tampil dan `views_count` bertambah 1 (test lama, pastikan tetap lolos).

---

## 6. Temuan #2: Error 500 Saat Field Opsional Tidak Dikirim

**Masalah:** controller admin membaca field opsional langsung, misalnya `$validated['slug']`. Jika field tidak ada di request, terjadi `Undefined index` (HTTP 500).

**Langkah umum:**
- Setiap field yang aturannya `nullable` / `sometimes` (tidak `required`) dibaca dengan nilai bawaan: `$validated['x'] ?? <nilai bawaan>`.
- Untuk checkbox (`is_active`, `is_featured`, `tampil_di_peta`, `is_highlight_full`), gunakan `$request->boolean('x')` atau `$request->has('x')`, sama seperti perilaku form saat ini.
- Nilai bawaan harus **sama dengan perilaku form saat ini**. Contoh: slug kosong dibuat dari judul/nama dengan `Str::slug()`, `urutan` kosong menjadi 0, dan `published_at` kosong menjadi waktu sekarang. Lihat dulu logika yang sudah ada di masing-masing controller.

**Controller yang perlu diperiksa** (method `store` dan `update`):

| Controller | Field yang dibaca langsung |
| :-- | :-- |
| NewsController | slug, penulis, published_at, is_featured |
| InvestmentProjectController | slug, urutan, warna_marker, is_featured, tampil_di_peta |
| PermitController | slug, urutan |
| ServiceAppController | urutan, gambar |
| PermitStepController | urutan |
| GalleryController | urutan |
| KeyMetricController | urutan |
| FaqController | urutan |
| PartnerController | singkatan, urutan |
| InvestmentFactorController | badges, urutan, is_highlight_full |
| DownloadController | tipe_file, ukuran_file, file_path, unduh_count (lihat juga Temuan #3) |
| UserController | password (pastikan saat update, password kosong berarti tidak diubah) |

Field yang `required` di validasi (misalnya `judul`, `nama`) tidak perlu diubah.

**Test:**
- Aktifkan kembali `Admin/PermitTest::test_slug_dan_urutan_boleh_tidak_dikirim_tanpa_error`.
- Tambahkan **satu skenario umum** di `tests/Feature/Admin/CrudAdminTestCase.php`, misalnya "simpan hanya dengan field wajib tidak error". Skenario ini mengirim data yang hanya berisi field wajib, lalu memastikan hasilnya redirect sukses dan data tersimpan. Dengan begitu skenario ini otomatis berlaku untuk semua menu turunan.
- Untuk controller yang tidak memakai `CrudAdminTestCase` (Download, ServiceApp, User), tambahkan skenario serupa di test masing-masing.

---

## 7. Temuan #3: Ubah Dokumen Unduhan dengan Field Kosong

**Masalah:** `DownloadController::update()` tidak memberi nilai bawaan untuk `tipe_file`, `ukuran_file`, dan `file_path` seperti di `store()`. Jika dikosongkan, terjadi error database "Column cannot be null".

**Langkah:**
1. Samakan perilaku `update()` dengan `store()`. Kalau perlu, buat satu method privat bersama agar logikanya tidak ditulis dua kali.
2. Aturan saat update:
   - Jika ada **file baru diunggah**, `file_path`, `tipe_file`, dan `ukuran_file` diambil dari file baru.
   - Jika **tidak ada file baru** dan field dikosongkan, **pertahankan nilai lama** dari database. Jangan menyimpan null.
3. Pastikan `unduh_count` tidak ter-reset menjadi 0 saat dokumen diubah, kecuali admin memang mengisinya.

**Test** (di `Admin/DownloadTest`):
- Aktifkan kembali `test_ubah_dengan_tipe_ukuran_path_kosong_tidak_error`. Pastikan nilai lama tetap tersimpan.
- Ubah dokumen dengan file baru: path, tipe, dan ukuran ikut berubah.
- Ubah dokumen tanpa mengirim `unduh_count`: jumlah unduhan tetap.

---

## 8. Temuan #4: `PetaPotensi.vue` Tidak Melewati Titik Tanpa Koordinat

**Masalah:** jika ada titik tanpa `lat` / `lng`, Leaflet melempar error dan peta gagal tampil.

**Langkah:**
1. Di `resources/js/components/PetaPotensi.vue`, saring titik sebelum membuat marker. Hanya titik dengan `lat` dan `lng` berupa angka valid yang digambar; sisanya dilewati tanpa error.
2. Penyaringan sebaiknya dilakukan di satu tempat, misalnya computed `validPoints`. Gunakan computed ini juga untuk filter sektor dan jumlah titik per sektor, agar angka di tombol filter sesuai dengan titik yang tampil.
3. Build ulang aset.

**Test:**
- Aktifkan kembali test yang di-*skip* di `tests/Frontend/PetaPotensi.spec.js`.
- Tambahkan skenario: data campuran (valid + tanpa koordinat + koordinat berupa teks kosong) hanya menggambar titik yang valid, dan jumlah per sektor sesuai.

---

## 9. Temuan #5: Titik Contoh di Peta Potensi

**Masalah:** jika database kosong, section Peta Potensi (beranda dan `/investasi`) menampilkan 4 titik contoh dari `config('landing.peta_potensi')`: 3 proyek dummy dan 1 Kantor DPMPTSP/MPP.

**Keputusan:**
- **3 proyek dummy dihapus.**
- **Titik Kantor DPMPTSP / MPP dipertahankan dan selalu tampil**, baik saat database kosong maupun berisi proyek.

**Langkah:**
1. Di `config/landing.php` bagian `peta_potensi.titik`, hapus 3 proyek dummy dan sisakan hanya titik Kantor DPMPTSP/MPP. Tujuannya agar koordinatnya bisa diubah di satu tempat. Nama key boleh diganti agar jelas, misalnya `kantor`.
2. Di `resources/views/sections/peta-potensi.blade.php`, ubah logikanya:
   - Daftar titik = titik kantor + proyek dari database (`InvestmentProject::forMap()`).
   - Jangan lagi "mengganti" daftar titik hanya jika database berisi data.
3. Pastikan format titik kantor **sama dengan format titik dari database** (field yang dipakai komponen Vue: `nama`, `sektor`, `lat`, `lng`, `nilai`, `warna`). Bandingkan dengan isi JSON `/api/peta-potensi`. Jika nama field berbeda, sesuaikan titik kantor.
4. **Tidak perlu mengubah** `/api/peta-potensi`. Endpoint ini tetap mengembalikan proyek dari database saja.

**Test:**
- Buat `tests/Feature/Publik/PetaPotensiTest.php` (atau tambahkan ke `BerandaTest` dan `InvestasiTest`):
  - Database kosong: halaman beranda dan `/investasi` hanya memuat titik kantor, dan nama 3 proyek dummy **tidak muncul**.
  - Database berisi proyek: titik kantor **dan** proyek dari database muncul.
  - Proyek nonaktif / `tampil_di_peta` = 0 / tanpa koordinat tidak muncul.
- Perbarui baris Temuan #5 di `tests/TEMUAN.md`.

---

## 10. Di Luar Cakupan

Bagian berikut **tidak** dikerjakan dalam rencana ini. Jika ingin dikerjakan, buat issue terpisah:
- Section berita di **beranda** masih memakai berita contoh dari config saat database kosong.
- Fallback config lain yang masih ada: alur perizinan, cek persyaratan, FAQ, dan galeri.
- Dashboard admin mengirim `$latestSubscribers` tetapi tidak menampilkannya.

---

## 11. Kriteria Selesai

- [x] Temuan #1: `/berita` menampilkan grid 9 berita per halaman dengan paginasi; section beranda tidak berubah.
- [x] Berita contoh dari config tidak lagi dipakai di `/berita` dan `/berita/{slug}` (slug contoh → 404).
- [x] Temuan #2: tidak ada lagi error 500 saat field opsional tidak dikirim di semua controller pada tabel bagian 6.
- [x] Temuan #3: ubah dokumen unduhan dengan field kosong mempertahankan nilai lama, tanpa error.
- [x] Temuan #4: `PetaPotensi.vue` melewati titik tanpa koordinat; aset sudah di-build ulang.
- [x] Temuan #5: peta hanya menampilkan titik Kantor DPMPTSP + proyek dari database.
- [x] Semua test yang tadinya di-*skip* karena temuan sudah aktif kembali dan lolos.
- [x] PHPUnit dan Jest lolos 100%. Skip yang tersisa hanya yang memang tidak berlaku, seperti "menu tanpa is_active".
- [x] `tests/TEMUAN.md` diperbarui: setiap temuan diberi status **Sudah diperbaiki** beserta referensi commit.
- [x] Kode tetap kompatibel PHP 7.3.
