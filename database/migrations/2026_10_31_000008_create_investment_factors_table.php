<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentFactorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investment_factors', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_label', 100)->nullable();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('icon', 50)->default('sparkles');
            $table->json('badges')->nullable();
            $table->boolean('is_highlight_full')->default(false);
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
        Schema::dropIfExists('investment_factors');
    }
}
