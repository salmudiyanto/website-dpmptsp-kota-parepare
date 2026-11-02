<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investment_projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 150)->unique();
            $table->string('judul', 255);
            $table->string('sektor', 100);
            $table->string('nilai_investasi', 50);
            $table->string('lokasi', 150);
            $table->string('status', 50)->default('Ready to Offer');
            $table->string('gambar', 255)->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->longText('deskripsi_lengkap')->nullable();
            $table->string('highlight', 255)->nullable();
            $table->string('skema_kerjasama', 100)->nullable();
            $table->string('file_prospektus', 255)->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('warna_marker', 20)->default('#0B57D0');
            $table->boolean('tampil_di_peta')->default(true);
            $table->boolean('is_featured')->default(true);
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
        Schema::dropIfExists('investment_projects');
    }
}

