<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpdsTable extends Migration
{
    public function up()
    {
        Schema::create('opds', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dinas', 150)->unique();
            // Nullable karena OPD hasil migrasi data lama belum memiliki alamat & operator.
            // Pada form admin kedua kolom ini tetap wajib diisi.
            $table->text('alamat_dinas')->nullable();
            $table->string('nama_operator', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('opds');
    }
}
