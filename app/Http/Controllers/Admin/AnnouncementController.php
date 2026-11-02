<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    /**
     * Tampilkan daftar pengumuman.
     */
    public function index()
    {
        $announcements = Announcement::orderBy('urutan', 'asc')->latest('id')->paginate(15);
        $totalCount = Announcement::count();
        $activeCount = Announcement::where('is_active', true)->count();
        $inactiveCount = Announcement::where('is_active', false)->count();

        return view('admin.announcements.index', compact('announcements', 'totalCount', 'activeCount', 'inactiveCount'));
    }

    /**
     * Form tambah pengumuman baru.
     */
    public function create()
    {
        $nextUrutan = (Announcement::max('urutan') ?: 0) + 1;
        return view('admin.announcements.create', compact('nextUrutan'));
    }

    /**
     * Simpan pengumuman baru.
     */
    public function store(Request $request)
    {
        $tipe = $request->input('tipe_media', 'gambar');

        $rules = [
            'judul' => 'nullable|string|max:255',
            'tipe_media' => 'required|in:gambar,video_upload,youtube',
            'tautan_url' => 'nullable|url|max:500',
            'tautan_label' => 'nullable|string|max:100',
            'urutan' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ];

        if ($tipe === 'gambar') {
            $rules['media_file'] = 'required|image|mimes:jpeg,png,jpg,webp,gif|max:10240';
        } elseif ($tipe === 'video_upload') {
            $rules['media_file'] = 'required|file|mimes:mp4,webm,ogg,mov|max:51200';
        } elseif ($tipe === 'youtube') {
            $rules['youtube_url'] = 'required|string|max:500';
        }

        $request->validate($rules, [
            'tipe_media.required' => 'Jenis media pengumuman wajib dipilih.',
            'media_file.required' => 'File media (gambar/video) wajib diunggah.',
            'media_file.image' => 'File media harus berupa gambar.',
            'media_file.max' => 'Ukuran file melebihi batas maksimal yang diizinkan.',
            'youtube_url.required' => 'Tautan atau ID video YouTube wajib diisi.',
            'tautan_url.url' => 'Format tautan tujuan harus berupa URL yang valid (misal: https://...).',
        ]);

        $mediaPath = null;
        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $extension = $file->getClientOriginalExtension();
            $filename = 'announcement_' . time() . '_' . Str::random(8) . '.' . $extension;
            $destination = public_path('uploads/announcements');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $mediaPath = 'uploads/announcements/' . $filename;
        }

        Announcement::create([
            'judul' => $request->input('judul'),
            'tipe_media' => $tipe,
            'media_path' => $mediaPath,
            'youtube_url' => $tipe === 'youtube' ? trim($request->input('youtube_url')) : null,
            'tautan_url' => $request->input('tautan_url'),
            'tautan_label' => $request->input('tautan_label') ?: 'Lihat Selengkapnya',
            'urutan' => $request->input('urutan', 1),
            'is_active' => $request->has('is_active') ? (bool)$request->input('is_active') : true,
        ]);

        return redirect()->route('admin.announcements.index')
                         ->with('success', 'Pengumuman baru berhasil ditambahkan.');
    }

    /**
     * Form edit pengumuman.
     */
    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Perbarui pengumuman.
     */
    public function update(Request $request, Announcement $announcement)
    {
        $tipe = $request->input('tipe_media', $announcement->tipe_media);

        $rules = [
            'judul' => 'nullable|string|max:255',
            'tipe_media' => 'required|in:gambar,video_upload,youtube',
            'tautan_url' => 'nullable|url|max:500',
            'tautan_label' => 'nullable|string|max:100',
            'urutan' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ];

        if ($tipe === 'gambar' && ($request->hasFile('media_file') || empty($announcement->media_path))) {
            $rules['media_file'] = 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240';
        } elseif ($tipe === 'video_upload' && ($request->hasFile('media_file') || empty($announcement->media_path))) {
            $rules['media_file'] = 'nullable|file|mimes:mp4,webm,ogg,mov|max:51200';
        } elseif ($tipe === 'youtube') {
            $rules['youtube_url'] = 'required|string|max:500';
        }

        $request->validate($rules);

        $mediaPath = $announcement->media_path;
        if ($request->hasFile('media_file')) {
            // Hapus file lama jika ada
            if ($announcement->media_path && file_exists(public_path($announcement->media_path))) {
                @unlink(public_path($announcement->media_path));
            }

            $file = $request->file('media_file');
            $extension = $file->getClientOriginalExtension();
            $filename = 'announcement_' . time() . '_' . Str::random(8) . '.' . $extension;
            $destination = public_path('uploads/announcements');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $mediaPath = 'uploads/announcements/' . $filename;
        }

        $announcement->update([
            'judul' => $request->input('judul'),
            'tipe_media' => $tipe,
            'media_path' => $mediaPath,
            'youtube_url' => $tipe === 'youtube' ? trim($request->input('youtube_url')) : null,
            'tautan_url' => $request->input('tautan_url'),
            'tautan_label' => $request->input('tautan_label') ?: 'Lihat Selengkapnya',
            'urutan' => $request->input('urutan', 1),
            'is_active' => $request->has('is_active') ? (bool)$request->input('is_active') : false,
        ]);

        return redirect()->route('admin.announcements.index')
                         ->with('success', 'Data pengumuman berhasil diperbarui.');
    }

    /**
     * Sakelar aktif / nonaktif pengumuman dengan cepat.
     */
    public function toggle(Announcement $announcement)
    {
        $announcement->is_active = !$announcement->is_active;
        $announcement->save();

        $statusText = $announcement->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()
                         ->with('success', "Pengumuman berhasil {$statusText}.");
    }

    /**
     * Hapus pengumuman.
     */
    public function destroy(Announcement $announcement)
    {
        if ($announcement->media_path && file_exists(public_path($announcement->media_path))) {
            @unlink(public_path($announcement->media_path));
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
                         ->with('success', 'Pengumuman berhasil dihapus.');
    }
}

