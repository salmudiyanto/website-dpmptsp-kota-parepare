<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermitStep;

class PermitStepController extends Controller
{
    public function index()
    {
        $steps = PermitStep::orderBy('urutan', 'asc')->get();
        return view('admin.permit-steps.index', compact('steps'));
    }

    public function create()
    {
        return view('admin.permit-steps.form', ['step' => new PermitStep()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_langkah' => 'required|string|max:10',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'estimasi_waktu' => 'required|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        PermitStep::create($validated);

        return redirect()->route('admin.permit-steps.index')->with('success', 'Langkah alur perizinan berhasil ditambahkan.');
    }

    public function edit(PermitStep $permit_step)
    {
        return view('admin.permit-steps.form', ['step' => $permit_step]);
    }

    public function update(Request $request, PermitStep $permit_step)
    {
        $validated = $request->validate([
            'nomor_langkah' => 'required|string|max:10',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'required|string',
            'estimasi_waktu' => 'required|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $permit_step->update($validated);

        return redirect()->route('admin.permit-steps.index')->with('success', 'Langkah alur perizinan berhasil diperbarui.');
    }

    public function destroy(PermitStep $permit_step)
    {
        $permit_step->delete();
        return redirect()->route('admin.permit-steps.index')->with('success', 'Langkah alur perizinan berhasil dihapus.');
    }
}

