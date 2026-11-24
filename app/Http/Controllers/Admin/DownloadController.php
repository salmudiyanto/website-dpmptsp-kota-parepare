<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Download;

class DownloadController extends Controller
{
    /** Batas ukuran file dokumen sekretariat (KB) */
    const MAKS_KB_SEKRETARIAT = 10240;

    public function index(Request $request)
    {
        $downloads = Download::with('izin')->dapatDilihatOleh($request->user())->orderBy('tanggal_publikasi', 'desc')->get();
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.form', ['download' => new Download()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan($request, null), $this->pesan());

        $validated = $this->prosesFile($request, $validated);

        $validated['tipe_file'] = ($validated['tipe_file'] ?? null) ?: 'PDF';
        $validated['ukuran_file'] = ($validated['ukuran_file'] ?? null) ?: '1.2 MB';
        $validated['file_path'] = ($validated['file_path'] ?? null) ?: '#';
        $validated['is_active'] = $request->has('is_active');
        $validated['unduh_count'] = ($validated['unduh_count'] ?? null) ?: 0;

        Download::create($validated);

        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil ditambahkan.');
    }

    public function edit(Request $request, Download $download)
    {
        $this->pastikanBoleh($request, $download);

        return view('admin.downloads.form', ['download' => $download]);
    }

    public function update(Request $request, Download $download)
    {
        $this->pastikanBoleh($request, $download);

        // Dokumen otomatis dari Master Izin: hanya judul, tanggal publikasi, dan status aktif yang boleh diubah.
        // File, kategori, dan keterangan file diabaikan (file diganti lewat Master Izin).
        if ($download->otomatisDariIzin()) {
            $data = $request->validate([
                'judul' => 'required|string|max:255',
                'tanggal_publikasi' => 'required|date',
            ]);
            $data['is_active'] = $request->has('is_active');
            $download->update($data);

            return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil diperbarui.');
        }

        $validated = $request->validate($this->aturan($request, $download), $this->pesan());

        $validated = $this->prosesFile($request, $validated);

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

    public function destroy(Request $request, Download $download)
    {
        $this->pastikanBoleh($request, $download);

        if ($download->otomatisDariIzin()) {
            return redirect()->route('admin.downloads.index')
                ->with('error', 'Dokumen ini dibuat otomatis dari Master Izin. Hapus lewat Master Izin & Syarat (hapus izinnya).');
        }

        $download->delete();
        return redirect()->route('admin.downloads.index')->with('success', 'Dokumen unduhan berhasil dihapus.');
    }

    /** 403 jika dokumen di luar kelompok milik user (sekretariat vs perizinan) */
    private function pastikanBoleh(Request $request, Download $download)
    {
        abort_unless($download->bolehDikelolaOleh($request->user()), 403);
    }

    /**
     * Aturan validasi. Kategori dibatasi menurut role; dokumen kategori sekretariat
     * wajib berupa file PDF maksimal 10 MB (tanpa tautan eksternal).
     */
    private function aturan(Request $request, $download)
    {
        $user = $request->user();

        if ($user && $user->role === 'sekretariat') {
            $aturanKategori = ['required', Rule::in(Download::KATEGORI_SEKRETARIAT)];
        } elseif ($user && $user->role === 'superadmin') {
            $aturanKategori = ['required', 'string', 'max:50'];
        } else {
            $aturanKategori = ['required', 'string', 'max:50', Rule::notIn(Download::KATEGORI_SEKRETARIAT)];
        }

        $aturan = [
            'judul' => 'required|string|max:255',
            'kategori' => $aturanKategori,
            'nomor_regulasi' => 'nullable|string|max:100',
            'tipe_file' => 'nullable|string|max:10',
            'ukuran_file' => 'nullable|string|max:20',
            'file_path' => 'nullable|string|max:255',
            'file_upload' => 'nullable|file|max:20480', // max 20MB
            'tanggal_publikasi' => 'required|date',
            'unduh_count' => 'nullable|integer',
        ];

        if (Download::kategoriSekretariat($request->input('kategori'))) {
            $sudahAdaFile = $download && $download->file_path && $download->file_path !== '#'
                && Download::kategoriSekretariat($download->kategori);

            $aturan['file_upload'] = [$sudahAdaFile ? 'nullable' : 'required', 'file', 'mimes:pdf', 'max:' . self::MAKS_KB_SEKRETARIAT];
        }

        return $aturan;
    }

    private function pesan()
    {
        return [
            'file_upload.required' => 'File PDF dokumen sekretariat wajib diunggah.',
            'file_upload.mimes' => 'Dokumen sekretariat harus berupa file PDF.',
            'file_upload.max' => 'Ukuran file terlalu besar.',
            'kategori.in' => 'Kategori tidak tersedia untuk akun Anda.',
            'kategori.not_in' => 'Kategori tidak tersedia untuk akun Anda.',
        ];
    }

    /** Simpan file unggahan dan isi path, tipe, serta ukurannya; dokumen sekretariat tidak memakai tautan eksternal */
    private function prosesFile(Request $request, array $validated)
    {
        if (Download::kategoriSekretariat($validated['kategori'])) {
            unset($validated['file_path'], $validated['tipe_file'], $validated['ukuran_file']);
        }

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $ext = strtoupper($file->getClientOriginalExtension());
            $sizeStr = Download::formatUkuran($file->getSize());
            $fileName = time() . '_' . bin2hex(random_bytes(4)) . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/downloads'), $fileName);

            $validated['file_path'] = 'uploads/downloads/' . $fileName;
            $validated['tipe_file'] = $ext ?: 'PDF';
            $validated['ukuran_file'] = $sizeStr;
        }

        unset($validated['file_upload']);

        return $validated;
    }
}
