<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Opd;

class OpdController extends Controller
{
    public function index()
    {
        $opds = Opd::withCount('permitTypes')->orderBy('nama_dinas', 'asc')->get();
        return view('admin.opds.index', compact('opds'));
    }

    public function create()
    {
        return view('admin.opds.form', ['opd' => new Opd()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dinas' => 'required|string|max:150|unique:opds,nama_dinas',
            'alamat_dinas' => 'required|string|max:1000',
            'nama_operator' => 'required|string|max:100',
        ]);

        Opd::create($validated);

        return redirect()->route('admin.opds.index')->with('success', 'OPD berhasil ditambahkan.');
    }

    public function edit(Opd $opd)
    {
        return view('admin.opds.form', compact('opd'));
    }

    public function update(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'nama_dinas' => ['required', 'string', 'max:150', Rule::unique('opds', 'nama_dinas')->ignore($opd->id)],
            'alamat_dinas' => 'required|string|max:1000',
            'nama_operator' => 'required|string|max:100',
        ]);

        $opd->update($validated);

        return redirect()->route('admin.opds.index')->with('success', 'OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd)
    {
        $jumlahIzin = $opd->permitTypes()->count();

        if ($jumlahIzin > 0) {
            return redirect()->route('admin.opds.index')->with(
                'error',
                'OPD tidak dapat dihapus karena masih digunakan oleh ' . $jumlahIzin . ' jenis izin. Pindahkan izin tersebut ke OPD lain terlebih dahulu.'
            );
        }

        $opd->delete();

        return redirect()->route('admin.opds.index')->with('success', 'OPD berhasil dihapus.');
    }
}
