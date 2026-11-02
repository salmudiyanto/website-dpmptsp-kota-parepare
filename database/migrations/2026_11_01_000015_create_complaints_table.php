<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplaintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 150);
            $table->string('email', 150)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->text('isi_aduan');
            $table->string('status', 30)->default('menunggu'); // menunggu, dijawab
            $table->text('jawaban')->nullable();
            $table->timestamp('dijawab_pada')->nullable();
            $table->text('notifikasi_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('complaints');
    }
}
