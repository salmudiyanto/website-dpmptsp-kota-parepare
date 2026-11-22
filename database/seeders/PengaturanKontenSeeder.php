<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Isi awal untuk setting konten yang sebelumnya ditulis langsung di view.
 *
 * Hanya membuat key yang belum ada (firstOrCreate), sehingga aman dijalankan di
 * database yang sudah dipakai: isian yang sudah diubah admin tidak tertimpa.
 *
 *   php artisan db:seed --class=PengaturanKontenSeeder
 */
class PengaturanKontenSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            [
                'key' => 'instansi_moto_singkat',
                'group' => 'general',
                'type' => 'text',
                'label' => 'Moto Singkat (Layar Pembuka)',
                'value' => 'Melayani • Transparan • Terintegrasi',
            ],
            [
                'key' => 'newsletter_data',
                'group' => 'beranda',
                'type' => 'json',
                'label' => 'Ajakan Newsletter Footer',
                'value' => [
                    'judul' => 'Berlangganan Kabar Perizinan & Peluang Investasi',
                    'deskripsi' => 'Dapatkan pembaruan regulasi penanaman modal, jadwal asistensi perizinan, dan buletin peluang usaha Kota Parepare langsung ke email Anda.',
                ],
            ],
            [
                'key' => 'standar_risiko_data',
                'group' => 'perizinan',
                'type' => 'json',
                'label' => 'Standar Pelayanan per Tingkat Risiko',
                'value' => [
                    ['tingkat' => 'Risiko Rendah (R)', 'judul' => 'NIB Otomatis Terbit', 'deskripsi' => 'Nomor Induk Berusaha (NIB) berlaku sebagai legalitas operasional penuh. Tanpa verifikasi lapangan.', 'waktu' => 'Instan (< 15 Menit)'],
                    ['tingkat' => 'Menengah Rendah (MR)', 'judul' => 'NIB + Sertifikat Standar', 'deskripsi' => 'Sertifikat Standar terbit otomatis berdasarkan surat pernyataan pemenuhan standar mandiri (self-declare).', 'waktu' => 'Instan (< 30 Menit)'],
                    ['tingkat' => 'Menengah Tinggi (MT)', 'judul' => 'Verifikasi Sertifikat Standar', 'deskripsi' => 'Memerlukan verifikasi kelengkapan sarana prasarana dan dokumen teknis oleh dinas/OPD terkait sebelum operasional.', 'waktu' => '3 – 5 Hari Kerja'],
                    ['tingkat' => 'Risiko Tinggi (T)', 'judul' => 'NIB + Izin Terverifikasi', 'deskripsi' => 'Wajib melalui uji kelayakan teknis mendalam dan audit visitasi lapangan lintas dinas sebelum izin operasional diterbitkan.', 'waktu' => '5 – 14 Hari Kerja'],
                ],
            ],
            [
                'key' => 'tips_berkas_data',
                'group' => 'perizinan',
                'type' => 'json',
                'label' => 'Tips Validasi Berkas',
                'value' => [
                    ['judul' => 'Format & Ukuran File', 'isi' => 'Pastikan scan berkas berformat PDF atau JPG/PNG dengan resolusi terbaca jelas dan ukuran maksimal 2 MB per file.'],
                    ['judul' => 'Masa Berlaku Dokumen', 'isi' => 'Periksa STR, sertifikat tanah, atau KTP pemohon dalam masa berlaku aktif saat permohonan didaftarkan.'],
                    ['judul' => 'Kesesuaian Nama & NIK', 'isi' => 'Pastikan ejaan nama, NIK, dan alamat pada dokumen identitas sama persis dengan yang terdaftar di basis data Disdukcapil.'],
                ],
            ],
            [
                'key' => 'pengaduan_halaman_data',
                'group' => 'pengaduan_konsultasi',
                'type' => 'json',
                'label' => 'Halaman Pengaduan',
                'value' => [
                    'alur' => [
                        ['judul' => 'Penerimaan & Registrasi', 'deskripsi' => 'Aduan Anda langsung tercatat otomatis di sistem pengaduan dinas.'],
                        ['judul' => 'Verifikasi Teknis Bidang', 'deskripsi' => 'Petugas mengklarifikasi dan mengonfirmasi persoalan ke bidang/gerai layanan terkait.'],
                        ['judul' => 'Balasan Resmi Terkirim', 'deskripsi' => 'Jawaban resmi disampaikan langsung ke WhatsApp atau Email Anda tanpa perantara.'],
                    ],
                    'standar_respons' => 'Maks. 1 x 24 Jam Kerja',
                    'lapor_deskripsi' => 'Anda juga dapat melaporkan aduan melalui Sistem Pengelolaan Pengaduan Pelayanan Publik Nasional (SP4N-LAPOR!) yang terhubung ke KemenPAN-RB dan Ombudsman RI.',
                ],
            ],
        ];

        foreach ($settings as $s) {
            SiteSetting::firstOrCreate(
                ['key' => $s['key']],
                [
                    'group' => $s['group'],
                    'type' => $s['type'],
                    'label' => $s['label'],
                    'value' => is_array($s['value']) ? json_encode($s['value']) : $s['value'],
                ]
            );
        }
    }
}
