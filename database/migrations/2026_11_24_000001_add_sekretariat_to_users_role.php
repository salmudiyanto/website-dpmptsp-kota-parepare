<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddSekretariatToUsersRole extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'pengaduan', 'perizinan', 'penanaman_modal', 'editor', 'sekretariat') NOT NULL DEFAULT 'superadmin'");
    }

    /**
     * Reverse the migrations.
     * User sekretariat dipindah ke role editor dan dinonaktifkan agar tidak mendapat akses yang tidak disengaja.
     *
     * @return void
     */
    public function down()
    {
        DB::table('users')->where('role', 'sekretariat')->update(['role' => 'editor', 'is_active' => 0]);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'pengaduan', 'perizinan', 'penanaman_modal', 'editor') NOT NULL DEFAULT 'superadmin'");
    }
}
