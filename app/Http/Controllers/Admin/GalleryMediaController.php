<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryMedia;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;

/**
 * Kelola foto (maksimal 20) dan video MP4 (maksimal 3) di dalam album. Setiap request unggah hanya
 * menerima satu file; pengiriman beberapa file dilakukan bergantian oleh browser. Semua respons JSON.
 */
class GalleryMediaController extends Controller
{
    /** Unggah satu foto ke urutan terakhir */
    public function storeFoto(Request $request, Gallery $gallery)
    {
        $this->pastikanBoleh($request, $gallery);

        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'gambar.required' => 'Pilih satu foto untuk diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Foto harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
            'gambar.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $jumlah = $gallery->daftarFoto()->count();
        if ($jumlah >= Gallery::MAKS_FOTO) {
            return response()->json(['message' => 'Maksimal ' . Gallery::MAKS_FOTO . ' foto per album.'], 422);
        }

        $gallery->media()->create([
            'jenis' => GalleryMedia::FOTO,
            'berkas' => GambarUnggah::simpan($request->file('gambar'), Gallery::FOLDER_FOTO),
            'urutan' => $jumlah + 1,
        ]);
        $gallery->rapikanDanSinkronkanSampul();

        return $this->respons($gallery, 201);
    }

    /** Unggah satu video MP4 ke urutan terakhir */
    public function storeVideo(Request $request, Gallery $gallery)
    {
        $this->pastikanBoleh($request, $gallery);

        $request->validate([
            'video' => 'required|file|mimes:mp4|max:' . Gallery::MAKS_VIDEO_KB,
        ], [
            'video.required' => 'Pilih satu video untuk diunggah.',
            'video.file' => 'Video harus berupa file.',
            'video.mimes' => 'Video harus berformat MP4.',
            'video.max' => 'Ukuran video maksimal 50 MB.',
            'video.uploaded' => 'Video gagal diunggah. Pastikan ukurannya maksimal 50 MB dan batas upload server sudah dinaikkan.',
        ]);

        $jumlah = $gallery->videoMedia()->count();
        if ($jumlah >= Gallery::MAKS_VIDEO) {
            return response()->json(['message' => 'Maksimal ' . Gallery::MAKS_VIDEO . ' video per album.'], 422);
        }

        $gallery->media()->create([
            'jenis' => GalleryMedia::VIDEO,
            'berkas' => GambarUnggah::simpanBerkas($request->file('video'), Gallery::FOLDER_VIDEO, ['mp4']),
            'urutan' => $jumlah + 1,
        ]);
        $gallery->rapikanDanSinkronkanSampul();

        return $this->respons($gallery, 201);
    }

    /** Hapus satu foto atau video (foto terakhir tidak boleh dihapus) */
    public function destroy(Request $request, Gallery $gallery, GalleryMedia $media)
    {
        $this->pastikanBoleh($request, $gallery);
        $this->pastikanMilikAlbum($gallery, $media);

        if ($media->jenis === GalleryMedia::FOTO && $gallery->daftarFoto()->count() <= 1) {
            return response()->json(['message' => 'Album harus punya minimal satu foto (sampul).'], 422);
        }

        GambarUnggah::hapus($media->berkas, $media->folder());
        $media->delete();
        $gallery->rapikanDanSinkronkanSampul();

        return $this->respons($gallery);
    }

    /** Geser satu foto: arah "naik" atau "turun" */
    public function pindah(Request $request, Gallery $gallery, GalleryMedia $media)
    {
        $this->pastikanBoleh($request, $gallery);
        $this->pastikanMilikAlbum($gallery, $media);
        abort_unless($media->jenis === GalleryMedia::FOTO, 404);

        $arah = $request->validate(['arah' => 'required|in:naik,turun'])['arah'];

        $urutan = $gallery->daftarFoto()->values();
        $posisi = $urutan->search(function ($item) use ($media) {
            return $item->id === $media->id;
        });
        $tujuan = $arah === 'naik' ? $posisi - 1 : $posisi + 1;

        if ($tujuan >= 0 && $tujuan < $urutan->count()) {
            $a = $urutan[$posisi];
            $b = $urutan[$tujuan];
            $nomorA = $a->urutan;
            $a->update(['urutan' => $b->urutan]);
            $b->update(['urutan' => $nomorA]);
            $gallery->rapikanDanSinkronkanSampul();
        }

        return $this->respons($gallery);
    }

    private function pastikanBoleh(Request $request, Gallery $gallery)
    {
        abort_unless($gallery->bolehDikelolaOleh($request->user()), 403);
    }

    private function pastikanMilikAlbum(Gallery $gallery, GalleryMedia $media)
    {
        abort_unless((int) $media->gallery_id === (int) $gallery->id, 404);
    }

    private function respons(Gallery $gallery, $status = 200)
    {
        $gallery = $gallery->fresh();

        $foto = $gallery->daftarFoto()->values()->map(function ($item, $i) {
            return ['id' => $item->id, 'url' => $item->url, 'urutan' => $i + 1, 'sampul' => $i === 0];
        });
        $video = $gallery->videoUrut()->get()->values()->map(function ($item, $i) {
            return ['id' => $item->id, 'url' => $item->url, 'urutan' => $i + 1];
        });

        return response()->json([
            'foto' => $foto,
            'video' => $video,
            'maks_foto' => Gallery::MAKS_FOTO,
            'maks_video' => Gallery::MAKS_VIDEO,
        ], $status);
    }
}
