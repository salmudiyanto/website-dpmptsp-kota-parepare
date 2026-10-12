# ISSUE: Standarisasi & Optimasi Responsivitas Landing Page DPMPTSP Kota Parepare

## 1. Ringkasan Eksekutif (Objective)
Tampilan landing page saat ini sudah memiliki pondasi desain yang baik, namun memerlukan penyesuaian agar **tampilan visual seragam, proporsional, dan adaptif** di setiap kategori perangkat:
- **Desktop:** Konsisten di berbagai ukuran monitor dan laptop (1366x768, 1440x900, 1920x1080 FHD, hingga ultrawide). Menggunakan alur scroll alami (tidak dipaksa 1 layar penuh), di mana gambar latar belakang difokuskan untuk area Hero Section, dan area di bawahnya transisi ke latar belakang jernih/putih.
- **Tablet:** Menggunakan menu hamburger untuk menjaga kerapian header, dengan tata letak kartu fitur format 2x2.
- **Mobile:** Rapi, mudah dibaca, gambar ditaruh di bawah blok teks Hero (Opsi A) agar tidak menutupi teks, serta 4 kartu fitur ditumpuk vertikal (*vertically stacked*) untuk penekanan informasi.
- **Header:** Tetap berada di posisi atas (*fixed*) dengan efek transisi/fade transparan yang mulus saat pengguna menggulir halaman ke bawah.

Dokumen ini disusun sebagai panduan kerja *high-level* untuk programmer atau model AI pelaksana agar implementasi terarah tanpa mengubah esensi desain utama.

---

## 2. Kategori Standar Viewport & Target Tampilan

### A. Tampilan Desktop (Large Screens: ≥ 1024px s/d 1920px+)
- **Target:** Tampilan elegan, proporsional, dan nyaman dibaca tanpa terpotong batas viewport.
- **Ketentuan Spesifikasi:**
  - Hero Section **memenuhi 100% seluruh tampilan awal layar desktop (full viewport / 100vh)**, dengan alur scroll vertikal alami untuk mengakses section di bawahnya.
  - Background `bg.jpeg` dialokasikan khusus sebagai latar belakang penuh **Hero Section** (posisi kanan-bawah).
  - Bagian di bawah Hero Section (area Feature Cards dan seterusnya) menggunakan latar belakang jernih atau putih bersih (`bg-white` / `bg-slate-50`).
  - Menu horizontal desktop aktif pada layar besar (≥ 1024px / breakpoint `lg`).
  - Header berstatus *fixed* di atas dengan efek fade/transparan saat di-scroll ke bawah.

### B. Tampilan Tablet (Medium Screens: 768px s/d 1023px)
- **Target:** Navigasi ringkas dan pembagian ruang yang lapang.
- **Ketentuan Spesifikasi:**
  - Menggunakan **menu hamburger** untuk navigasi (konsisten dengan mobile).
  - Lebar form pencarian dan tombol CTA proporsional dan mudah disentuh.
  - Feature Cards menggunakan format grid 2x2 yang simetris sebelum transisi ke mobile.

### C. Tampilan Mobile (Small Screens: 360px s/d 767px)
- **Target:** Fokus keterbacaan teks maksimal dan penonjolan fitur instansi.
- **Ketentuan Spesifikasi:**
  - **Penempatan Gambar (Opsi A):** Gambar `bg.jpeg` ditaruh di bawah teks Hero (di antara tombol CTA dan Feature Card) sebagai pemisah visual, sehingga teks 100% bebas dari tabrakan visual gambar.
  - Form pencarian dan tombol CTA disusun vertikal penuh (*full-width*).
  - **4 Feature Cards disusun bertumpuk vertikal (*vertically stacked*)** untuk menghighlight poin-poin keunggulan layanan secara jelas.

---

## 3. Rencana Kerja High-Level (Implementation Tasks)

### Task 1: Restrukturisasi Kontainer Halaman & Alur Scroll
- Ubah pembungkus utama dari `fixed` background seluruh layar menjadi kontainer alur vertikal bertingkat:
  - **Section 1 (Hero Wrapper):** Memuat Header + Hero Content. Pada desktop, background `bg.jpeg` menempel di sudut kanan-bawah. Memiliki tinggi proporsional sesuai konten.
  - **Section 2 (Features & Content Wrapper):** Menggunakan latar belakang jernih/putih (`bg-white`) yang mengalir secara vertikal alami.
