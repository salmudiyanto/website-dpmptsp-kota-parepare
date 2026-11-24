@extends('layouts.admin')

@section('title', $download->exists ? 'Edit Dokumen Unduhan' : 'Tambah Dokumen Unduhan')
@section('page-title', $download->exists ? 'Edit Dokumen Unduhan' : 'Tambah Dokumen Unduhan Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $download->exists ? route('admin.downloads.update', $download->id) : route('admin.downloads.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($download->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @if($download->otomatisDariIzin())
                <div class="sm:col-span-2 rounded-xl border border-blue-500/30 bg-blue-500/10 px-4 py-3 text-xs text-blue-200">
                    Dokumen ini dibuat <strong>otomatis dari Master Izin &amp; Syarat</strong>
                    @if($download->izin)
                        (<a href="{{ route('admin.permits.edit', $download->izin->id) }}" class="underline font-semibold">{{ $download->izin->nama }}</a>)
                    @endif
                    . File dan kategorinya diatur dari Master Izin; di sini hanya judul, tanggal publikasi, dan status tampil yang bisa diubah.
                </div>
                @endif

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Dokumen / Formulir</label>
                    <input type="text" name="judul" value="{{ old('judul', $download->judul) }}" required placeholder="Contoh: Formulir Permohonan Izin Praktik Dokter"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                @unless($download->otomatisDariIzin())
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Berkas</label>
                    <select name="kategori" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(array_unique(array_filter(array_merge(\App\Models\Download::kategoriUntuk(Auth::user()), [$download->kategori]))) as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $download->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nomor Regulasi (Opsional)</label>
                    <input type="text" name="nomor_regulasi" value="{{ old('nomor_regulasi', $download->nomor_regulasi) }}" placeholder="Contoh: Perwali No. 12 Tahun 2024"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                @else
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Berkas</label>
                    <div class="w-full px-4 py-2.5 bg-slate-950/60 border border-slate-800 rounded-xl text-slate-300 text-sm">{{ $download->kategori }}</div>
                </div>
                @endunless

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Publikasi</label>
                    <input type="date" name="tanggal_publikasi" value="{{ old('tanggal_publikasi', $download->tanggal_publikasi ? $download->tanggal_publikasi->format('Y-m-d') : date('Y-m-d')) }}" required
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                @unless($download->otomatisDariIzin())
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Jumlah Unduhan Awal</label>
                    <input type="number" name="unduh_count" value="{{ old('unduh_count', $download->unduh_count ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2 pt-4 border-t border-slate-800">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Unggah File Dokumen (PDF, DOCX, XLSX)</label>
                    <input type="file" name="file_upload" accept=".pdf,.docx,.xlsx,.doc,.xls"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500">
                    <span class="text-[11px] text-slate-400 mt-1 block">Maksimal 20 MB. Atau masukkan URL file eksternal di bawah. Dokumen kategori sekretariat (Renja, Renstra, LKPJ, dst.): wajib PDF, maksimal 10 MB, tanpa tautan eksternal.</span>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tautan URL Berkas Eksternal (Opsional)</label>
                    <input type="text" name="file_path" value="{{ old('file_path', $download->file_path) }}" placeholder="https://drive.google.com/... atau #"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                @endunless

                <div class="flex items-center pt-2">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $download->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Pusat Unduhan</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.downloads.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $download->exists ? 'Simpan Perubahan' : 'Tambah Dokumen' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

