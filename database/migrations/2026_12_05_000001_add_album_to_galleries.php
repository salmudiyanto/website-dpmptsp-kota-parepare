<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AddAlbumToGalleries extends Migration
{
    /**
     * Run the migrations.
     * Galeri berubah menjadi album: tiap baris galleries adalah satu album, isinya (foto dan video)
     * ada di tabel gallery_media. Foto galeri lama otomatis menjadi album berisi 1 foto.
     * Kolom galleries.gambar tetap dipakai sebagai salinan path sampul (foto urutan pertama).
     *
     * @return void
     */
    public function up()
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('slug', 200)->nullable()->after('judul');
            $table->text('caption')->nullable()->after('kategori');
        });

        Schema::create('gallery_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gallery_id');
            $table->string('jenis', 10); // foto atau video
            $table->string('berkas', 255);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();

            $table->index(['gallery_id', 'jenis', 'urutan']);
            $table->foreign('gallery_id')->references('id')->on('galleries')->onDelete('cascade');
        });

        $sekarang = now();
        $dipakai = [];
        DB::table('galleries')->orderBy('id')->get(['id', 'judul', 'gambar'])->each(function ($album) use (&$dipakai, $sekarang) {
            $dasar = substr(Str::slug((string) $album->judul), 0, 180);
            $slug = $dasar !== '' ? $dasar : 'album';
            if (isset($dipakai[$slug])) {
                $slug = $slug . '-' . $album->id;
            }
            $dipakai[$slug] = true;

            DB::table('galleries')->where('id', $album->id)->update(['slug' => $slug]);

            if (trim((string) $album->gambar) !== '') {
                DB::table('gallery_media')->insert([
                    'gallery_id' => $album->id,
                    'jenis' => 'foto',
                    'berkas' => $album->gambar,
                    'urutan' => 1,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     * Kolom galleries.gambar tidak diubah, jadi sampul tetap ada.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gallery_media');

        Schema::table('galleries', function (Blueprint $table) {
            $table->dropUnique(['slug']);
        });
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['slug', 'caption']);
        });
    }
}
