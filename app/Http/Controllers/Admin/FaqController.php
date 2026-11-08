<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('urutan', 'asc')->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.faqs.form', ['faq' => new Faq()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        Faq::create($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', ['faq' => $faq]);
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = ($validated['urutan'] ?? null) ?: 0;

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil dihapus.');
    }
}

