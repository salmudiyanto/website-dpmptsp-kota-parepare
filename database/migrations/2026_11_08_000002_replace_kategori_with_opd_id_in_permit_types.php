<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReplaceKategoriWithOpdIdInPermitTypes extends Migration
{
    public function up()
    {
        // 1. Tambah kolom opd_id (sementara nullable agar data lama bisa diisi dulu)
        Schema::table('permit_types', function (Blueprint $table) {
            $table->unsignedBigInteger('opd_id')->nullable()->after('slug');
        });

        // 2. Pindahkan setiap kategori unik menjadi 1 OPD, lalu hubungkan ke izin terkait
        $kategoriList = DB::table('permit_types')->distinct()->pluck('kategori');
        $now = now();

        foreach ($kategoriList as $kategori) {
            $opd = DB::table('opds')->where('nama_dinas', $kategori)->first();
            $opdId = $opd ? $opd->id : DB::table('opds')->insertGetId([
                'nama_dinas' => $kategori,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('permit_types')->where('kategori', $kategori)->update(['opd_id' => $opdId]);
        }

        // 3. opd_id wajib terisi + foreign key RESTRICT (OPD yang dipakai izin tidak bisa dihapus)
        DB::statement('ALTER TABLE permit_types MODIFY opd_id BIGINT UNSIGNED NOT NULL');

        Schema::table('permit_types', function (Blueprint $table) {
            $table->foreign('opd_id')->references('id')->on('opds')->onDelete('restrict');
        });

        // 4. Hapus kolom kategori lama
        Schema::table('permit_types', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }

    public function down()
    {
        // 1. Buat kembali kolom kategori dan isi dari nama dinas OPD
        Schema::table('permit_types', function (Blueprint $table) {
            $table->string('kategori', 50)->nullable()->after('slug');
        });

        DB::statement('UPDATE permit_types pt JOIN opds o ON o.id = pt.opd_id SET pt.kategori = LEFT(o.nama_dinas, 50)');
        DB::statement('ALTER TABLE permit_types MODIFY kategori VARCHAR(50) NOT NULL');

        // 2. Hapus foreign key dan kolom opd_id
        Schema::table('permit_types', function (Blueprint $table) {
            $table->dropForeign(['opd_id']);
            $table->dropColumn('opd_id');
        });
    }
}
