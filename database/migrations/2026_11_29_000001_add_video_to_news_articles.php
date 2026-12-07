<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVideoToNewsArticles extends Migration
{
    /**
     * Run the migrations.
     * Kolom video menyimpan path relatif satu file video MP4 (mis. uploads/berita-video/abc.mp4).
     * Kosong berarti berita tidak punya video.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->string('video', 255)->nullable()->after('gambar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('news_articles', function (Blueprint $table) {
            $table->dropColumn('video');
        });
    }
}
