# ATURAN PENGEMBANGAN (RULE.MD)
## Proyek: Landing Page DPMPTSP Kota Parepare
**Instansi:** Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kota Parepare

---

## 1. Prinsip Utama & Batasan Sistem

Dokumen ini adalah pedoman baku dan kontrak teknis selama proses pengembangan sistem. Seluruh kode, konfigurasi, pustaka (package/dependency), dan implementasi fitur **wajib** mematuhi aturan di bawah ini tanpa penyimpangan tanpa persetujuan eksplisit.

---

## 2. Tech Stack & Aturan Kompatibilitas

### 2.1. PHP 7.3 (Strict Runtime)
- **Lingkungan Target:** Server XAMPP dengan PHP 7.3.
- **Batasan Sintaksis:**
  - DILARANG menggunakan fitur PHP 7.4+ (misal: *typed properties* pada class, *arrow functions* `fn() => ...`, *null coalescing assignment operator* `??=`, *spread operator* dalam array numeric unpacking).
  - DILARANG menggunakan fitur PHP 8.0+ (misal: *named arguments*, *attributes*, *constructor property promotion*, *union types*, *match expression*, *nullsafe operator* `?->`, str_contains() bawaan tanpa polyfill).
- **Composer & Dependensi:**
  - Setiap penambahan package composer baru WAJIB dicek constraint versinya agar mendukung `php: ^7.3`.

### 2.2. Laravel 8
- **Peran:** Framework backend utama untuk routing, controller, middleware, database ORM (Eloquent), dan templating server.
- **Konfigurasi Dependensi:**
  - Mengunci versi dependency yang kompatibel dengan PHP 7.3 (`laravel/framework: ^8.0`).
  - Tidak melakukan `composer update` tanpa parameter/konstrain yang aman untuk PHP 7.3.

### 2.3. Blade Templating Engine (SEO Priority)
- **Peran:** Render HTML di sisi server (Server-Side Rendering).
- **Ketentuan Penggunaan:**
  - WAJIB digunakan untuk seluruh halaman publik yang memerlukan SEO (Search Engine Optimization), seperti:
    - Landing Page Beranda (Home)
    - Profil Dinas (Visi Misi, Struktur Organisasi, Tugas & Fungsi)
    - Direktori Layanan Perizinan & Non-Perizinan
    - Regulasi / Produk Hukum (Perda, Perwali, UU)
    - Berita, Artikel & Pengumuman Resmi
    - Peluang & Potensi Investasi Kota Parepare
    - Halaman Kontak & Lokasi Pelayanan
  - Wajib menyertakan semantic HTML (`header`, `main`, `section`, `article`, `footer`, `h1`-`h6` hierarkis), Open Graph meta tags, dan JSON-LD Structured Data.

### 2.4. Vue.js (Interactive Non-SEO Components)
- **Peran:** Komponen interaktif di sisi klien (Client-Side Reactive Components).
- **Versi Terpilih:** Vue 2 (`vue@^2.6` + `vue-template-compiler`) untuk kompatibilitas maksimal dan stabil dengan Laravel Mix 5 / Webpack 4 pada PHP 7.3.
- **Ketentuan Penggunaan:**
  - HANYA digunakan pada bagian/widget yang TIDAK membutuhkan SEO, misalnya:
    - Simulasi / Kalkulator Retribusi & Investasi
    - Widget Tracking Status Berkas / Pengaduan secara realtime
    - Filter dinamis / Modal interaktif / Accordion data dinamis
    - Formulir interaktif dengan validasi realtime klien


### 2.5. Bootstrap + Tailwind CSS (Hybrid Frontend)
- **Peran:** Styling dan perancangan antarmuka antarmuka responsif.
- **Strategi Koeksistensi (Menghindari Konflik CSS):**
  - Bootstrap digunakan untuk komponen struktur dasar atau grid jika diperlukan.
  - Tailwind CSS digunakan untuk utilitas styling, modern typography, glassmorphism, spasing, dan detail micro-interactions.
  - Untuk mencegah `Preflight` Tailwind mereset atau merusak styling elemen bawaan Bootstrap, konfigurasi Tailwind wajib menonaktifkan preflight (`preflight: false`) atau menggunakan teknik scoping / prefix jika ditemukan tabrakan class.

### 2.6. Database MySQL
- **Peran:** Penyimpanan persisten data landing page.
- **Implementasi:**
  - Menggunakan Laravel Eloquent & Migrations.
  - Menyimpan data dinamis: daftar perizinan, persyaratan izin, SOP layanan, berita & galeri, dokumen regulasi, pengaduan/kontak masuk, dan statistik pelayanan.

---

## 3. Standar Kualitas & Desain

1. **Aset & Identitas Daerah:**
   - Mengusung identitas resmi Kota Parepare (warna identitas pemda, logo resmi Pemkot Parepare & DPMPTSP, maskot/ciri khas jika ada).
2. **Kecepatan & Performa:**
   - Minimalkan bundle script yang tidak perlu.
   - Kompresi gambar dan lazy-loading untuk aset multimedia.
3. **Aksesibilitas & User Experience (UX):**
   - Navigasi ramah pengguna (terutama masyarakat umum dan calon investor).
   - Tampilan responsif sempurna di perangkat Mobile, Tablet, dan Desktop.

---

## 4. Alur Kerja & Komunikasi

1. **Anti-Asumsi:** Jika terdapat spesifikasi, alur proses perizinan, atau kebutuhan modul yang belum jelas, WAJIB mengonfirmasi terlebih dahulu ke user sebelum implementasi.
2. **Validasi Kompatibilitas:** Setiap kode baru wajib divalidasi terhadap sintaks PHP 7.3 sebelum diaplikasikan.
3. **Dokumentasi Terpadu:** Perubahan arah pengembangan atau penambahan modul harus diperbarui di dalam dokumen ini (`rule.md`).
