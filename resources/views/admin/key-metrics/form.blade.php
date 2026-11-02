@extends('layouts.admin')

@section('title', $metric->exists ? 'Edit Metrik Kinerja' : 'Tambah Metrik Kinerja')
@section('page-title', $metric->exists ? 'Edit Angka Capaian Kinerja' : 'Tambah Angka Capaian Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $metric->exists ? route('admin.key-metrics.update', $metric->id) : route('admin.key-metrics.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($metric->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Indikator Kinerja</label>
                    <input type="text" name="label" value="{{ old('label', $metric->label) }}" required placeholder="Contoh: Realisasi Investasi / Izin Berhasil Diterbitkan"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Awalan Angka (Prefix)</label>
                    <input type="text" name="prefix" value="{{ old('prefix', $metric->prefix) }}" placeholder="Rp "
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nilai Angka Counter</label>
                    <input type="text" name="nilai" value="{{ old('nilai', $metric->nilai) }}" required placeholder="1.42 / 4850 / 88.65"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-bold">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Akhiran Angka (Suffix)</label>
                    <input type="text" name="suffix" value="{{ old('suffix', $metric->suffix) }}" placeholder=" T / + / Hari / / 100"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $metric->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Uraian / Deskripsi Capaian</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Tercapai 108% dari target rencana strategis..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $metric->deskripsi) }}</textarea>
                </div>

                <div class="flex items-center pt-2">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $metric->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Beranda</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.key-metrics.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $metric->exists ? 'Simpan Perubahan' : 'Tambah Metrik' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

