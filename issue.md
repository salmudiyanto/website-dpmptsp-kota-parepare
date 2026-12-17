# Rencana Perubahan: Halaman Pengaduan (Statistik dan Tindak Lanjut Pengaduan)

> Dokumen ini adalah rencana tingkat tinggi. Rencana sebelumnya (album galeri) tersimpan di riwayat git.

## 1. Tujuan

Halaman `/pengaduan` saat ini hanya berisi form aduan. Halaman ini dikembangkan agar juga menampilkan:

1. **Statistik pengaduan**: jumlah pengaduan yang masuk dan jenis pengaduannya.
2. **Status tindak lanjut**: proses, selesai, atau tidak dapat ditindaklanjuti.
3. **Jumlah dan persentase penanganan** pengaduan.
4. **Tabel tindak lanjut pengaduan** yang diisi admin satu per satu dari **semua kanal** (online maupun offline).

## 2. Kondisi Saat Ini

- Form publik: `resources/views/pages/pengaduan.blade.php`, controller `App\Http\Controllers\ComplaintController` (route `pengaduan` dan `pengaduan.store`).
- Aduan dari form disimpan di tabel `complaints` (model `App\Models\Complaint`) dengan status `menunggu` atau `dijawab`. Admin menjawab lewat `App\Http\Controllers\Admin\ComplaintController` (role `pengaduan` dan superadmin) dan jawaban dikirim ke email atau WhatsApp pengadu.
- Menu admin "Pengaduan" ada di `resources/views/layouts/admin.blade.php`.
- Komponen tampilan yang bisa dipakai ulang: `<x-page-header>`, `<x-section-header>`.
- Fitur serupa yang bisa dijadikan contoh pola CRUD admin: Pusat Unduhan (`Download`) dan Pengumuman (`Announcement`) beserta view di `resources/views/admin/`.

## 3. Keputusan yang Sudah Disepakati

| Hal | Keputusan |
| :-- | :-- |
| Sumber data | **Tabel baru yang terpisah** dari `complaints`. Diisi manual oleh admin dari semua kanal. |
| Tabel `complaints` dan form publik | **Tidak diubah**. Aduan dari form web tetap dikelola di menu Pengaduan yang ada. Tidak ada sinkronisasi otomatis ke tabel baru. |
| Privasi | **Nama lengkap tampil** di halaman publik. Kontak (email, WhatsApp) tidak disimpan di tabel baru. |
| Status | Tiga nilai: **Proses**, **Selesai**, **Tidak dapat ditindaklanjuti**. |
| Isian jenis izin, jenis pengaduan, instansi, kanal | **Teks bebas** yang diisi admin (bukan master data). |
| Cara input | Admin mengisi **satu per satu** lewat form admin, atau **mengunggah file CSV** untuk banyak data sekaligus (bagian 7). |

### Asumsi yang perlu dikonfirmasi pemilik proyek sebelum dikerjakan

Jawaban pemilik proyek belum menjelaskan hal berikut. Rencana ini memakai nilai bawaan di kolom kanan. Ubah bagian ini jika tidak sesuai.

| Hal | Nilai bawaan |
| :-- | :-- |
| Kolom "progres" | **Sama dengan status** (tiga nilai di atas), tampil sebagai lencana berwarna. Bukan persentase 0-100. |
| Definisi "persentase penanganan" | **Selesai / total pengaduan**. Persentase tiap status (proses, selesai, tidak dapat ditindaklanjuti) juga ditampilkan. |
| Semua baris langsung tampil di publik | **Ya**, tanpa tanda "boleh dipublikasikan" per baris. Admin bertanggung jawab atas isi yang diketik karena nama lengkap dan isi aduan tampil. |
| Rentang statistik | **Seluruh data**, dengan pilihan filter tahun. |
| Impor CSV: jika ada baris yang salah | **Semua-atau-tidak-sama-sekali**: satu baris salah berarti tidak ada yang disimpan, dan admin diberi daftar baris yang salah. |
| Impor CSV: data ganda | **Tidak dideteksi**. File yang sama diunggah dua kali akan menggandakan data. Admin diberi peringatan di halaman impor. |
| Impor CSV: batas file | Maksimal **1.000 baris** dan **2 MB** per unggahan. |

## 4. Aturan Wajib (Proyek Ini)