- Pastikan tidak ada scrollbar horizontal (*overflow-x: hidden* pada level root).

### Task 2: Penanganan Gambar Hero Antar-Breakpoint
- **Desktop (≥ 1024px):** Gambar `bg.jpeg` berada di background sisi kanan-bawah area Hero tanpa mendesak teks di kiri.
- **Mobile (< 768px):** Gambar `bg.jpeg` dipindahkan menjadi elemen gambar di bawah tombol CTA (sebelum Feature Cards) dengan rasio aspek yang proporsional.

### Task 3: Harmonisasi Tipografi & Elemen Hero
- Atur skala ukuran font headline (*fluid typography* / responsif):
  - Mobile: Ukuran ringkas dan rapat (misal: 28px – 32px) agar tidak memenuhi seluruh layar ponsel.
  - Desktop: Ukuran tegas (44px – 54px) sesuai desain awal.
- Standarisasi ukuran dan padding Search Bar serta tombol CTA agar konsisten di setiap kategori layar.

### Task 4: Implementasi Vertically Stacked Feature Cards
- Pada mobile: Tampilkan 4 kartu secara vertikal penuh (1 kolom) dengan padding, ikon, dan teks deskripsi yang mudah dibaca.
- Pada tablet: Format 2 kolom x 2 baris yang seimbang.
- Pada desktop: Format 4 kolom sejajar dengan garis pemisah (divider) elegan di atas latar belakang putih/jernih.

### Task 5: Optimasi Header Sticky/Fixed & Animasi Fade saat Scroll
- Jadikan header berada di posisi `fixed top-0` dengan z-index tinggi.
- Tambahkan pendeteksi scroll ringan (JavaScript) untuk memberikan efek transisi/fade menjadi lebih transparan (atau latar kaca/glassmorphism) ketika pengguna menggulir halaman ke bawah.
- Terapkan tombol menu hamburger untuk perangkat mobile dan tablet (< 1024px).

---

## 4. Kriteria Keberhasilan (Acceptance Criteria)

1. **Bebas Horizontal Scroll:** Tidak ada elemen yang menyebabkan scrollbar horizontal di seluruh lebar layar (360px – 1920px+).
2. **Scroll Vertikal Alami:** Halaman dapat digulir dengan nyaman; batas antara Hero dan konten bawah (background putih/jernih) terlihat rapi dan mulus.
3. **Keterbacaan Teks Mutlak:** Di mobile dan tablet, tidak ada bagian teks yang tertumpuk atau tersamar oleh gambar latar belakang.
4. **Header Fixed Adaptif:** Header tetap berada di atas saat di-scroll dengan efek animasi fade transparan yang halus.
5. **Navigasi Tablet & Mobile Seragam:** Menu hamburger aktif konsisten di tablet (< 1024px) dan mobile.
6. **Highlight Feature Card:** Keempat kartu fitur tampil kokoh dan terpisah jelas secara vertikal di perangkat ponsel.

---

## 5. Status Keputusan & Klarifikasi (Semua Keputusan Final)

Seluruh poin desain dan arsitektur telah terkonfirmasi secara lengkap:
1. **Perilaku Scroll:** ✅ Halaman menggunakan scroll vertikal alami (tidak dipaksa 1 layar/100vh).
2. **Latar Belakang:** ✅ Gambar latar belakang khusus untuk Hero Section, section bawahnya menggunakan warna jernih/putih.
3. **Navigasi Tablet:** ✅ Menggunakan menu hamburger untuk tablet (< 1024px).
4. **Feature Cards Mobile:** ✅ Disusun bertumpuk vertikal (*vertically stacked*) untuk menonjolkan fitur.
5. **Perilaku Header:** ✅ Fixed di bagian atas dengan animasi fade transparan saat pengguna menggulir halaman ke bawah.
6. **Penempatan Gambar di Mobile:** ✅ Menggunakan Opsi A (gambar diposisikan di bawah tombol CTA, sebelum Feature Card).

> **Status Dokumen:** **SIAP DIEKSEKUSI (READY FOR IMPLEMENTATION)**  
> *Tidak ada pertanyaan baru yang tersisa. Seluruh persyaratan teknis dan visual telah lengkap dan jelas.*
