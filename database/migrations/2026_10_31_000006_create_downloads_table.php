<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDownloadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->string('kategori', 50)->default('Formulir');
            $table->string('nomor_regulasi', 100)->nullable();
            $table->string('tipe_file', 10)->default('PDF');
            $table->string('ukuran_file', 20)->default('1 MB');
            $table->string('file_path', 255)->nullable();
            $table->integer('unduh_count')->default(0);
            $table->date('tanggal_publikasi')->nullable();
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('downloads');
    }
}