- PHP **7.3 strict**: tanpa arrow function, typed property, `match`, named argument, `?->`.
- Skrip di halaman publik wajib di `@push('scripts')` dan dijalankan **setelah Vue mount** (Vue 2 membuat ulang DOM di `#app` sehingga listener inline hilang). Contoh yang sudah benar: skrip paginasi/filter di `resources/views/sections/unduhan.blade.php` dan lightbox di `resources/views/pages/galeri-detail.blade.php`.
- Kelas Tailwind baru butuh rebuild `public/css/app.css` (`npm run prod`). Hasil build ikut di-commit.
- Halaman publik ditulis SSR dengan HTML semantik (heading berurutan, `<table>` dengan `<caption>`, `<th scope>`).
- Isi pengaduan dan tindak lanjut adalah teks dari admin. Selalu ditampilkan dengan `{{ }}` (escape), dan baris baru lewat `nl2br(e(...))`.
- **Test ditulis tetapi tidak dijalankan** kecuali pemilik proyek meminta. Jika dijalankan, hanya di database berakhiran `_test` setelah `public/uploads` dicadangkan.

## 5. Struktur Data

Satu migration baru membuat tabel (nama usulan `complaint_follow_ups`, model `ComplaintFollowUp`):

| Kolom | Tipe | Keterangan |
| :-- | :-- | :-- |
| `id` | bigint | |
| `tanggal_masuk` | date | wajib |
| `nama` | string 150 | wajib |
| `jenis_izin` | string 150 | wajib |
| `jenis_pengaduan` | string 100 | wajib |
| `isi_pengaduan` | text | wajib |
| `tindak_lanjut` | text, nullable | balasan atau tindak lanjut |
| `instansi` | string 150, nullable | instansi yang bertanggung jawab |
| `kanal` | string 100 | wajib (mis. Website, WhatsApp, Telepon, Datang langsung) |
| `tanggal_selesai` | date, nullable | |
| `status` | string 30 | `proses` (bawaan), `selesai`, `tidak_dapat_ditindaklanjuti` |
| `created_at`, `updated_at` | timestamp | |

Aturan model:
- Konstanta status dan label tampilannya didefinisikan di model (satu tempat saja).
- Index pada `status` dan `tanggal_masuk` karena dipakai untuk statistik dan urutan.
- Teks bebas dirapikan sebelum disimpan (`trim`, spasi ganda dibuang), dan saat dikelompokkan untuk statistik dibandingkan tanpa membedakan huruf besar kecil (agar "Pelayanan" dan "pelayanan" tidak jadi dua baris).

## 6. Admin: Kelola Tindak Lanjut Pengaduan

1. Menu baru "Tindak Lanjut Pengaduan" di sidebar admin, tepat di bawah menu "Pengaduan". Hak akses sama: role `pengaduan` dan superadmin.
2. Halaman daftar: tabel dengan pencarian (nama, isi pengaduan), filter status dan tahun, paginasi, tombol ubah dan hapus. Hapus memakai konfirmasi.
3. Form tambah dan ubah berisi semua kolom di bagian 5. Isian teks bebas (jenis izin, jenis pengaduan, instansi, kanal) diberi **saran isian dari nilai yang pernah dipakai** (elemen `<datalist>`), agar penulisan konsisten tanpa membatasi admin.
4. Validasi:
   - Kolom wajib sesuai tabel di bagian 5; `tanggal_masuk` tidak boleh di masa depan.
   - Status `selesai` mewajibkan `tindak_lanjut` dan `tanggal_selesai`.
   - Status `tidak_dapat_ditindaklanjuti` mewajibkan `tindak_lanjut` (alasan). `tanggal_selesai` boleh diisi.
   - `tanggal_selesai`, bila diisi, tidak boleh lebih awal dari `tanggal_masuk`.
   - Status `proses` boleh tanpa `tindak_lanjut` dan tanpa `tanggal_selesai`.
5. Pesan validasi dan pesan sukses dalam Bahasa Indonesia, mengikuti gaya form admin lain.

## 7. Admin: Impor Data dari CSV

Tujuan: admin dapat memasukkan banyak data lama (mis. rekap dari kanal offline) tanpa mengetik satu per satu.

1. Di halaman daftar admin ada tombol **"Impor CSV"** yang membuka halaman/kotak impor berisi:
   - Penjelasan singkat format, peringatan data ganda, dan batas file.
   - Tombol **"Unduh Template CSV"**: file contoh berisi baris judul kolom dan satu baris contoh.
   - Isian pilih file dan tombol **"Impor"** dengan animasi memproses (mengikuti pola tombol simpan di form berita/galeri).
