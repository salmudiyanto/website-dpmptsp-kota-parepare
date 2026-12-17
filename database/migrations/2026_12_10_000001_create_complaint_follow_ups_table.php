<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplaintFollowUpsTable extends Migration
{
    /**
     * Run the migrations.
     * Tabel tindak lanjut pengaduan dari semua kanal (online dan offline), diisi manual oleh admin
     * atau lewat impor CSV. Terpisah dari tabel complaints (aduan dari form website).
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaint_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_masuk');
            $table->string('nama', 150);
            $table->string('jenis_izin', 150);
            $table->string('jenis_pengaduan', 100);
            $table->text('isi_pengaduan');
            $table->text('tindak_lanjut')->nullable();
            $table->string('instansi', 150)->nullable();
            $table->string('kanal', 100);
            $table->date('tanggal_selesai')->nullable();
            $table->string('status', 30)->default('proses'); // proses, selesai, tidak_dapat_ditindaklanjuti
            $table->timestamps();

            $table->index('status');
            $table->index('tanggal_masuk');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('complaint_follow_ups');
    }
}
