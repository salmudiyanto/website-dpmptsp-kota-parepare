<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSingkatanAndBiayaNominalToPermitTypes extends Migration
{
    /**
     * Run the migrations.
     * Kolom boleh kosong supaya data lama tetap utuh; kewajiban singkatan ada di form admin.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->string('singkatan', 20)->nullable()->after('nama');
            $table->unsignedBigInteger('biaya_nominal')->nullable()->after('biaya');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->dropColumn(['singkatan', 'biaya_nominal']);
        });
    }
}
