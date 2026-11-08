@extends('layouts.admin')

@section('title', $opd->exists ? 'Edit OPD' : 'Tambah OPD')
@section('page-title', $opd->exists ? 'Edit OPD' : 'Tambah OPD Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $opd->exists ? route('admin.opds.update', $opd->id) : route('admin.opds.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($opd->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Dinas</label>
                    <input type="text" name="nama_dinas" value="{{ old('nama_dinas', $opd->nama_dinas) }}" required maxlength="150" placeholder="Contoh: Dinas Kesehatan"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nama_dinas')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Alamat Dinas</label>
                    <textarea name="alamat_dinas" rows="3" required maxlength="1000" placeholder="Alamat lengkap kantor dinas..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat_dinas', $opd->alamat_dinas) }}</textarea>
                    @error('alamat_dinas')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Operator</label>
                    <input type="text" name="nama_operator" value="{{ old('nama_operator', $opd->nama_operator) }}" required maxlength="100" placeholder="Nama petugas / kontak di dinas ini"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nama_operator')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.opds.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $opd->exists ? 'Simpan Perubahan' : 'Tambah OPD' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
