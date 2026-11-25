<?php

/*
|--------------------------------------------------------------------------
| Lacak Perizinan: koneksi ke database perizinan (ODBC)
|--------------------------------------------------------------------------
|
| Database perizinan dibaca lewat ODBC 64-bit (System DSN). Aplikasi hanya
| menjalankan SELECT. Isi nilai di file .env (jangan tulis kredensial di sini).
|
|   LACAK_ODBC_DSN       nama DSN, mis. kpp (production). Kosong = layanan nonaktif.
|   LACAK_ODBC_USER      user database (sebaiknya khusus baca); kosong jika DSN sudah menyimpannya
|   LACAK_ODBC_PASSWORD  password user
|   LACAK_ODBC_ENCODING  encoding teks database bila bukan UTF-8 (mis. Windows-1252)
|
*/

return [
    'dsn' => env('LACAK_ODBC_DSN'),
    'user' => env('LACAK_ODBC_USER'),
    'password' => env('LACAK_ODBC_PASSWORD'),
    'encoding' => env('LACAK_ODBC_ENCODING', 'Windows-1252'),
    'timeout' => (int) env('LACAK_ODBC_TIMEOUT', 10),

    // Pembatasan pencarian per IP: jumlah maksimal dalam 1 menit
    'maks_pencarian_per_menit' => (int) env('LACAK_MAKS_PER_MENIT', 10),
];
