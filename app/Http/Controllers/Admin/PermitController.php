<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'slug' => 'nullable|string|max:120|unique:permit_types,slug',
            'opd_id' => 'required|exists:opds,id',
            'durasi' => 'required|string|max:50',
            'biaya' => 'required|string|max:100',
            'dasar_hukum' => 'required|string|max:255',
            'formulir_url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
            'syarat_list' => 'nullable|string',
        ]);

        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['nama']);
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $permit = PermitType::create($validated);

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
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'slug' => 'required|string|max:120|unique:permit_types,slug,' . $permit->id,
            'opd_id' => 'required|exists:opds,id',
            'durasi' => 'required|string|max:50',
            'biaya' => 'required|string|max:100',
            'dasar_hukum' => 'required|string|max:255',
            'formulir_url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
            'syarat_list' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $permit->update($validated);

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
        $permit->delete();
        return redirect()->route('admin.permits.index')->with('success', 'Master izin berhasil dihapus.');
    }
}

