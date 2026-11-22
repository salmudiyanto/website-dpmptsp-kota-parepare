<?php

/*
|--------------------------------------------------------------------------
| Data contoh Lacak Perizinan (SEMENTARA)
|--------------------------------------------------------------------------
|
| Hanya dipakai sampai halaman terhubung ke sistem perizinan asli.
| Semua nama dan alamat di bawah fiktif. Tanggal null = tahap belum dilalui.
| Data hanya boleh dibaca lewat App\Services\LacakPerizinanService.
|
*/

return [
    'berkas' => [
        [
            'nomor' => 'REG-2026-0001',
            'nama' => 'Budi Contoh',
            'alamat' => 'Jl. Contoh Raya No. 1, Kota Parepare',
            'izin' => 'Surat Izin Usaha Perdagangan (SIUP) - Contoh',
            'status' => 'Berkas Diterima',
            'tanggal_daftar' => '2026-11-02',
            'tanggal_admin' => null,
            'tanggal_tim_teknis' => null,
            'tanggal_kepala_dinas' => null,
        ],
        [
            'nomor' => 'REG-2026-0002',
            'nama' => 'Siti Uji Coba',
            'alamat' => 'Jl. Percobaan No. 22, Kota Parepare',
            'izin' => 'Izin Mendirikan Usaha Kuliner - Contoh',
            'status' => 'Disetujui Admin',
            'tanggal_daftar' => '2026-10-20',
            'tanggal_admin' => '2026-10-22',
            'tanggal_tim_teknis' => null,
            'tanggal_kepala_dinas' => null,
        ],
        [
            'nomor' => 'REG-2026-0003',
            'nama' => 'Andi Fiktif',
            'alamat' => 'Jl. Dummy No. 7, Kota Parepare',
            'izin' => 'Izin Usaha Jasa Konstruksi - Contoh',
            'status' => 'Disetujui Tim Teknis',
            'tanggal_daftar' => '2026-10-05',
            'tanggal_admin' => '2026-10-07',
            'tanggal_tim_teknis' => '2026-10-14',
            'tanggal_kepala_dinas' => null,
        ],
        [
            'nomor' => 'REG-2026-0004',
            'nama' => 'Rina Sampel',
            'alamat' => 'Jl. Sampel Indah No. 15, Kota Parepare',
            'izin' => 'Izin Usaha Pariwisata - Contoh',
            'status' => 'Izin Terbit',
            'tanggal_daftar' => '2026-09-01',
            'tanggal_admin' => '2026-09-03',
            'tanggal_tim_teknis' => '2026-09-10',
            'tanggal_kepala_dinas' => '2026-09-15',
        ],
    ],
];
