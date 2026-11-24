@extends('layouts.admin')

@section('title', $permit->exists ? 'Edit Master Izin' : 'Tambah Master Izin')
@section('page-title', $permit->exists ? 'Edit Master Jenis Izin' : 'Tambah Master Jenis Izin Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $permit->exists ? route('admin.permits.update', $permit->id) : route('admin.permits.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Singkatan Perizinan <span class="text-rose-400">*</span></label>
                    <input type="text" name="singkatan" value="{{ old('singkatan', $permit->singkatan) }}" required maxlength="20" placeholder="Contoh: SIP"
                           class="w-full sm:w-1/2 px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="text-[11px] text-slate-500 mt-1 block">Maksimal 20 karakter. Singkatan tampil pada pencarian populer di beranda.</span>
                    @error('singkatan')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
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

                @php
                    $pilihanBiaya = $permit->pilihanBiaya();
                    $biayaJenis = old('biaya_jenis', $pilihanBiaya['jenis']);
                    $biayaNominal = old('biaya_nominal', $pilihanBiaya['nominal']);
                @endphp
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Biaya / Retribusi <span class="text-rose-400">*</span></label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-200">
                            <input type="radio" name="biaya_jenis" value="gratis" {{ $biayaJenis === 'gratis' ? 'checked' : '' }} required class="biaya-jenis text-blue-600 focus:ring-blue-500 bg-slate-950 border-slate-700">
                            <span>Rp. 0,- (Gratis)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-200">
                            <input type="radio" name="biaya_jenis" value="manual" {{ $biayaJenis === 'manual' ? 'checked' : '' }} class="biaya-jenis text-blue-600 focus:ring-blue-500 bg-slate-950 border-slate-700">
                            <span>Input manual</span>
                        </label>
                        <div id="blokBiayaManual" class="pl-6">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-slate-400">Rp</span>
                                <input type="number" name="biaya_nominal" id="biayaNominal" value="{{ $biayaNominal }}" min="1" step="1" placeholder="50000"
                                       class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-40">
                            </div>
                            <span id="contohBiaya" class="text-[11px] text-slate-500 mt-1 block"></span>
                        </div>
                    </div>
                    @error('biaya_jenis')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                    @error('biaya_nominal')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Dasar Hukum Regulasi</label>
                    <input type="text" name="dasar_hukum" value="{{ old('dasar_hukum', $permit->dasar_hukum) }}" required placeholder="Permenkes No. 2052/Menkes/Per/X/2011 & Perwali Parepare"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Formulir Terkait (PDF, DOC, DOCX) <span class="text-rose-400">*</span></label>
                    @if($permit->exists && $permit->punyaFileFormulir())
                        <p class="text-xs text-slate-300 mb-2">File saat ini: <a href="{{ $permit->formulir_unduh_url }}" target="_blank" rel="noopener" class="text-blue-400 underline">{{ basename($permit->formulir_url) }}</a></p>
                    @elseif($permit->exists)
                        <p class="text-xs text-amber-400 mb-2">Izin ini belum punya file formulir{{ $permit->formulir_url && !in_array(trim($permit->formulir_url), ['#', '-'], true) ? ' (masih memakai tautan lama: ' . $permit->formulir_url . ')' : '' }}. Unggah file formulir untuk menggantinya.</p>
                    @endif
                    <input type="file" name="formulir_file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" {{ $permit->exists && $permit->punyaFileFormulir() ? '' : 'required' }}
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <span class="text-[11px] text-blue-300 mt-1 block">File ini otomatis tampil di menu Unduhan Formulir.</span>
                    <span class="text-[11px] text-slate-500 mt-1 block">Maksimal 5 MB.{{ $permit->exists && $permit->punyaFileFormulir() ? ' Kosongkan jika tidak ingin mengganti file.' : '' }}</span>
                    @error('formulir_file')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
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

@push('scripts')
<script>
  (function () {
    var radios = document.querySelectorAll('.biaya-jenis');
    var nominal = document.getElementById('biayaNominal');
    var blok = document.getElementById('blokBiayaManual');
    var contoh = document.getElementById('contohBiaya');
    if (!radios.length || !nominal) { return; }

    function rupiah(angka) {
      return 'Rp ' + String(angka).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + ',-';
    }

    function perbarui() {
      var manual = document.querySelector('.biaya-jenis[value="manual"]').checked;
      nominal.disabled = !manual;
      nominal.required = manual;
      blok.style.opacity = manual ? '1' : '0.5';
      var angka = parseInt(nominal.value, 10);
      contoh.textContent = manual
        ? (angka > 0 ? 'Akan tampil: ' + rupiah(angka) : 'Isi angka tanpa titik, mis. 50000.')
        : 'Akan tampil: Rp 0,- (Gratis)';
    }

    Array.prototype.forEach.call(radios, function (r) { r.addEventListener('change', perbarui); });
    nominal.addEventListener('input', perbarui);
    perbarui();
  })();
</script>
@endpush
