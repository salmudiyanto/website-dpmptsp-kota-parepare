<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('urutan', 'asc')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.form', ['partner' => new Partner()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'singkatan' => 'nullable|string|max:10',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'deskripsi' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $validated['singkatan'] = ($validated['singkatan'] ?? null) ?: strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $validated['nama']), 0, 2));
        $logo = $this->simpanLogo($request);
        if ($logo) {
            $validated['logo'] = $logo;
        }
        unset($validated['logo_file']);
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        Partner::create($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Mitra instansi berhasil ditambahkan.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.form', ['partner' => $partner]);
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'singkatan' => 'nullable|string|max:10',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'deskripsi' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $logo = $this->simpanLogo($request);
        if ($logo) {
            $this->hapusLogoLama($partner->logo);
            $validated['logo'] = $logo;
        }
        unset($validated['logo_file']);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $partner->update($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Mitra instansi berhasil diperbarui.');
    }

    public function destroy(Partner $partner)
    {
        $this->hapusLogoLama($partner->logo);
        $partner->delete();
        return redirect()->route('admin.partners.index')->with('success', 'Mitra instansi berhasil dihapus.');
    }

    /** Simpan logo yang diunggah ke public/uploads/partners; mengembalikan path relatif atau null */
    private function simpanLogo(Request $request)
    {
        if (!$request->hasFile('logo_file')) {
            return null;
        }

        $file = $request->file('logo_file');
        $nama = Str::slug($request->input('nama')) . '-' . uniqid() . '.' . ($file->getClientOriginalExtension() ?: 'png');
        $file->move(public_path('uploads/partners'), $nama);

        return 'uploads/partners/' . $nama;
    }

    private function hapusLogoLama($path)
    {
        if ($path && strpos($path, 'uploads/partners/') === 0 && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
