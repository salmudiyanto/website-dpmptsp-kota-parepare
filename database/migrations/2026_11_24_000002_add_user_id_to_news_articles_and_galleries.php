<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdToNewsArticlesAndGalleries extends Migration
{
    /**
     * Run the migrations.
     * Kolom pembuat boleh kosong: data lama tidak memiliki pembuat.
     *
     * @return void
     */
    public function up()
    {
        foreach (['news_articles', 'galleries'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->index('user_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach (['news_articles', 'galleries'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
}
