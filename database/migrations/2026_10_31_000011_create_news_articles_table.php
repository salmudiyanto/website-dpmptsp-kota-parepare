<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 200)->unique();
            $table->string('judul', 255);
            $table->string('kategori', 50)->index();
            $table->text('ringkasan');
            $table->longText('konten');
            $table->string('gambar', 255)->nullable();
            $table->string('penulis', 100)->default('Humas DPMPTSP');
            $table->boolean('is_featured')->default(0)->index();
            $table->unsignedInteger('views_count')->default(0);
            $table->dateTime('published_at')->nullable()->index();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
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
        Schema::dropIfExists('news_articles');
    }
}

