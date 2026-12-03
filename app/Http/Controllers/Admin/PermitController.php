<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\GambarUnggah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\PermitType;
use App\Models\PermitRequirement;
use App\Models\Opd;

class PermitController extends Controller
{
    public function index()
    {
        $permits = PermitType::with('requirements', 'opd')->orderBy('urutan', 'asc')->get();
        return view('admin.permits.index', compact('permits'));
    }

    public function create()
    {
        $opds = Opd::orderBy('nama_dinas', 'asc')->get();
        return view('admin.permits.form', ['permit' => new PermitType(), 'syaratText' => '', 'opds' => $opds]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->aturan($request, null), $this->pesan());

        $validated = $this->siapkanData($request, $validated, null);
        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['nama']);
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $permit = PermitType::create($validated);
        $permit->sinkronkanUnduhan();

        if (!empty($request->syarat_list)) {
            $lines = explode("\n", str_replace("\r", "", $request->syarat_list));
            $sIdx = 1;
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    PermitRequirement::create([
                        'permit_type_id' => $permit->id,
                        'nama_syarat' => $trimmed,
                        'is_wajib' => true,
                        'urutan' => $sIdx++,
                    ]);
                }
            }
        }

        return redirect()->route('admin.permits.index')->with('success', 'Master izin dan checklist persyaratan berhasil ditambahkan.');
    }

    public function edit(PermitType $permit)
    {
        $syaratText = $permit->requirements->pluck('nama_syarat')->implode("\n");
        $opds = Opd::orderBy('nama_dinas', 'asc')->get();
        return view('admin.permits.form', compact('permit', 'syaratText', 'opds'));
    }

    public function update(Request $request, PermitType $permit)
    {
        $validated = $request->validate($this->aturan($request, $permit), $this->pesan());

        $validated = $this->siapkanData($request, $validated, $permit);
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $permit->update($validated);
        $permit->sinkronkanUnduhan();

        if ($request->has('syarat_list')) {
            PermitRequirement::where('permit_type_id', $permit->id)->delete();
            $lines = explode("\n", str_replace("\r", "", $request->syarat_list));
            $sIdx = 1;
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    PermitRequirement::create([
                        'permit_type_id' => $permit->id,
                        'nama_syarat' => $trimmed,
                        'is_wajib' => true,
                        'urutan' => $sIdx++,
                    ]);
                }
            }
        }

        return redirect()->route('admin.permits.index')->with('success', 'Master izin dan checklist persyaratan berhasil diperbarui.');
    }

    public function destroy(PermitType $permit)
    {
        // Dokumen Unduhan otomatis ikut terhapus; file hanya dihapus sekali (milik izin)
        $permit->unduhanFormulir()->delete();
        GambarUnggah::hapus($permit->formulir_url, PermitType::FOLDER_FORMULIR);
        $permit->delete();
        return redirect()->route('admin.permits.index')->with('success', 'Master izin berhasil dihapus.');
    }

    /**
     * Aturan validasi. Formulir wajib diunggah; saat ubah, boleh dikosongkan hanya jika
     * izin sudah punya file formulir unggahan.
     */
    private function aturan(Request $request, $permit)
    {
        $sudahAdaFile = $permit && $permit->punyaFileFormulir();

        $aturan = [
            'nama' => 'required|string|max:150',
            'singkatan' => 'required|string|max:20',
            'slug' => $permit
                ? 'required|string|max:120|unique:permit_types,slug,' . $permit->id
                : 'nullable|string|max:120|unique:permit_types,slug',
            'opd_id' => 'required|exists:opds,id',
            'durasi' => 'required|string|max:50',
            'biaya_jenis' => 'required|in:gratis,manual',
            'biaya_nominal' => 'required_if:biaya_jenis,manual|nullable|integer|min:1|max:999999999999',
            'dasar_hukum' => 'required|string|max:255',
            'formulir_file' => [$sudahAdaFile ? 'nullable' : 'required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'urutan' => 'nullable|integer',
            'syarat_list' => 'nullable|string',
        ];

        return $aturan;
    }

    private function pesan()
    {
        return [
            'singkatan.required' => 'Singkatan perizinan wajib diisi.',
            'singkatan.max' => 'Singkatan maksimal 20 karakter.',
            'biaya_jenis.required' => 'Pilih jenis biaya: Gratis atau input manual.',
            'biaya_jenis.in' => 'Pilih jenis biaya: Gratis atau input manual.',
            'biaya_nominal.required_if' => 'Nominal biaya wajib diisi (angka rupiah).',
            'biaya_nominal.integer' => 'Nominal biaya harus berupa angka bulat tanpa titik atau koma.',
            'biaya_nominal.min' => 'Nominal biaya harus lebih dari 0. Pilih "Gratis" untuk biaya Rp 0.',
            'formulir_file.required' => 'File formulir wajib diunggah (PDF, DOC, atau DOCX).',
            'formulir_file.mimes' => 'Formulir harus berupa file PDF, DOC, atau DOCX.',
            'formulir_file.max' => 'Ukuran file formulir maksimal 5 MB.',
            'formulir_file.uploaded' => 'File formulir gagal diunggah. Pastikan ukurannya maksimal 5 MB.',
        ];
    }

    /** Ubah isian form menjadi kolom database: teks biaya, singkatan rapi, dan file formulir */
    private function siapkanData(Request $request, array $validated, $permit)
    {
        $validated['singkatan'] = trim($validated['singkatan']);

        if ($validated['biaya_jenis'] === 'manual') {
            $validated['biaya_nominal'] = (int) $validated['biaya_nominal'];
        } else {
            $validated['biaya_nominal'] = 0;
        }
        $validated['biaya'] = PermitType::formatBiaya($validated['biaya_nominal']);
        unset($validated['biaya_jenis']);

        if ($request->hasFile('formulir_file')) {
            $validated['formulir_url'] = GambarUnggah::simpanBerkas(
                $request->file('formulir_file'),
                PermitType::FOLDER_FORMULIR,
                ['pdf', 'doc', 'docx']
            );
            if ($permit) {
                GambarUnggah::hapus($permit->formulir_url, PermitType::FOLDER_FORMULIR);
            }
        }
        unset($validated['formulir_file']);

        return $validated;
    }
}
