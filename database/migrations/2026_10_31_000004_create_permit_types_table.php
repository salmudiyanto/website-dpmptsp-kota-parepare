<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermitTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permit_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('kategori', 50);
            $table->string('nama', 150);
            $table->string('durasi', 50)->nullable();
            $table->string('biaya', 100)->default('Rp 0,- (Gratis)');
            $table->string('dasar_hukum', 255)->nullable();
            $table->string('formulir_url', 255)->nullable();
            $table->integer('urutan')->default(0);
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
        Schema::dropIfExists('permit_types');
    }
}

