@extends('layouts.admin')

@section('title', $partner->exists ? 'Edit Mitra Instansi' : 'Tambah Mitra Instansi')
@section('page-title', $partner->exists ? 'Edit Mitra Instansi' : 'Tambah Mitra Instansi Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $partner->exists ? route('admin.partners.update', $partner->id) : route('admin.partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Logo Instansi</label>
                    <div class="flex items-center gap-4">
                        <div class="w-24 h-16 rounded-xl border-2 border-dashed border-slate-700 bg-slate-950 flex items-center justify-center p-2 overflow-hidden shrink-0">
                            @if($partner->logo)
                                <img id="logo-preview" src="{{ asset($partner->logo) }}" alt="Logo {{ $partner->nama }}" class="max-w-full max-h-full object-contain">
                            @else
                                <img id="logo-preview" src="" alt="Pratinjau logo" class="max-w-full max-h-full object-contain hidden">
                                <span id="logo-kosong" class="text-[10px] text-slate-500 text-center">Belum ada logo</span>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo_file" accept=".jpg,.jpeg,.png,.svg,.webp"
                                   class="w-full text-xs text-slate-300 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-800 file:text-white file:text-xs hover:file:bg-slate-700">
                            <p class="text-[11px] text-slate-500 mt-1.5">Format JPG, PNG, SVG, atau WEBP, maksimal 2 MB.{{ $partner->exists ? ' Kosongkan jika tidak ingin mengganti logo.' : '' }}</p>
                            @error('logo_file')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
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
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.querySelector('input[name="logo_file"]');
    if (!input) return;
    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;
        var img = document.getElementById('logo-preview');
        img.src = URL.createObjectURL(file);
        img.classList.remove('hidden');
        var kosong = document.getElementById('logo-kosong');
        if (kosong) kosong.classList.add('hidden');
    });
});
</script>
@endpush
@endsection

