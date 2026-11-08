<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KeyMetric;

class KeyMetricController extends Controller
{
    public function index()
    {
        $metrics = KeyMetric::orderBy('urutan', 'asc')->get();
        return view('admin.key-metrics.index', compact('metrics'));
    }

    public function create()
    {
        return view('admin.key-metrics.form', ['metric' => new KeyMetric()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:20',
            'nilai' => 'required|string|max:30',
            'suffix' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        KeyMetric::create($validated);

        return redirect()->route('admin.key-metrics.index')->with('success', 'Angka capaian kinerja berhasil ditambahkan.');
    }

    public function edit(KeyMetric $key_metric)
    {
        return view('admin.key-metrics.form', ['metric' => $key_metric]);
    }

    public function update(Request $request, KeyMetric $key_metric)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:100',
            'prefix' => 'nullable|string|max:20',
            'nilai' => 'required|string|max:30',
            'suffix' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $key_metric->update($validated);

        return redirect()->route('admin.key-metrics.index')->with('success', 'Angka capaian kinerja berhasil diperbarui.');
    }

    public function destroy(KeyMetric $key_metric)
    {
        $key_metric->delete();
        return redirect()->route('admin.key-metrics.index')->with('success', 'Angka capaian kinerja berhasil dihapus.');
    }
}

