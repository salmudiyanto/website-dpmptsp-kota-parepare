@extends('layouts.admin')

@section('title', $factor->exists ? 'Edit Faktor Keunggulan' : 'Tambah Faktor Keunggulan')
@section('page-title', $factor->exists ? 'Edit Faktor Keunggulan Investasi' : 'Tambah Faktor Keunggulan Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $factor->exists ? route('admin.investment-factors.update', $factor->id) : route('admin.investment-factors.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($factor->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Label Indeks Nomor</label>
                    <input type="text" name="nomor_label" value="{{ old('nomor_label', $factor->nomor_label) }}" required placeholder="Contoh: Faktor 01 • Geostrategis"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Icon SVG</label>
                    <select name="icon" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['map' => 'Peta (map)', 'truck' => 'Truk / Logistik (truck)', 'chart-bar' => 'Grafik Ekonomi (chart-bar)', 'sparkles' => 'Bintang / Wisata (sparkles)', 'shield-check' => 'Perlindungan / IPRO (shield-check)'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('icon', $factor->icon) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Keunggulan</label>
                    <input type="text" name="judul" value="{{ old('judul', $factor->judul) }}" required placeholder="Contoh: Posisi Geografis Strategis & Simpul Logistik Regional"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Persuasif</label>
                    <textarea name="deskripsi" rows="4" required placeholder="Uraikan potensi dan keunggulan untuk meyakinkan calon investor..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $factor->deskripsi) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Chips / Badges Metrik Kunci (1 Baris = 1 Badge)
                    </label>
                    <textarea name="badges_raw" rows="5" placeholder="Pintu Gerbang Trans-Sulawesi
Pusat Kawasan KAPET
Simpul Distribusi Ajatappareng
Koridor Selat Makassar"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">{{ old('badges_raw', $badgesText) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $factor->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-3 pt-4">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_highlight_full" value="1" {{ old('is_highlight_full', $factor->is_highlight_full) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan Lebar Penuh (12 Kolom + Tombol Aksi)</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $factor->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Aktifkan di Beranda</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.investment-factors.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $factor->exists ? 'Simpan Perubahan' : 'Tambah Faktor' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

