<?php

namespace App\Console\Commands;

use App\Models\PermitType;
use Illuminate\Console\Command;

/**
 * Membuat (atau memperbarui) dokumen Unduhan Formulir dari file formulir setiap izin.
 *
 *   php artisan unduhan:sinkron-formulir --dry-run   (hanya menampilkan rencana)
 *   php artisan unduhan:sinkron-formulir
 *
 * Aman dijalankan berulang kali: dokumen yang sudah ada tidak digandakan.
 * Jalankan setelah php artisan migrate agar izin lama yang sudah punya file formulir ikut masuk Unduhan.
 */
class SinkronFormulirKeUnduhan extends Command
{
    protected $signature = 'unduhan:sinkron-formulir {--dry-run : Hanya tampilkan yang akan dilakukan, tanpa mengubah data}';

    protected $description = 'Buat dokumen Unduhan Formulir dari file formulir di Master Izin';

    public function handle()
    {
        $dryRun = (bool) $this->option('dry-run');
        $hitung = ['dibuat' => 0, 'diperbarui' => 0, 'sama' => 0, 'dilewati' => 0];

        if ($dryRun) {
            $this->info('Mode uji coba (--dry-run): tidak ada data yang diubah.');
        }

        foreach (PermitType::orderBy('id')->get() as $izin) {
            $hasil = $izin->sinkronkanUnduhan($dryRun);
            $hitung[$hasil]++;

            if ($hasil === 'dibuat' || $hasil === 'diperbarui') {
                $this->line(($dryRun ? 'AKAN ' : '') . strtoupper($hasil) . ': ' . $izin->nama);
            }
        }

        $this->line('');
        $this->info('Ringkasan: ' . $hitung['dibuat'] . ' ' . ($dryRun ? 'akan dibuat' : 'dibuat')
            . ', ' . $hitung['diperbarui'] . ' ' . ($dryRun ? 'akan diperbarui' : 'diperbarui')
            . ', ' . $hitung['sama'] . ' sudah sesuai, ' . $hitung['dilewati'] . ' dilewati (tanpa file upload).');

        return 0;
    }
}