2. **Kolom CSV** (urutan dan nama judul kolom tetap, sama dengan template): `tanggal_masuk, nama, jenis_izin, jenis_pengaduan, isi_pengaduan, tindak_lanjut, instansi, kanal, tanggal_selesai, status`.
3. **Toleransi format** agar mudah dibuat di Excel:
   - Pemisah kolom koma atau titik koma (dideteksi otomatis dari baris judul). Encoding UTF-8, dengan atau tanpa BOM.
   - Tanggal boleh `YYYY-MM-DD` atau `DD/MM/YYYY`. Kolom tanggal boleh kosong hanya untuk `tanggal_selesai`.
   - `status` boleh ditulis tanpa membedakan huruf besar kecil: `proses`, `selesai`, `tidak dapat ditindaklanjuti` (juga `tidak_dapat_ditindaklanjuti`). Kosong dianggap `proses`.
   - Baris yang seluruhnya kosong dilewati. Spasi di awal dan akhir dibuang.
4. **Validasi tiap baris memakai aturan yang sama dengan form admin** (bagian 6). Gunakan satu sumber aturan, jangan menulis ulang dua versi. Pesan kesalahan menyebut **nomor baris** dan **nama kolom**, mis. "Baris 7: kolom tanggal_selesai tidak boleh lebih awal dari tanggal_masuk".
5. **Penyimpanan semua-atau-tidak-sama-sekali**: semua baris divalidasi dulu. Jika ada satu kesalahan, tidak ada yang disimpan dan halaman menampilkan daftar kesalahan (maksimal 20 pertama, ditambah jumlah sisanya). Jika semua valid, simpan dalam satu transaksi database.
6. Setelah berhasil, kembali ke daftar dengan pesan "N data berhasil diimpor".
7. File CSV **tidak disimpan** di server; cukup dibaca saat itu juga. Bacalah file dengan `fgetcsv` (PHP bawaan), tanpa library baru.
8. Akses hanya role `pengaduan` dan superadmin. Unduhan template juga dilindungi hak akses yang sama.
9. File terlalu besar (melebihi batas PHP) ditangani pesan ramah seperti yang sudah ada di `app/Exceptions/Handler.php`, bukan halaman error.

## 8. Halaman Publik `/pengaduan`

Urutan section (form tetap di atas agar tidak mengganggu pengguna yang ingin mengadu), dengan tautan anchor di bagian atas halaman menuju "Formulir", "Statistik", dan "Tindak Lanjut":

1. **Formulir pengaduan**: tidak berubah.
2. **Statistik pengaduan** (data dihitung di controller, bukan di Blade):
   - Kartu ringkas: total pengaduan masuk, jumlah dan persentase **Selesai**, **Proses**, **Tidak dapat ditindaklanjuti**.
   - Bar persentase penanganan (selesai dari total), dibuat dengan CSS biasa tanpa library chart.
   - Rincian **jenis pengaduan**: daftar jenis beserta jumlah dan persentase, diurutkan dari terbanyak.
   - Filter tahun (tautan, bukan JavaScript) yang memengaruhi statistik dan tabel.
   - Kondisi data kosong: tampilkan pesan "Belum ada data" tanpa error dan tanpa pembagian dengan nol.
3. **Tabel tindak lanjut**:
   - Kolom di tabel utama (diringkas agar tidak terlalu lebar): **Tanggal Masuk, Nama, Jenis Izin, Jenis Pengaduan, Status, tombol Detail**.
   - Tombol **Detail** membuka kotak dialog (modal) berisi semua kolom: tanggal masuk, nama, jenis izin, jenis pengaduan, isi pengaduan, balasan/tindak lanjut, instansi yang bertanggung jawab, kanal, tanggal selesai, dan progres (status).
   - Paginasi 10 baris per halaman, pencarian, dan filter status. Urutan: tanggal masuk terbaru dulu.
   - Di layar ponsel, tabel boleh digulir ke samping di dalam wadahnya sendiri. Halaman tidak boleh bergeser ke samping.
   - Modal wajib bisa ditutup dengan tombol, klik di luar kotak, dan tombol Esc, serta fokus dikembalikan ke tombol Detail.
   - Data untuk modal diambil dari atribut `data-*` pada tombol (cukup satu modal yang diisi ulang), bukan satu modal per baris.

SEO: judul dan meta description halaman diperbarui agar menyebut transparansi tindak lanjut pengaduan.

## 9. Dokumentasi

- Tambahkan bagian singkat di `README.md`: fungsi tabel tindak lanjut, siapa yang mengelola, bahwa tabel ini terpisah dari `complaints`, dan format impor CSV.
- Buat berkas catatan perubahan database (pola seperti `perubahan-database.md` sebelumnya) berisi migration baru, agar bisa diterapkan ke database production.

## 10. Pengujian

