<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InvestmentFactor;

class InvestmentFactorController extends Controller
{
    public function index()
    {
        $factors = InvestmentFactor::orderBy('urutan', 'asc')->get();
        return view('admin.investment-factors.index', compact('factors'));
    }

    public function create()
    {
        return view('admin.investment-factors.form', ['factor' => new InvestmentFactor(), 'badgesText' => '']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_label' => 'required|string|max:100',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'icon' => 'required|string|max:50',
            'badges_raw' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        $badges = [];
        if (!empty($request->badges_raw)) {
            $lines = explode("\n", str_replace("\r", "", $request->badges_raw));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $badges[] = $trimmed;
                }
            }
        }

        $validated['badges'] = $badges;
        $validated['is_highlight_full'] = $request->has('is_highlight_full');
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        InvestmentFactor::create($validated);

        return redirect()->route('admin.investment-factors.index')->with('success', 'Faktor daya tarik investasi berhasil ditambahkan.');
    }

    public function edit(InvestmentFactor $investment_factor)
    {
        $badgesText = is_array($investment_factor->badges) ? implode("\n", $investment_factor->badges) : '';
        return view('admin.investment-factors.form', ['factor' => $investment_factor, 'badgesText' => $badgesText]);
    }

    public function update(Request $request, InvestmentFactor $investment_factor)
    {
        $validated = $request->validate([
            'nomor_label' => 'required|string|max:100',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string',
            'icon' => 'required|string|max:50',
            'badges_raw' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        $badges = [];
        if (!empty($request->badges_raw)) {
            $lines = explode("\n", str_replace("\r", "", $request->badges_raw));
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (!empty($trimmed)) {
                    $badges[] = $trimmed;
                }
            }
        }

        $validated['badges'] = $badges;
        $validated['is_highlight_full'] = $request->has('is_highlight_full');
        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $investment_factor->update($validated);

        return redirect()->route('admin.investment-factors.index')->with('success', 'Faktor daya tarik investasi berhasil diperbarui.');
    }

    public function destroy(InvestmentFactor $investment_factor)
    {
        $investment_factor->delete();
        return redirect()->route('admin.investment-factors.index')->with('success', 'Faktor daya tarik investasi berhasil dihapus.');
    }
}

