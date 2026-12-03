<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropNewsletterSubscribersTable extends Migration
{
    /**
     * Fitur langganan warta berita dihapus: buang tabel pelanggan dan pengaturan footer-nya.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('newsletter_subscribers');
        DB::table('site_settings')->where('key', 'newsletter_data')->delete();
    }

    /**
     * Reverse the migrations (struktur tabel saja; data tidak dapat dipulihkan).
     *
     * @return void
     */
    public function down()
    {
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email', 120)->unique();
            $table->boolean('is_active')->default(1)->index();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamps();
        });
    }
}
