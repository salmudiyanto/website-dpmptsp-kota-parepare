@extends('layouts.admin')

@section('title', $step->exists ? 'Edit Langkah Alur' : 'Tambah Langkah Alur')
@section('page-title', $step->exists ? 'Edit Langkah Alur' : 'Tambah Langkah Alur Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $step->exists ? route('admin.permit-steps.update', $step->id) : route('admin.permit-steps.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($step->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nomor Langkah</label>
                    <input type="text" name="nomor_langkah" value="{{ old('nomor_langkah', $step->nomor_langkah) }}" required placeholder="Contoh: 01, 02"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Estimasi Waktu (SLA)</label>
                    <input type="text" name="estimasi_waktu" value="{{ old('estimasi_waktu', $step->estimasi_waktu) }}" required placeholder="Contoh: 15 Menit / 1-3 Hari Kerja"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Langkah</label>
                    <input type="text" name="judul" value="{{ old('judul', $step->judul) }}" required placeholder="Contoh: Pembuatan Akun & NIK"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Instruksi Langkah</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Uraikan detail apa yang harus dilakukan pemohon..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $step->deskripsi) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $step->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $step->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Aktifkan Langkah Ini</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.permit-steps.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $step->exists ? 'Simpan Perubahan' : 'Tambah Langkah' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

