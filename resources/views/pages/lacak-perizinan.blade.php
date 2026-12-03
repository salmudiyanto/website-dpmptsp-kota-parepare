@extends('layouts.app')

@section('title', 'Lacak Perizinan - DPMPTSP Kota Parepare')
@section('meta_description', 'Lacak status permohonan perizinan Anda di DPMPTSP Kota Parepare dengan memasukkan nomor pendaftaran.')

@section('content')

  <x-page-header
    title="Lacak Perizinan"
    subtitle="Masukkan nomor pendaftaran untuk melihat status dan tahapan proses permohonan perizinan Anda."
    :breadcrumb="['Lacak Perizinan' => '']"
  />

  <div class="py-12 sm:py-16 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-8 space-y-8">

      <!-- Form pencarian -->
      <div data-reveal="fade-up" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
        <form id="formLacak" method="GET" action="{{ route('lacak-perizinan') }}" novalidate>
          <label for="nomor" class="block text-sm font-bold text-slate-800 mb-2">Nomor Pendaftaran</label>
          <div class="flex flex-col sm:flex-row gap-3">
            <input type="text" id="nomor" name="nomor" value="{{ $nomor }}" maxlength="50" required autocomplete="off"
                   placeholder="Contoh: 2026090123" inputmode="numeric"
                   class="flex-1 rounded-full border border-slate-300 px-5 py-3 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" id="tombolCari"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] disabled:opacity-70 disabled:cursor-not-allowed text-white px-8 py-3 text-sm font-semibold shadow-sm transition">
              <svg id="ikonCari" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              <svg id="ikonLoading" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
              <span id="teksCari">Cari</span>
            </button>
          </div>
          @if($pesanError)
            <p class="mt-3 text-sm font-semibold text-rose-600" role="alert">{{ $pesanError }}</p>
          @endif
        </form>

        <p class="mt-5 text-xs text-slate-500 leading-relaxed">
          Nomor pendaftaran berupa angka dan tercantum pada bukti pendaftaran permohonan Anda.
        </p>
      </div>

      @if($dicari && !$pesanError)
        @if($berkas)
          <!-- Hasil: detail berkas -->
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
              <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Nomor Pendaftaran</p>
                <h2 class="text-2xl font-extrabold text-slate-900">{{ $berkas['nomor'] }}</h2>
              </div>
              @php
                // Warna menurut jenis status: selesai (hijau), perlu tindakan pemohon (merah), diproses (biru)
                $badgeJenis = [
                    'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'perlu_tindakan' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'proses' => 'bg-blue-50 text-blue-700 border-blue-200',
                ];
                $badge = isset($badgeJenis[$berkas['jenis']]) ? $badgeJenis[$berkas['jenis']] : $badgeJenis['proses'];
              @endphp
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $badge }}">{{ $berkas['status'] }}</span>
            </div>

            @if($berkas['jenis'] === 'perlu_tindakan')
              <p class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 leading-relaxed">
                Berkas Anda dikembalikan karena ada yang kurang. Silakan lengkapi berkas, atau
                <a href="{{ route('pengaduan') }}" class="font-semibold underline">hubungi layanan kami</a> untuk informasi lebih lanjut.
              </p>
            @endif

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm">
              <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Nama Pemohon</dt><dd class="mt-1 text-slate-900 font-semibold">{{ $berkas['nama'] }}</dd></div>
              <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Nama Izin</dt><dd class="mt-1 text-slate-900 font-semibold">{{ $berkas['izin'] }}</dd></div>
              <div class="sm:col-span-2"><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Alamat</dt><dd class="mt-1 text-slate-900 font-semibold">{{ $berkas['alamat'] }}</dd></div>
            </dl>

            <!-- Tahapan -->
            <h3 class="mt-8 mb-4 text-sm font-bold text-slate-800">Tahapan Proses</h3>
            <ol>
              @foreach($berkas['langkah'] as $langkah)
                <li class="flex gap-4">
                  <div class="flex flex-col items-center">
                    <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $langkah['selesai'] ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }}">
                      @if($langkah['selesai'])
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                      @else
                        {{ $loop->iteration }}
                      @endif
                    </span>
                    @if(!$loop->last)<span class="w-0.5 flex-1 min-h-[1.5rem] {{ $langkah['selesai'] ? 'bg-emerald-300' : 'bg-slate-200' }}"></span>@endif
                  </div>
                  <div class="pb-6">
                    <p class="text-sm font-bold {{ $langkah['selesai'] ? 'text-slate-900' : 'text-slate-500' }}">{{ $langkah['label'] }}</p>
                    <p class="text-xs mt-0.5 {{ $langkah['selesai'] ? 'text-slate-600' : 'text-slate-400' }}">{{ $langkah['tanggal'] ?: 'Belum' }}</p>
                  </div>
                </li>
              @endforeach
            </ol>
          </div>
        @else
          <!-- Hasil: tidak ditemukan -->
          <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm text-center">
            <h2 class="text-lg font-extrabold text-slate-900">Data tidak ditemukan</h2>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
              Nomor pendaftaran <strong>{{ $nomor }}</strong> tidak ditemukan. Periksa kembali nomor Anda, atau
              <a href="{{ route('pengaduan') }}" class="font-semibold text-blue-700 hover:underline">hubungi layanan pengaduan</a> bila membutuhkan bantuan.
            </p>
          </div>
        @endif
      @endif

    </div>
  </div>

@endsection

@push('scripts')
<script>
  (function () {
    var form = document.getElementById('formLacak');
    var tombol = document.getElementById('tombolCari');
    if (!form || !tombol) { return; }

    function reset() {
      tombol.disabled = false;
      document.getElementById('teksCari').textContent = 'Cari';
      document.getElementById('ikonCari').classList.remove('hidden');
      document.getElementById('ikonLoading').classList.add('hidden');
    }

    form.addEventListener('submit', function (e) {
      if (tombol.disabled) { e.preventDefault(); return; }
      tombol.disabled = true;
      document.getElementById('teksCari').textContent = 'Mencari...';
      document.getElementById('ikonCari').classList.add('hidden');
      document.getElementById('ikonLoading').classList.remove('hidden');
    });

    // Tombol Back browser memulihkan halaman dari cache: aktifkan lagi tombolnya
    window.addEventListener('pageshow', reset);
  })();
</script>
@endpush
