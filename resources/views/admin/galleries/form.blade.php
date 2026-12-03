@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')
@section('page-title', $gallery->exists ? 'Edit Dokumentasi Foto' : 'Tambah Dokumentasi Foto Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($gallery->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Keterangan / Judul Foto</label>
                    <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" required placeholder="Contoh: Pelayanan Tatap Muka di Mall Pelayanan Publik"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Foto</label>
                    @php $kategoriSaatIni = old('kategori', $gallery->kategori); @endphp
                    <select name="kategori" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih kategori --</option>
                        @foreach(array_unique(array_filter(array_merge(\App\Models\Gallery::KATEGORI, [$gallery->kategori]))) as $opsi)
                            <option value="{{ $opsi }}" {{ $kategoriSaatIni === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $gallery->tanggal_kegiatan ? $gallery->tanggal_kegiatan->format('Y-m-d') : date('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Foto Dokumentasi {!! $gallery->exists ? '' : '<span class="text-rose-400">*</span>' !!}</label>
                    @if($gallery->exists && $gallery->gambar_url)
                        <img id="pratinjauFoto" src="{{ $gallery->gambar_url }}" alt="Foto saat ini" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover">
                    @else
                        <img id="pratinjauFoto" src="" alt="Pratinjau foto" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover hidden">
                    @endif
                    <input type="file" name="gambar" id="inputFoto" accept="image/jpeg,image/png,image/webp" {{ $gallery->exists ? '' : 'required' }}
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1.5 text-[11px] text-slate-500">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.{{ $gallery->exists ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</p>
                    @error('gambar')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $gallery->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Galeri</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $gallery->exists ? 'Simpan Perubahan' : 'Tambah Foto' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


@push('scripts')
<script>
  (function () {
    var input = document.getElementById('inputFoto');
    var gambar = document.getElementById('pratinjauFoto');
    if (!input || !gambar) { return; }
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) { return; }
      gambar.src = URL.createObjectURL(file);
      gambar.classList.remove('hidden');
    });
  })();
</script>
@endpush
