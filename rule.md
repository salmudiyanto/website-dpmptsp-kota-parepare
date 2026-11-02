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
- **Versi Terpilih:** Vue 2 (`vue@^2.6` + `vue-template-compiler`) dikompilasi melalui **Laravel Mix 6** (`laravel-mix@^6.0` / Webpack 5) menggunakan `mix.vue({ version: 2 })` untuk performa build cepat dan kompatibilitas stabil.
- **Ketentuan Penggunaan:**
  - HANYA digunakan pada bagian/widget yang TIDAK membutuhkan SEO, misalnya:
    - Pengecek Persyaratan Izin interaktif (filter dinamis & search)
    - Peta Potensi Investasi interaktif (Leaflet + OpenStreetMap lazy loaded)
    - Modal interaktif / Accordion data dinamis
    - Simulasi / Kalkulator & form reaktif

### 2.5. Bootstrap + Tailwind CSS (Hybrid Frontend)
- **Peran:** Styling dan perancangan antarmuka responsif.
- **Metode Kompilasi:** Tailwind CSS dikompilasi secara lokal via PostCSS dan Laravel Mix 6 (`mix.postCss()`) ke `public/css/app.css` menggantikan penggunaan script CDN browser.
- **Strategi Koeksistensi (Menghindari Konflik CSS):**
  - Bootstrap dapat digunakan untuk komponen struktur dasar atau grid jika diperlukan.
  - Tailwind CSS digunakan untuk utilitas styling, modern typography, glassmorphism, spasing, dan detail micro-interactions.
  - Untuk mencegah `Preflight` Tailwind mereset atau merusak styling elemen bawaan Bootstrap, konfigurasi Tailwind wajib menonaktifkan preflight (`corePlugins: { preflight: false }`) atau menerapkan prefix/scoping jika ditemukan tabrakan class.

### 2.6. Database MySQL
- **Peran:** Penyimpanan persisten data landing page.
- **Implementasi:**
  - Menggunakan Laravel Eloquent & Migrations.
  - Menyimpan data dinamis: daftar perizinan, persyaratan izin, SOP layanan, berita & galeri, dokumen regulasi, pengaduan/kontak masuk, dan statistik pelayanan.

---

---

## 3. Design System & Standar Tampilan Antarmuka (UI/UX)

Untuk menjaga konsistensi visual dan pengalaman pengguna di seluruh halaman publik dan modul DPMPTSP, pengembangan UI wajib berpedoman pada token desain berikut:

### 3.1. Tipografi (Typography)
- **Primary Font Family:** `Plus Jakarta Sans` (Google Fonts).
  - *Weights yang digunakan:* `400` (Regular), `500` (Medium), `600` (Semi-Bold), `700` (Bold), `800` (Extra-Bold).
  - *Font Fallback:* `system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`.
  - *Implementasi Tailwind / CSS:*
    ```js
    fontFamily: {
      sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
    }
    ```
- **Hierarki & Skala Tipografi:**
  - **H1 (Hero Headline):** `text-3xl sm:text-4xl md:text-5xl lg:text-[52px] font-extrabold tracking-tight leading-[1.2] sm:leading-[1.16]` (Warna: Slate 900 / Brand Dark `#1E293B`).
  - **Subheadline / Body Lead:** `text-sm sm:text-base md:text-lg text-slate-600 leading-relaxed`.
  - **H2 (Card Titles / Section Titles):** `text-base sm:text-lg md:text-xl font-bold tracking-tight text-slate-900`.
  - **Body / Caption:** `text-xs sm:text-[13px] text-slate-500 leading-snug`.

---

### 3.2. Palet Warna (Color Palette & Tokens)
Seluruh komponen harus mengacu pada token warna resmi berikut:

| Token Warna | Nilai Hex | Tailwind / Class | Penggunaan & Konteks |
| :--- | :--- | :--- | :--- |
| **Brand Blue (Primary)** | `#0B57D0` | `bg-[#0B57D0]`, `text-[#0B57D0]` | Warna utama identitas perizinan, tombol CTA primer, badge, dan icon primer. |
| **Brand Blue Dark (Hover)** | `#0842A0` | `hover:bg-[#0842A0]` | State hover untuk tombol primer dan link aktif. |
| **Brand Blue Light (Soft)** | `#E8F0FE` | `bg-[#E8F0FE]`, `text-blue-700` | Background tag/pill lembut, highlight, badge informasi. |
| **Brand Yellow (Accent)** | `#F9B219` | `text-[#F9B219]`, `bg-[#F9B219]` | Aksen keemasan/kuning khas Parepare, ornamen bintang/sparkle, elemen penarik perhatian. |
| **Dark Neutral (Heading)** | `#1E293B` | `text-slate-900`, `text-slate-800` | Warna teks judul (heading), label input form, dan teks berbobot tebal. |
| **Muted Neutral (Body)** | `#64748B` | `text-slate-600`, `text-slate-500` | Warna teks deskripsi, paragraf, placeholder, dan caption. |
| **Border / Divider** | `#F1F5F9` | `border-slate-100`, `border-slate-200` | Garis batas kartu, pemisah kolom (*divide-x*), dan border input. |