Tulis test otomatis (jangan dijalankan kecuali diminta pemilik proyek) mengikuti pola test yang sudah ada (`tests/Feature/Admin/CrudAdminTestCase.php`, `tests/Feature/Admin/ComplaintAdminTest.php`):

- Admin: akses hanya role `pengaduan` dan superadmin (role lain ditolak), tambah, ubah, hapus, aturan validasi status di bagian 6.
- Impor CSV: file valid (pemisah koma dan titik koma, BOM, dua format tanggal) tersimpan semua; satu baris salah membuat **tidak ada** yang tersimpan dan pesan menyebut nomor baris; header salah ditolak; file kosong, melebihi 1.000 baris, atau bukan CSV ditolak; template dapat diunduh; role lain ditolak.
- Publik: `/pengaduan` menampilkan statistik dan tabel; filter tahun dan status; kondisi data kosong; persentase benar.
- Form aduan lama tetap berfungsi dan tidak menambah baris di tabel baru.

### Uji manual oleh pemilik proyek

1. Tambah 4-5 data dengan status berbeda dan jenis pengaduan berbeda lewat admin.
2. Buka `/pengaduan`: angka kartu, persentase, rincian jenis, dan tabel sesuai data.
3. Klik Detail pada beberapa baris: semua kolom tampil benar, modal bisa ditutup dengan tiga cara.
4. Coba filter tahun, filter status, pencarian, dan paginasi.
5. Unduh template CSV, isi beberapa baris di Excel (simpan sebagai CSV), lalu impor: semua baris masuk. Coba lagi dengan satu baris yang sengaja salah (mis. status ngawur): tidak ada yang masuk dan pesan menyebut nomor barisnya.
6. Kirim satu aduan lewat form: tetap berhasil dan tidak muncul di tabel tindak lanjut.
7. Buka di lebar ponsel (sekitar 400px): tidak ada geser ke samping pada halaman.

## 11. Di Luar Cakupan

- Impor langsung dari file Excel (.xlsx); hanya CSV. Deteksi data ganda, pratinjau sebelum impor, dan ekspor data ke CSV.
- Sinkronisasi otomatis dari tabel `complaints` ke tabel baru.
- Tanda "boleh dipublikasikan" per baris atau penyamaran nama (bisa jadi tahap berikutnya bila diperlukan).
- Master data jenis pengaduan, kanal, dan instansi.
- Grafik interaktif, ekspor laporan, dan notifikasi ke pengadu.

## 12. Kriteria Selesai

- [ ] Asumsi di bagian 3 sudah dikonfirmasi atau diubah oleh pemilik proyek.
- [ ] Migration dan model tabel tindak lanjut ada, dan migration bisa di-`down()`.
- [ ] Admin dapat menambah, mengubah, mencari, memfilter, dan menghapus data dengan validasi di bagian 6.
- [ ] Impor CSV dan unduh template berfungsi sesuai bagian 7, termasuk kasus semua-atau-tidak-sama-sekali.
- [ ] `/pengaduan` menampilkan statistik, rincian jenis, dan tabel dengan tombol Detail, termasuk saat data kosong.
- [ ] Skrip modal berjalan setelah Vue mount (diuji di browser).
- [ ] CSS di-rebuild bila ada kelas Tailwind baru.
- [ ] README dan catatan perubahan database diperbarui.
- [ ] Test ditulis dan lolos lint PHP 7.3.
- [ ] Bagian "Hasil Pengujian" diisi setelah uji manual.

## 13. Hasil Pengujian

Pemeriksaan otomatis yang sudah dilakukan (tanpa menjalankan test):

- Migration berjalan di database Docker; `php -l` bersih untuk semua file PHP baru/diubah.
- `/pengaduan` membalas 200 saat data kosong dan saat filter tidak valid (`tahun=abc&status=zzz`); `/admin/follow-ups` mengalihkan ke login bila belum masuk.
- Section publik dirender dengan data contoh: nama dirapikan, `<script>` di-escape, tombol Detail membawa data JSON.
- View admin (daftar, form, impor) dirender tanpa error.
- Parser CSV diuji langsung: titik koma + BOM + dua format tanggal + baris kosong (OK), pemisah koma (OK), baris salah (semua dibatalkan, pesan menyebut nomor baris), header salah, file kosong, bukan UTF-8.

Belum diuji: alur klik di browser (modal Detail, filter, paginasi), unggah CSV sungguhan lewat form, dan test PHPUnit baru (`ComplaintFollowUpTest`, `TindakLanjutPengaduanTest`) yang sengaja belum dijalankan.
