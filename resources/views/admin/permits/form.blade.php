@extends('layouts.admin')

@section('title', $permit->exists ? 'Edit Master Izin' : 'Tambah Master Izin')
@section('page-title', $permit->exists ? 'Edit Master Jenis Izin' : 'Tambah Master Jenis Izin Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $permit->exists ? route('admin.permits.update', $permit->id) : route('admin.permits.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($permit->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Perizinan</label>
                    <input type="text" name="nama" value="{{ old('nama', $permit->nama) }}" required placeholder="Contoh: Surat Izin Praktik (SIP) Dokter"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL (Identifier)</label>
                    <input type="text" name="slug" value="{{ old('slug', $permit->slug) }}" placeholder="sip-dokter"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="text-[11px] text-slate-500 mt-1 block">Biarkan kosong untuk otomatis dari nama.</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">OPD Penanggung Jawab</label>
                    @if($opds->isEmpty())
                        <div class="px-4 py-2.5 bg-slate-950 border border-amber-500/40 rounded-xl text-xs text-amber-400">
                            Belum ada data OPD.
                            <a href="{{ route('admin.opds.create') }}" class="underline font-semibold hover:text-amber-300">Tambah OPD terlebih dahulu</a>.
                        </div>
                    @else
                        <select name="opd_id" required
                                class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="" disabled {{ old('opd_id', $permit->opd_id) ? '' : 'selected' }}>— Pilih OPD —</option>
                            @foreach($opds as $opd)
                                <option value="{{ $opd->id }}" {{ (string) old('opd_id', $permit->opd_id) === (string) $opd->id ? 'selected' : '' }}>{{ $opd->nama_dinas }}</option>
                            @endforeach
                        </select>
                    @endif
                    @error('opd_id')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Estimasi Durasi Penyelesaian</label>
                    <input type="text" name="durasi" value="{{ old('durasi', $permit->durasi) }}" required placeholder="Contoh: 3 Hari Kerja / 7-14 Hari Kerja"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Biaya / Retribusi</label>
                    <input type="text" name="biaya" value="{{ old('biaya', $permit->biaya) }}" required placeholder="Rp 0,- (Gratis)"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Dasar Hukum Regulasi</label>
                    <input type="text" name="dasar_hukum" value="{{ old('dasar_hukum', $permit->dasar_hukum) }}" required placeholder="Permenkes No. 2052/Menkes/Per/X/2011 & Perwali Parepare"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">URL Unduh Formulir Terkait</label>
                    <input type="text" name="formulir_url" value="{{ old('formulir_url', $permit->formulir_url) }}" placeholder="#unduhan atau link dokumen"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Checklist Syarat -->
                <div class="sm:col-span-2 pt-4 border-t border-slate-800">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Daftar Berkas Persyaratan (1 Baris = 1 Syarat Dokumen)
                    </label>
                    <textarea name="syarat_list" rows="6" placeholder="Scan KTP Pemohon (Parepare / Keterangan Domisili)
Scan Surat Tanda Registrasi (STR)
Surat Rekomendasi Organisasi Profesi
Pas foto berwarna terbaru ukuran 4x6"
                              class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono leading-relaxed">{{ old('syarat_list', $syaratText) }}</textarea>
                    <span class="text-[11px] text-slate-400 mt-1 block">Tuliskan setiap syarat dokumen pada baris baru (tekan Enter untuk menambah syarat).</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $permit->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $permit->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Pengecek Persyaratan</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.permits.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $permit->exists ? 'Simpan Perubahan' : 'Tambah Jenis Izin' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

