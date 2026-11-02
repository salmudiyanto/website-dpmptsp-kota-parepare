<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\ServiceApp;

class ServiceAppController extends Controller
{
    public function index()
    {
        $apps = ServiceApp::orderBy('urutan', 'asc')->get();
        return view('admin.service-apps.index', compact('apps'));
    }

    public function create()
    {
        return view('admin.service-apps.form', ['app' => new ServiceApp()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'pengelola' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'badge' => 'nullable|string|max:50',
            'deskripsi' => 'required|string',
            'url' => 'required|string|max:255',
            'urutan' => 'nullable|integer',
            'gambar' => 'nullable|string|max:255',
            'gambar_file' => 'nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::slug($request->nama) . '-' . time() . '.' . $ext;
            $destinationPath = public_path('images/aplikasi');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $validated['gambar'] = 'images/aplikasi/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = isset($validated['urutan']) && is_numeric($validated['urutan']) ? (int)$validated['urutan'] : 0;
        unset($validated['gambar_file']);

        ServiceApp::create($validated);

        return redirect()->route('admin.service-apps.index')->with('success', 'Aplikasi layanan berhasil ditambahkan.');
    }

    public function edit(ServiceApp $service_app)
    {
        return view('admin.service-apps.form', ['app' => $service_app]);
    }

    public function update(Request $request, ServiceApp $service_app)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'pengelola' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'badge' => 'nullable|string|max:50',
            'deskripsi' => 'required|string',
            'url' => 'required|string|max:255',
            'urutan' => 'nullable|integer',
            'gambar' => 'nullable|string|max:255',
            'gambar_file' => 'nullable|file|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar_file')) {
            $file = $request->file('gambar_file');
            $ext = $file->getClientOriginalExtension() ?: 'png';
            $filename = Str::slug($request->nama) . '-' . time() . '.' . $ext;
            $destinationPath = public_path('images/aplikasi');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);
            $validated['gambar'] = 'images/aplikasi/' . $filename;
        } elseif (!$request->filled('gambar')) {
            $validated['gambar'] = $service_app->gambar;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['urutan'] = isset($validated['urutan']) && is_numeric($validated['urutan']) ? (int)$validated['urutan'] : 0;
        unset($validated['gambar_file']);

        $service_app->update($validated);

        return redirect()->route('admin.service-apps.index')->with('success', 'Aplikasi layanan berhasil diperbarui.');
    }

    public function destroy(ServiceApp $service_app)
    {
        $service_app->delete();
        return redirect()->route('admin.service-apps.index')->with('success', 'Aplikasi layanan berhasil dihapus.');
    }
}

