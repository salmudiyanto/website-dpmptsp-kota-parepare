<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateNewsImagesTable extends Migration
{
    /**
     * Run the migrations.
     * Gambar berita yang sudah ada dipindahkan menjadi gambar pertama (sampul).
     * Kolom news_articles.gambar tetap dipakai sebagai salinan path sampul.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('news_article_id');
            $table->string('gambar', 255);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();

            $table->index(['news_article_id', 'urutan']);
            $table->foreign('news_article_id')->references('id')->on('news_articles')->onDelete('cascade');
        });

        $sekarang = now();
        DB::table('news_articles')
            ->whereNotNull('gambar')
            ->where('gambar', '!=', '')
            ->orderBy('id')
            ->get(['id', 'gambar'])
            ->each(function ($berita) use ($sekarang) {
                DB::table('news_images')->insert([
                    'news_article_id' => $berita->id,
                    'gambar' => $berita->gambar,
                    'urutan' => 1,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            });
    }

    /**
     * Reverse the migrations.
     * Kolom news_articles.gambar tidak diubah, jadi sampul tetap ada.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news_images');
    }
}
