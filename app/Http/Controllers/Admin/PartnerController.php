<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
            'logo' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $validated['singkatan'] = $validated['singkatan'] ?: strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $validated['nama']), 0, 2));
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = $validated['urutan'] ?: 0;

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
            'logo' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = $validated['urutan'] ?: 0;

        $partner->update($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Mitra instansi berhasil diperbarui.');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.partners.index')->with('success', 'Mitra instansi berhasil dihapus.');
    }
}

