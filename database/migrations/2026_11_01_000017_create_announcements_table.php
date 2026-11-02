<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnnouncementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255)->nullable();
            $table->string('tipe_media', 30)->default('gambar'); // gambar, video_upload, youtube
            $table->text('media_path')->nullable();
            $table->text('youtube_url')->nullable();
            $table->text('tautan_url')->nullable();
            $table->string('tautan_label', 100)->nullable()->default('Lihat Selengkapnya');
            $table->integer('urutan')->default(1);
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
        Schema::dropIfExists('announcements');
    }
}

