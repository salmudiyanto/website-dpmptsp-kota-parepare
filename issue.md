# Rancangan Pengembangan: Fitur Modal Pengumuman Besar (Gambar & Video) pada Halaman Utama & Admin CMS

## 1. Tujuan Pengembangan
Menambahkan fitur **Pop-up / Modal Pengumuman** berukuran besar (menutupi hampir seluruh layar) yang otomatis muncul saat pengunjung membuka **Halaman Utama (Beranda)** DPMPTSP Kota Parepare. Fitur ini dikelola sepenuhnya melalui menu khusus di **Admin CMS**, mendukung konten berupa **Gambar** maupun **Video (Upload MP4 / Link YouTube)**, dapat diaktifkan atau dinonaktifkan kapan saja, serta mendukung tampilan *slider/carousel* apabila terdapat lebih dari satu pengumuman yang aktif bersamaan.

---

## 2. Spesifikasi Tampilan & Perilaku di Halaman Utama (Publik)

### A. Desain & Ukuran Modal Pengumuman
- **Ukuran Layar**: Modal tampil di tengah layar dengan ukuran besar yang proporsional (**menutupi hampir seluruh layar / *near-fullscreen***, misalnya sekitar 85%–90% area pandang layar pada desktop maupun mobile) dengan latar belakang gelap transparan (*backdrop blur/overlay*).
- **Konten Media Utama**:
  - **Jika Berupa Gambar**: Menampilkan poster/spanduk pengumuman dengan resolusi penuh dan proporsional agar teks di dalam gambar tetap terbaca jelas.
  - **Jika Berupa Video**: Menampilkan pemutar video (*video player*) untuk file `.mp4` yang diunggah atau pemutar *embed* YouTube yang responsif.
- **Informasi & Navigasi Pendukung di Dalam Modal**:
  - **Judul Pengumuman (Opsional)**: Ditampilkan secara rapi di bagian atas atau bawah media.
  - **Tombol / Tautan Aksi (Opsional)**: Jika admin mengisi link tujuan, tersedia tombol aksi (misal: *"Lihat Selengkapnya"*) atau gambar dapat diklik langsung menuju halaman tersebut.
  - **Mode Slider / Carousel**:
    - Jika hanya ada **1 pengumuman aktif**, modal menampilkan pengumuman tersebut secara tunggal.
    - Jika terdapat **lebih dari 1 pengumuman aktif**, modal otomatis menyediakan tombol navigasi **Sebelumnya / Selanjutnya (Panah Kiri-Kanan)** serta indikator titik (*dots*) agar pengunjung dapat menggeser dan melihat seluruh pengumuman yang aktif.
    - Jika tidak ada pengumuman yang berstatus aktif, maka modal **tidak akan muncul** sama sekali di halaman utama.

### B. Kontrol Penutupan & Kenyamanan Pengunjung
- **Tombol Tutup (X)**: Tombol tutup yang jelas dan mudah dijangkau di pojok kanan atas modal (atau klik di luar area modal) untuk menutup pengumuman. Saat modal ditutup atau berpindah slide, video yang sedang berjalan wajib berhenti (*pause*) otomatis agar suaranya tidak terus berbunyi di latar belakang.
- **Opsi "Jangan Tampilkan Lagi Hari Ini"**:
  - Di bagian bawah modal disediakan kotak centang (*checkbox*) bertuliskan **"Jangan tampilkan lagi hari ini"**.
  - Selama opsi tersebut tidak dicentang, modal akan muncul setiap kali halaman utama dibuka. Namun jika pengunjung mencentangnya lalu menutup modal, sistem akan mengingat pilihan tersebut di browser pengunjung sehingga modal tidak muncul lagi hingga keesokan harinya.

---

## 3. Rancangan Penyimpanan Data (Database)

