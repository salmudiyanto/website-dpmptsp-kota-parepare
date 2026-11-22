<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\InvestmentProject;

class InvestmentProjectController extends Controller
{
    public function index()
    {
        $projects = InvestmentProject::orderBy('urutan', 'asc')->get();
        return view('admin.investment-projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.investment-projects.form', ['project' => new InvestmentProject()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'nullable|string|max:150|unique:investment_projects,slug',
            'sektor' => 'required|string|max:100',
            'nilai_investasi' => 'required|string|max:50',
            'lokasi' => 'required|string|max:150',
            'status' => 'required|string|max:50',
            'gambar' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'deskripsi_lengkap' => 'nullable|string',
            'highlight' => 'nullable|string|max:255',
            'skema_kerjasama' => 'nullable|string|max:100',
            'file_prospektus' => 'nullable|string|max:255',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'warna_marker' => 'nullable|string|max:20',
            'urutan' => 'nullable|integer',
        ]);

        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['judul']);
        $validated['warna_marker'] = ($validated['warna_marker'] ?? null) ?: '#0B57D0';
        $validated['tampil_di_peta'] = $request->has('tampil_di_peta');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        InvestmentProject::create($validated);

        return redirect()->route('admin.investment-projects.index')->with('success', 'Proyek investasi berhasil ditambahkan.');
    }

    public function edit(InvestmentProject $investment_project)
    {
        return view('admin.investment-projects.form', ['project' => $investment_project]);
    }

    public function update(Request $request, InvestmentProject $investment_project)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'slug' => 'required|string|max:150|unique:investment_projects,slug,' . $investment_project->id,
            'sektor' => 'required|string|max:100',
            'nilai_investasi' => 'required|string|max:50',
            'lokasi' => 'required|string|max:150',
            'status' => 'required|string|max:50',
            'gambar' => 'required|string|max:255',
            'deskripsi_singkat' => 'required|string',
            'deskripsi_lengkap' => 'nullable|string',
            'highlight' => 'nullable|string|max:255',
            'skema_kerjasama' => 'nullable|string|max:100',
            'file_prospektus' => 'nullable|string|max:255',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'warna_marker' => 'nullable|string|max:20',
            'urutan' => 'nullable|integer',
        ]);

        $validated['tampil_di_peta'] = $request->has('tampil_di_peta');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $investment_project->update($validated);

        return redirect()->route('admin.investment-projects.index')->with('success', 'Proyek investasi berhasil diperbarui.');
    }

    public function destroy(InvestmentProject $investment_project)
    {
        $investment_project->delete();
        return redirect()->route('admin.investment-projects.index')->with('success', 'Proyek investasi berhasil dihapus.');
    }
}

