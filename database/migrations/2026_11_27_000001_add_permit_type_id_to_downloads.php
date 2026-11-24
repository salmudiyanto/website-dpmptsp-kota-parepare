<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPermitTypeIdToDownloads extends Migration
{
    /**
     * Run the migrations.
     * Penaut ke izin untuk dokumen formulir yang dibuat otomatis dari Master Izin.
     * Dokumen biasa berisi NULL; satu izin hanya punya satu dokumen otomatis (unik).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('downloads', function (Blueprint $table) {
            $table->unsignedBigInteger('permit_type_id')->nullable()->unique()->after('id');
            $table->foreign('permit_type_id')->references('id')->on('permit_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('downloads', function (Blueprint $table) {
            $table->dropForeign(['permit_type_id']);
            $table->dropUnique(['permit_type_id']);
            $table->dropColumn('permit_type_id');
        });
    }
}
