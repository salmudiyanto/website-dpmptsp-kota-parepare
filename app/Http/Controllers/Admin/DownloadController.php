<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Download;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::orderBy('tanggal_publikasi', 'desc')->get();
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.form', ['download' => new Download()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'nomor_regulasi' => 'nullable|string|max:100',
            'tipe_file' => 'nullable|string|max:10',
            'ukuran_file' => 'nullable|string|max:20',
            'file_path' => 'nullable|string|max:255',
            'file_upload' => 'nullable|file|max:20480', // max 20MB
            'tanggal_publikasi' => 'required|date',
            'unduh_count' => 'nullable|integer',
        ]);

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $ext = strtoupper($file->getClientOriginalExtension());
            $size = round($file->getSize() / 1024, 1);
            $sizeStr = $size > 1024 ? round($size / 1024, 2) . ' MB' : $size . ' KB';
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/downloads'), $fileName);
            
            $validated['file_path'] = 'uploads/downloads/' . $fileName;
            $validated['tipe_file'] = $ext ?: 'PDF';
            $validated['ukuran_file'] = $sizeStr;
        }

        $validated['tipe_file'] = ($validated['tipe_file'] ?? null) ?: 'PDF';
        $validated['ukuran_file'] = ($validated['ukuran_file'] ?? null) ?: '1.2 MB';
        $validated['file_path'] = ($validated['file_path'] ?? null) ?: '#';
        $validated['is_active'] = $request->has('is_active');
        $validated['unduh_count'] = ($validated['unduh_count'] ?? null) ?: 0;

        Download::create($validated);

        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil ditambahkan.');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.form', ['download' => $download]);
    }

    public function update(Request $request, Download $download)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:50',
            'nomor_regulasi' => 'nullable|string|max:100',
            'tipe_file' => 'nullable|string|max:10',
            'ukuran_file' => 'nullable|string|max:20',
            'file_path' => 'nullable|string|max:255',
            'file_upload' => 'nullable|file|max:20480',
            'tanggal_publikasi' => 'required|date',
            'unduh_count' => 'nullable|integer',
        ]);

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $ext = strtoupper($file->getClientOriginalExtension());
            $size = round($file->getSize() / 1024, 1);
            $sizeStr = $size > 1024 ? round($size / 1024, 2) . ' MB' : $size . ' KB';
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/downloads'), $fileName);
            
            $validated['file_path'] = 'uploads/downloads/' . $fileName;
            $validated['tipe_file'] = $ext ?: 'PDF';
            $validated['ukuran_file'] = $sizeStr;
        }

        // Field kosong tidak menimpa nilai lama (kolom ini tidak boleh null)
        foreach (['tipe_file', 'ukuran_file', 'file_path', 'unduh_count'] as $kolom) {
            if (!isset($validated[$kolom]) || $validated[$kolom] === '') {
                unset($validated[$kolom]);
            }
        }

        $validated['is_active'] = $request->has('is_active');

        $download->update($validated);

        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil diperbarui.');
    }

    public function destroy(Download $download)
    {
        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil dihapus.');
    }
}