Menyiapkan tabel penyimpanan baru di database khusus untuk menyimpan daftar pengumuman dengan atribut informasi berikut:
- **Judul Pengumuman** (teks judul/keterangan singkat, boleh dikosongkan jika hanya ingin menampilkan poster/video murni).
- **Tipe Media** (pilihan: *Gambar*, *Video Upload MP4*, atau *Video YouTube*).
- **File Media / Tautan YouTube** (menyimpan lokasi file gambar/video yang diunggah, atau alamat URL YouTube).
- **Tautan Tujuan / Link Aksi & Teks Tombol** (opsional, alamat URL jika pengumuman ingin diarahkan ke halaman tertentu).
- **Urutan Tampil** (angka urutan prioritas tampil pada slider).
- **Status Aktif (On/Off)** (penanda apakah pengumuman sedang ditayangkan atau disembunyikan).
- **Waktu Dibuat & Diperbarui**.

---

## 4. Rancangan Menu Pengelolaan di Admin CMS

Menambahkan menu baru bernama **"Pengumuman"** pada bilah menu samping (*Sidebar*) di Admin CMS (pada kelompok menu *Publikasi & Media* atau *Utama*):

### A. Halaman Daftar Pengumuman
- Menampilkan tabel daftar seluruh pengumuman yang pernah dibuat oleh Admin.
- Setiap baris menampilkan: Pratinjau Singkat (Thumbnail Gambar / Ikon Video), Judul Pengumuman, Jenis Media (*Gambar / Video MP4 / YouTube*), Urutan Tampil, serta **Status Tayang (Aktif / Nonaktif)**.
- **Tombol Sakelar Cepat (Toggle Aktif / Nonaktif)**:
  - Admin dapat langsung mengaktifkan atau menonaktifkan pengumuman dengan mudah dari halaman daftar maupun dari halaman edit.
- Menyediakan tombol **Tambah Pengumuman Baru**, **Edit**, dan **Hapus**.

### B. Formulir Tambah & Edit Pengumuman
Formulir dibuat sederhana dan menyesuaikan isian berdasarkan jenis media yang dipilih Admin:
1. **Judul Pengumuman** (Opsional).
2. **Pilih Jenis Media Pengumuman**:
   - **Gambar**: Menampilkan kolom unggah (*upload*) file gambar (JPG/PNG/WEBP).
   - **Video Upload (File Lokal)**: Menampilkan kolom unggah (*upload*) file video (`.mp4`).
   - **Video YouTube**: Menampilkan kolom isian tautan/URL video YouTube.
3. **Tautan Tujuan & Label Tombol (Opsional)**: Diisi apabila Admin ingin menyertakan tombol tautan menuju halaman/situs tertentu.
4. **Urutan Tampil**: Mengatur pengumuman mana yang tampil lebih dulu jika ada beberapa pengumuman aktif.
5. **Status Pengumuman**: Pilihan **Aktifkan (Tampilkan di Halaman Utama)** atau **Nonaktifkan (Sembunyikan)**.

---

## 5. Kriteria Selesai (Acceptance Criteria)
1. [ ] Tersedia menu **"Pengumuman"** pada sidebar Admin CMS untuk menambah, mengubah, menghapus, serta mengaktifkan/menonaktifkan pengumuman.
2. [ ] Admin dapat membuat pengumuman berjenis **Gambar**, **Upload Video (.mp4)**, maupun **Tautan YouTube**, lengkap dengan opsi Judul dan Link Tujuan.
3. [ ] Saat ada minimal 1 pengumuman berstatus **Aktif**, Halaman Utama (`/`) otomatis menampilkan **Modal Pengumuman berukuran hampir satu layar penuh** ketika dibuka.
4. [ ] Jika terdapat lebih dari 1 pengumuman berstatus **Aktif**, modal dapat menampilkan pengumuman-pengumuman tersebut secara bergantian menggunakan navigasi **Slider / Carousel**.
5. [ ] Jika seluruh pengumuman berstatus **Nonaktif** di Admin CMS, maka Halaman Utama tidak menampilkan modal apa pun.
6. [ ] Modal dilengkapi tombol **Tutup (X)** dan opsi centang **"Jangan tampilkan lagi hari ini"** yang berfungsi dengan baik, serta menghentikan pemutaran video saat modal ditutup.
