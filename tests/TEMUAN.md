# Temuan Selama Penulisan Test

Kode aplikasi **tidak diubah** untuk meloloskan test (sesuai issue.md bagian 11). Test yang terkait temuan
ditandai *skipped* dengan nomor temuan, supaya tidak hilang dari pantauan.

| # | Temuan | Dampak | Test terkait | Status |
| :-- | :-- | :-- | :-- | :-- |
| 1 | `GET /berita` mengirim `$articles` hasil `paginate(9)` ke view, tetapi `pages/berita.blade.php` hanya meng-include `sections.berita` (1 berita unggulan + 3 berita terbaru non-unggulan, dengan cadangan dari config). Variabel `$articles` tidak dipakai. | Paginasi tidak berfungsi; berita ke-5 dan seterusnya tidak pernah bisa dibuka dari daftar. | `Publik/BeritaTest::test_paginasi_9_per_halaman` (skip) | Sudah diperbaiki: arsip `/berita` berupa grid 9 per halaman + paginasi; berita contoh config tidak dipakai lagi di arsip dan detail (slug contoh 404, draft 404) |
| 2 | Banyak controller admin membaca field opsional langsung dari `$validated` (`slug`, `urutan`, `penulis`, `published_at`, `warna_marker`, `tipe_file`, `unduh_count`, dll.). Jika request tidak mengirim field itu, terjadi `Undefined index` (HTTP 500). Form HTML asli selalu mengirimnya, jadi baru muncul saat request dibuat manual/API. | Rawan error 500 untuk request tanpa field opsional. Perbaikan: `$validated['x'] ?? default`. | `Admin/PermitTest::test_slug_dan_urutan_boleh_tidak_dikirim_tanpa_error` (skip); payload test lain sengaja meniru form | Sudah diperbaiki: field opsional dibaca dengan `?? null`; tes skip diaktifkan, ditambah skenario field wajib saja |
| 3 | `DownloadController::update()` tidak memberi nilai bawaan untuk `tipe_file`, `ukuran_file`, `file_path` seperti `store()`. Jika dikosongkan, query gagal (`Column cannot be null`, HTTP 500). | Mengosongkan salah satu field itu saat mengubah dokumen menyebabkan error. | `Admin/DownloadTest::test_ubah_dengan_tipe_ukuran_path_kosong_tidak_error` (skip) | Sudah diperbaiki: field kosong mempertahankan nilai lama, `unduh_count` tidak ter-reset |
| 4 | `PetaPotensi.vue` tidak melewati titik tanpa `lat`/`lng`; Leaflet asli akan melempar "Invalid LatLng object". Saat ini aman hanya karena `/api/peta-potensi` menyaring lewat `forMap()`. | Risiko jika data titik dikirim dari sumber lain. | `Frontend/PetaPotensi.spec.js` (skip) | Sudah diperbaiki: computed `validPoints` di PetaPotensi.vue; aset sudah di-build |
| 5 | Section Peta Potensi di beranda dan `/investasi` masih memakai titik contoh dari `config('landing.peta_potensi')` saat database kosong (sudah dilaporkan sebelumnya). | Data dummy tampil di peta. | Belum ada test; menunggu keputusan | Sudah diperbaiki: 3 proyek dummy dihapus, titik kantor (`peta_potensi.kantor`) selalu tampil + proyek database; `Publik/PetaPotensiTest` |

## Perbedaan antara rencana (issue.md) dan kode sebenarnya

Test ditulis mengikuti perilaku kode saat ini:
- **Unduhan:** format file tidak dibatasi, hanya ukuran maksimal 20 MB. Yang diuji: batas ukuran.
- **Berita/Mitra:** gambar sampul/logo berupa **teks path**, bukan upload. Yang diuji: validasi field teks.
- **Login dengan username:** dicari lewat kolom `name` dahulu, lalu awalan email `@pareparekota.go.id`. Keduanya diuji.
- **`CekPersyaratan.vue`:** tidak ada aksi "klik lagi untuk menutup" dan tidak memakai axios (data dari props). Yang diuji: pencarian, filter OPD, pemilihan izin, centang, progres.
- **Dashboard** tidak menampilkan daftar pelanggan buletin. Sudah diperbaiki: `$latestSubscribers` tidak lagi dikirim ke view (angka `total_subscribers` tetap dikirim, tetapi belum ditampilkan).
- **Folder `tests/Feature/Publik`** (bukan `Public`), karena `Public` kata terlarang untuk namespace di PHP 7.