#### Warna Aksen Kategori / Fitur Layanan:
- **Cepat & Mudah:** Biru Primer (`bg-blue-600 text-white`).
- **Transparan:** Amber/Gold (`bg-amber-50 text-amber-600 border-amber-200/60`).
- **Terintegrasi:** Indigo (`bg-indigo-50 text-indigo-700 border-indigo-200/60`).
- **Dukung Investasi:** Emerald/Hijau (`bg-emerald-50 text-emerald-600 border-emerald-200/60`).

---

### 3.3. Gaya Tombol (Button Styles & Interactive States)

Setiap tombol pada antarmuka harus menggunakan salah satu varian style standar berikut:

#### 1. Primary CTA Button (Tombol Tindakan Utama)
- **Tujuan:** Aksi prioritas tertinggi (misal: *"Ajukan Perizinan Online"*).
- **Spesifikasi:**
  - **Latar & Teks:** `bg-[#0B57D0] text-white font-semibold text-sm sm:text-[15px]`.
  - **Padding & Bentuk:** `px-6 py-3.5 rounded-xl` (untuk CTA form/hero) atau `px-5 py-2.5 rounded-full` (untuk tombol navigasi seperti *Login*).
  - **Shadow & Transisi:** `shadow-md hover:shadow-lg transition duration-200`.
  - **Hover & Active:** `hover:bg-[#0842A0] active:scale-[0.98]`.
  - **Micro-interactions:** Ikon panah bergeser ke kanan saat hover (`group-hover:translate-x-1`).
  - **Aksesibilitas:** `focus:outline-none focus:ring-2 focus:ring-blue-600`.

#### 2. Secondary / Outlined Button (Tombol Pilihan Kedua)
- **Tujuan:** Aksi pendamping yang tidak menyaingi CTA utama (misal: *"Lihat Peluang Investasi"*).
- **Spesifikasi:**
  - **Latar & Teks:** `bg-white/95 hover:bg-white text-[#0B57D0] font-semibold text-sm sm:text-[15px]`.
  - **Border:** `border border-slate-200 hover:border-blue-300`.
  - **Padding & Bentuk:** `px-6 py-3.5 rounded-xl`.
  - **Shadow & Transisi:** `shadow-sm hover:shadow transition duration-200`.
  - **Hover State:** `hover:bg-slate-50/80`.
  - **Aksesibilitas:** `focus:outline-none focus:ring-2 focus:ring-blue-500`.

#### 3. Action Icon / Search Pill Button (Tombol Aksi Ikon)
- **Tujuan:** Tombol submit pencarian atau aksi cepat berbentuk bulat.
- **Spesifikasi:**
  - **Dimensi:** `w-9 h-9 sm:w-11 sm:h-11 rounded-full shrink-0 flex items-center justify-center`.
  - **Latar & Ikon:** `bg-[#0B57D0] hover:bg-[#0842A0] text-white shadow-md`.
  - **Active State:** `active:scale-95 transition transform focus:outline-none focus:ring-2 focus:ring-blue-400`.

#### 4. Ghost / Navigation Link Button
- **Tujuan:** Menu header dan navigasi bar.
- **Spesifikasi:**
  - **Desktop:** `text-sm font-medium text-slate-700 hover:text-blue-700 transition-colors`. Indikator aktif menggunakan border bawah `border-b-2 border-blue-600 text-blue-700 pb-1`.
  - **Mobile:** `px-3 py-2 text-sm font-medium hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors`.

---

### 3.4. Sistem Layout, Glassmorphism & Kartu Fitur (Feature Cards)
1. **Latar Belakang Hero Terpadu:**
   - Feature Cards merupakan bagian dari Hero Section dan diletakkan melayang di atas gambar latar (`bg.webp`), memanfaatkan aksen gelombang bawah.
   - Kontainer hero menggunakan layout vertikal dinamis: `min-h-screen flex flex-col justify-between`.
2. **Glassmorphism Style:**
   - Wadah Feature Cards menggunakan `bg-white/95 backdrop-blur-md rounded-2xl md:rounded-3xl p-5 sm:p-7 border border-white/80`.
   - Bayangan kartu (*custom glow*): `box-shadow: 0 15px 35px -5px rgba(11, 87, 208, 0.07), 0 5px 15px -3px rgba(0, 0, 0, 0.04)`.
3. **Responsivitas Grid:**
   - Mobile (< 640px): 1 Kolom vertikal (*vertically stacked*).
   - Tablet (640px - 1023px): 2 Kolom (*grid-cols-2*).
   - Desktop (>= 1024px): 4 Kolom (*grid-cols-4*) dengan garis pembatas halus (`divide-x divide-slate-100`).

---

## 4. Standar Kualitas & Alur Kerja

1. **Aset & Identitas Daerah:**
   - Mengusung identitas resmi Kota Parepare (warna identitas pemda, logo resmi Pemkot Parepare & DPMPTSP).
2. **Kecepatan & Performa:**
   - Format gambar modern web (`.webp`) dengan kompresi optimal.
   - Menghindari render-blocking script yang tidak esensial.
3. **Anti-Asumsi & Komunikasi:**
   - Jika terdapat spesifikasi, alur proses perizinan, atau kebutuhan modul yang belum jelas, WAJIB mengonfirmasi terlebih dahulu ke user sebelum eksekusi.
4. **Validasi Kompatibilitas:**
   - Setiap kode backend wajib mematuhi batasan PHP 7.3.
5. **Dokumentasi Terpadu:**
   - Setiap pembaruan standar UI/UX atau alur teknis wajib dicatat dan diperbarui dalam dokumen ini (`rule.md`).
