# Rencana Perubahan: Lacak Perizinan dengan Data Asli (ODBC kpp)

> Dokumen ini adalah rencana tingkat tinggi. Rencana sebelumnya (formulir izin otomatis ke Unduhan, issue #20) tersimpan di riwayat git.

## 1. Tujuan

1. Halaman **Lacak Perizinan** (`/lacak-perizinan`) berhenti memakai data dummy dan membaca **data asli** dari database perizinan.
2. Pencarian memakai **nomor pendaftaran** (`t_daftar.keynum`).
3. Koneksi memakai **ODBC 64-bit** dengan nama DSN **`kpp`** (database SQL Anywhere). Nama DSN, user, dan password diatur di `.env`.
4. Status berkas ditentukan dari alur tabel `t_daftar` → `t_verifikasi_berkas` → `t_master_data` → `t_list_ijin` (lihat bagian 3).
5. Detail yang tampil: nama, alamat, nama izin, status, dan tanggal-tanggal tahapan.

## 2. Kondisi Saat Ini

- Halaman: `resources/views/pages/lacak-perizinan.blade.php`, controller `LacakPerizinanController`, route `lacak-perizinan`.
- Data dibaca lewat `App\Services\LacakPerizinanService` dari data dummy `config/lacak_perizinan.php`. Halaman menampilkan catatan "data contoh" dan daftar nomor contoh.
- Test: `tests/Feature/Publik/LacakPerizinanTest.php` (memakai data dummy).
- PHP lokal (XAMPP, 64-bit) sudah memuat ekstensi `odbc` dan `pdo_odbc`. Di laptop pengembang ada DSN `kpp2` (driver SQL Anywhere 11), belum ada DSN `kpp`.

## 3. Aturan Status (dari pemilik proyek)

Langkah dijalankan berurutan. Tahap yang lebih jauh **menggantikan** status tahap sebelumnya.

| Urutan | Cek | Kondisi | Status yang tampil |
| :-- | :-- | :-- | :-- |
| 1 | `t_daftar` dengan `keynum` = nomor pendaftaran | tidak ditemukan | **Data tidak ditemukan** |
| 2 | `t_daftar.kd_verifikasi` | `0` | Pendaftaran baru, menunggu verifikasi Front Office |
| | | `6` | Diserahkan ke Tim Teknis |
| | | `2` | Kekurangan berkas, dikembalikan ke pemohon |
| | | `3` | Berkas telah diperbarui, menunggu verifikasi Front Office |
| | | `1` | Rekomendasi telah terbit, menunggu verifikasi Kepala Seksi |
| | | `5` | Telah diverifikasi Back Office, menunggu disposisi |
| 3 | Hanya jika `kd_verifikasi = 5`: `t_verifikasi_berkas` dengan `no_berkas` = nomor pendaftaran | ditemukan | Menunggu izin diterbitkan |
| 4 | Jika langkah 3 ditemukan: `t_master_data` dengan `no_berkas` = nomor pendaftaran | ditemukan | Menunggu disposisi ke Kepala Bidang |
| 5 | Jika langkah 4 ditemukan: `t_list_ijin` dengan `keynum` = `t_master_data.keynum` | `kd_verifikasi2 = 0` | Menunggu verifikasi Kepala Bidang |
| | | `kd_verifikasi2 = 1` | Telah diverifikasi Kepala Bidang, menunggu validasi Kepala Dinas |
| 6 | `t_list_ijin.kd_validasi` | `1` | **Izin telah selesai** |

Catatan:
- Nomor pendaftaran (`t_daftar.keynum`) sama dengan `no_berkas` di `t_verifikasi_berkas` dan `t_master_data`.
- Penghubung ke `t_list_ijin` adalah `keynum` **milik `t_master_data`** (bukan `keynum` milik `t_daftar`).
- Nilai `kd_verifikasi` di luar daftar di atas ditampilkan sebagai "Sedang diproses" (jangan error).

## 4. Sumber Data Detail (dari pemilik proyek)

| Data di halaman | Sumber |
| :-- | :-- |
| Nama pemohon | `t_daftar.nama1` |
| Alamat | `t_daftar.alamat1` |
| Nama izin | `tmenu.fname`, dengan `t_daftar.kodeijin = tmenu.fcode` |
| Tanggal daftar | `t_daftar.tgldaftar` |
| Tanggal rekomendasi | `t_daftar.tgl_rekomendasi` |
| Tanggal verifikasi berkas | `t_verifikasi_berkas.tgl_verifikasi` |
| Tanggal verifikasi Kepala Bidang | `t_list_ijin.tgl_verifikasii2` (lihat catatan di bagian 5) |
| Tanggal validasi Kepala Dinas | `t_list_ijin.tgl_validasi` |

## 5. Keputusan yang Sudah Disepakati

| Hal | Keputusan |
| :-- | :-- |
| Data dummy | **Dihapus sepenuhnya** (config dummy, nomor contoh, catatan "data contoh"). Test memakai sumber data palsu (mock), bukan data dummy di aplikasi |
| Koneksi | DSN, user, dan password di `.env` (mis. `LACAK_ODBC_DSN=kpp`, `LACAK_ODBC_USER`, `LACAK_ODBC_PASSWORD`). Lokal boleh diisi `kpp2` untuk mencoba |
| Hak akses database | **Hanya SELECT**, memakai user database khusus baca |
| Data pribadi | Nama dan alamat **tampil lengkap** |
| Pembatasan | Jumlah pencarian **dibatasi** per IP (mis. 10 kali per menit) |

**Perlu dicek pelaksana saat memeriksa struktur tabel (lalu dikonfirmasi ke pemilik proyek bila berbeda):**
- Ejaan kolom `tgl_verifikasii2` (dua huruf `i`) di `t_list_ijin`.
- `kd_validasi` berada di tabel `t_list_ijin`.
- Tipe data `keynum` dan `no_berkas` (angka atau teks) dan format nomor pendaftaran.
- Apakah satu nomor bisa punya **lebih dari satu baris** di `t_verifikasi_berkas`, `t_master_data`, atau `t_list_ijin`; jika ya, tentukan baris mana yang dipakai (mis. yang terbaru).
- Encoding teks dari database (mis. Windows-1252), agar nama/alamat tampil benar di UTF-8.

## 6. Aturan Wajib

1. **Kompatibel PHP 7.3** (lihat `rule.md`): tanpa arrow function `fn()`, typed property, `match`, named argument, atau `?->`.
2. **Hanya query SELECT.** Aplikasi tidak boleh mengubah data di database kpp.
3. **Semua query memakai parameter (prepared statement)**, tidak boleh menyambung nomor pendaftaran langsung ke teks SQL (mencegah SQL injection).
4. **Kredensial tidak boleh ditulis di kode** atau di-commit; hanya di `.env`. Perbarui `.env.example` dengan nama variabel tanpa nilai rahasia.
5. Jika koneksi gagal atau query error: halaman menampilkan pesan **"Layanan pelacakan sedang tidak tersedia, silakan coba beberapa saat lagi"**, kesalahan dicatat di log, dan **tidak ada detail teknis** (nama tabel, pesan error, DSN) yang tampil ke pengunjung.
6. Logika status (bagian 3) ditulis di **satu tempat** yang mudah dibaca dan diuji, terpisah dari kode koneksi.
7. **Setiap perubahan disertai test.** Test tidak boleh membutuhkan koneksi kpp sungguhan.
8. Kerjakan **satu bagian per commit** (bagian 7 sampai 11) agar mudah ditinjau.
9. Jika menemukan masalah di luar rencana ini, catat di `tests/TEMUAN.md`, jangan langsung diperbaiki.

## 7. Koneksi ODBC ke kpp

**Langkah:**
1. Tambahkan pengaturan di `config` (mis. `config/lacak_perizinan.php` diganti isinya menjadi pengaturan koneksi) yang membaca `LACAK_ODBC_DSN`, `LACAK_ODBC_USER`, `LACAK_ODBC_PASSWORD`, dan batas waktu koneksi.
2. Buat kelas kecil untuk koneksi dan query baca (mis. `App\Services\Kpp\KoneksiKpp`) yang:
   - membuka koneksi ODBC hanya saat dibutuhkan (saat ada pencarian);
   - menjalankan SELECT dengan parameter;
   - mengubah teks hasil ke UTF-8 bila perlu;
   - mengubah kegagalan koneksi/query menjadi satu jenis exception milik aplikasi (mis. `LayananLacakTidakTersedia`).
3. Uji koneksi di lokal dengan DSN `kpp2` (jika berisi data yang sama), dan catat hasilnya di bagian Hasil Pengujian.
4. Tuliskan prasyarat server di `README.md`: ekstensi `odbc`/`pdo_odbc` aktif, driver SQL Anywhere 64-bit terpasang, dan **System DSN `kpp` 64-bit** sudah dibuat di server production.

**Test:**
- Tanpa konfigurasi atau saat koneksi gagal, kelas koneksi melempar exception aplikasi (bukan error PHP mentah).

---

## 8. Pengambilan Data dan Logika Status

**Langkah:**
1. Buat kelas sumber data (mis. `App\Services\Kpp\SumberDataPerizinanKpp`) yang mengambil, untuk satu nomor pendaftaran:
   - data `t_daftar` (beserta `tmenu.fname` sebagai nama izin);
   - baris `t_verifikasi_berkas`, `t_master_data`, dan `t_list_ijin` sesuai urutan di bagian 3 (hanya query tahap berikutnya bila tahap sebelumnya ditemukan).
2. Buat **antarmuka (interface)** untuk sumber data tersebut agar test bisa memakai sumber data palsu. Daftarkan implementasi kpp di service container Laravel.
3. Pindahkan logika status ke kelas/method tersendiri yang **hanya menerima data mentah** (hasil keempat tabel) dan mengembalikan: teks status, jenis status (untuk warna badge: proses, perlu tindakan pemohon, selesai), dan daftar tahapan beserta tanggalnya.
4. Ubah `LacakPerizinanService` agar memakai sumber data dan logika status tersebut. Bentuk data yang dikirim ke view tetap mirip sekarang (nomor, nama, alamat, izin, status, langkah).
5. Tahapan (timeline) di halaman menjadi:
   1. Didaftarkan (`tgldaftar`)
   2. Rekomendasi terbit (`tgl_rekomendasi`)
   3. Verifikasi berkas (`tgl_verifikasi`)
   4. Verifikasi Kepala Bidang (`tgl_verifikasii2`)
   5. Validasi Kepala Dinas (`tgl_validasi`)
   Tanggal kosong tampil "Belum". Format tanggal Indonesia (mis. `12 Januari 2026`).
6. Rapikan input: hapus spasi di awal/akhir. Tolak nomor yang tidak sesuai format (sesuaikan dengan tipe data `keynum` yang ditemukan di bagian 5).

**Test (unit, tanpa koneksi sungguhan):**
- Setiap nilai `kd_verifikasi` (0, 6, 2, 3, 1, 5) menghasilkan teks status yang benar.
- `kd_verifikasi = 5` + ada di `t_verifikasi_berkas` → "Menunggu izin diterbitkan".
- Ada di `t_master_data` → "Menunggu disposisi ke Kepala Bidang".
- Ada di `t_list_ijin` dengan `kd_verifikasi2 = 0` / `1` → status yang sesuai.
- `kd_validasi = 1` → "Izin telah selesai".
- Nilai `kd_verifikasi` lain → "Sedang diproses".
- Tanggal kosong → "Belum".

---

## 9. Halaman Lacak Perizinan

**Langkah:**
1. Hapus data dummy: `config` berisi nomor contoh, daftar "nomor yang bisa dicoba", dan catatan "data contoh".
2. Tetap pertahankan perilaku yang sudah ada: form GET, tombol Cari menjadi loading, validasi nomor kosong/terlalu panjang, pesan "data tidak ditemukan".
3. Tampilkan status dengan warna badge sesuai jenisnya (mis. biru = diproses, kuning/merah = kekurangan berkas, hijau = selesai). Status "kekurangan berkas" sebaiknya disertai saran menghubungi layanan/mengunggah kelengkapan.
4. Tampilkan pesan "Layanan pelacakan sedang tidak tersedia…" bila sumber data melempar exception layanan tidak tersedia.
5. Batasi jumlah pencarian (mis. middleware `throttle` 10 per menit per IP). Saat melewati batas, tampilkan pesan yang ramah (bukan halaman error mentah).
6. Semua teks dari database ditampilkan dengan escape Blade (`{{ }}`).

**Test (feature, memakai sumber data palsu yang didaftarkan di container):**
- Nomor ditemukan: semua kolom detail dan tahapan tampil.
- Nomor tidak ditemukan: pesan "data tidak ditemukan".
- Sumber data error: pesan layanan tidak tersedia, tanpa detail teknis.
- Lebih dari batas pencarian: ditolak dengan pesan ramah.
- Teks berbahaya dari database tampil sebagai teks biasa.
- Halaman tidak lagi menampilkan "data contoh" atau nomor contoh.

---

## 10. Pengaturan dan Dokumentasi

**Langkah:**
1. Tambahkan variabel `LACAK_ODBC_DSN`, `LACAK_ODBC_USER`, `LACAK_ODBC_PASSWORD` ke `.env.example` (tanpa nilai rahasia).
2. Tambahkan ke `README.md`: prasyarat server (bagian 7.4), cara mengisi `.env`, dan cara mencoba di lokal dengan DSN lain.
3. Pastikan `php artisan config:cache` di production tidak merusak pembacaan konfigurasi (baca `.env` hanya lewat `config()`).

---

## 11. Pengujian Manual

Uji di Apache XAMPP dengan DSN yang tersedia (mis. `kpp2`), lalu di server production dengan DSN `kpp`:
- [ ] Cari beberapa nomor pendaftaran nyata dengan status berbeda (0, 6, 2, 3, 1, 5, sudah di `t_list_ijin`, selesai). Status dan tanggal sesuai dengan aplikasi perizinan.
- [ ] Nama izin sesuai `tmenu.fname`.
- [ ] Nama/alamat dengan huruf khusus tampil benar.
- [ ] Nomor salah: "data tidak ditemukan".
- [ ] Ubah DSN di `.env` menjadi salah: halaman menampilkan "layanan sedang tidak tersedia", tanpa detail teknis; error tercatat di log.
- [ ] Coba lebih dari 10 pencarian dalam satu menit: ditolak dengan pesan ramah.
- [ ] Waktu respon pencarian wajar (catat rata-rata).

## 12. Hasil Pengujian

> Diisi oleh pelaksana. Tanggal: ____ · Pelaksana: ____

| Bagian | Hasil (Lolos / Gagal) | Catatan |
| :-- | :-- | :-- |
| Pemeriksaan struktur tabel (bagian 5) | | |
| 7. Koneksi ODBC | | |
| 8. Data dan logika status | | |
| 9. Halaman | | |
| 11. Pengujian manual (lokal) | | |
| 11. Pengujian manual (production) | | |
| PHPUnit dan Jest | | |

---

## 13. Di Luar Cakupan

- Mengubah data di database perizinan (hanya baca).
- Pencarian selain nomor pendaftaran (mis. nama, NIK).
- Notifikasi status (email/WhatsApp).
- Cache hasil pencarian.
- Membuat atau mengatur DSN dan user database di server (dilakukan admin server; rencana ini hanya menuliskan prasyaratnya).

## 14. Kriteria Selesai

- [ ] Halaman Lacak Perizinan membaca data asli lewat ODBC (DSN dari `.env`), tanpa data dummy.
- [ ] Status mengikuti aturan bagian 3, dan detail mengikuti sumber di bagian 4.
- [ ] Semua query hanya SELECT dan memakai parameter.
- [ ] Koneksi gagal menampilkan pesan ramah tanpa detail teknis; error tercatat di log.
- [ ] Pencarian dibatasi per IP.
- [ ] Test berjalan tanpa koneksi kpp (memakai sumber data palsu).
- [ ] Prasyarat server dan pengaturan `.env` tercatat di `README.md`.
- [ ] Kode tetap kompatibel PHP 7.3.
