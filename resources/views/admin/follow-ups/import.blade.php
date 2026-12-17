@extends('layouts.admin')

@section('title', 'Impor CSV Tindak Lanjut Pengaduan')
@section('page-title', 'Impor Tindak Lanjut Pengaduan dari CSV')

@section('content')
<div class="max-w-3xl space-y-6">

    @if(session('kesalahan_impor'))
        <div class="p-4 rounded-2xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-sm" role="alert">
            <div class="font-bold mb-1">Impor dibatalkan. Tidak ada data yang disimpan.</div>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach(session('kesalahan_impor') as $pesan)<li>{{ $pesan }}</li>@endforeach
            </ul>
            @if((int) session('sisa_kesalahan') > 0)
                <p class="text-xs mt-2">&hellip; dan {{ session('sisa_kesalahan') }} kesalahan lainnya. Perbaiki yang tampil lalu unggah ulang.</p>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs" role="alert">
            <ul class="list-disc list-inside">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-5">
        <div class="text-sm text-slate-300 space-y-2">
            <p>Gunakan file CSV untuk memasukkan banyak data sekaligus. Mulai dari template agar judul kolomnya benar.</p>
            <ul class="list-disc list-inside text-xs text-slate-400 space-y-1">
                <li>Maksimal <strong>{{ number_format($maksBaris, 0, ',', '.') }} baris</strong> dan <strong>{{ $maksKb / 1024 }} MB</strong> per unggahan.</li>
                <li>Kolom: <code class="text-slate-200">{{ implode(', ', $kolom) }}</code></li>
                <li>Tanggal ditulis <code class="text-slate-200">2026-01-31</code> atau <code class="text-slate-200">31/01/2026</code>. Kolom <code class="text-slate-200">status</code>: proses, selesai, atau tidak dapat ditindaklanjuti (kosong = proses).</li>
                <li>Pemisah koma atau titik koma, encoding UTF-8 (di Excel: Simpan Sebagai &rarr; CSV UTF-8).</li>
                <li><strong>Satu baris salah membatalkan seluruh impor</strong>; Anda akan diberi daftar baris yang salah.</li>
            </ul>
            <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-xs text-amber-200">
                Data ganda <strong>tidak dideteksi</strong>. Mengunggah file yang sama dua kali akan membuat data tercatat dua kali.
            </div>
        </div>

        <a href="{{ route('admin.follow-ups.template') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Unduh Template CSV
        </a>

        <form id="formImpor" action="{{ route('admin.follow-ups.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-4 border-t border-slate-800">
            @csrf
            <div>
                <label for="berkas_csv" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">File CSV</label>
                <input type="file" id="berkas_csv" name="berkas_csv" accept=".csv,text/csv" required
                       class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" id="tombolImpor" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 disabled:opacity-70 disabled:cursor-wait text-white rounded-xl text-sm font-bold transition shadow-md shadow-blue-600/30 inline-flex items-center gap-2">
                    <svg id="spinnerImpor" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span id="teksImpor">Impor</span>
                </button>
                <a href="{{ route('admin.follow-ups.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-sm font-semibold transition">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    var form = document.getElementById('formImpor');
    if (!form) { return; }
    form.addEventListener('submit', function () {
      var tombol = document.getElementById('tombolImpor');
      tombol.disabled = true;
      document.getElementById('spinnerImpor').classList.remove('hidden');
      document.getElementById('teksImpor').textContent = 'Memproses...';
    });
  })();
</script>
@endpush
