@extends('layouts.admin')

@section('title', $partner->exists ? 'Edit Mitra Instansi' : 'Tambah Mitra Instansi')
@section('page-title', $partner->exists ? 'Edit Mitra Instansi' : 'Tambah Mitra Instansi Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $partner->exists ? route('admin.partners.update', $partner->id) : route('admin.partners.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($partner->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Instansi / Lembaga</label>
                    <input type="text" name="nama" value="{{ old('nama', $partner->nama) }}" required placeholder="Contoh: Kementerian Investasi / BKPM"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Inisial / Singkatan (2-3 Karakter)</label>
                    <input type="text" name="singkatan" value="{{ old('singkatan', $partner->singkatan) }}" placeholder="BK"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tautan Portal Resmi (URL)</label>
                    <input type="url" name="url" value="{{ old('url', $partner->url) }}" placeholder="https://bkpm.go.id"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Hubungan Sinergi</label>
                    <input type="text" name="deskripsi" value="{{ old('deskripsi', $partner->deskripsi) }}" placeholder="Contoh: Badan Koordinasi Penanaman Modal Republik Indonesia"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $partner->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Bagian Mitra</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $partner->exists ? 'Simpan Perubahan' : 'Tambah Mitra' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

