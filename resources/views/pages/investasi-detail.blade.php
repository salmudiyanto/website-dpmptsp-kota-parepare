@extends('layouts.app')

@section('title', $proyek['judul'] . ' - Potensi Investasi Parepare')
@section('meta_description', $proyek['deskripsi'])

@section('content')

  <x-page-header 
    :title="$proyek['judul']" 
    :subtitle="$proyek['deskripsi']"
    :breadcrumb="['Investasi' => url('/investasi'), $proyek['sektor'] => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        <!-- Left Column: Gambar & Deskripsi Proyek -->
        <div data-reveal="fade-up" class="lg:col-span-8 space-y-8">
          <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-md">
            <img 
              src="{{ $proyek['gambar'] }}" 
              alt="{{ $proyek['judul'] }}" 
              class="w-full h-80 sm:h-96 object-cover"
            />
          </div>

          <div class="bg-slate-50 rounded-3xl p-6 sm:p-8 border border-slate-200">
            <h3 class="text-xl font-bold text-slate-900 mb-4">Profil & Deskripsi Proyek</h3>
            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
              {{ $proyek['deskripsi'] }}
            </p>
            @if(!empty($proyek['deskripsi_lengkap']) && $proyek['deskripsi_lengkap'] !== $proyek['deskripsi'])
              @foreach(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $proyek['deskripsi_lengkap'])), 'strlen') as $paragrafProyek)
                <p class="mt-4 text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $paragrafProyek }}</p>
              @endforeach
            @endif

            <div class="mt-6 pt-6 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
              @if(!empty($proyek['highlight']))
              <div class="p-4 bg-white rounded-xl border border-slate-200">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Keunggulan Lokasi:</span>
                <span class="font-bold text-slate-800">{{ $proyek['highlight'] }}</span>
              </div>
              @endif
              <div class="p-4 bg-white rounded-xl border border-slate-200">
                <span class="text-slate-400 block text-[11px] font-bold uppercase">Status Kesiapan:</span>
                <span class="font-bold text-emerald-600">{{ $proyek['status'] }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Card Ringkasan Finansial & Kontak -->
        <div data-reveal="fade-left" class="lg:col-span-4 space-y-6">
          <div class="spotlight-card bg-slate-50 rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-28">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Estimasi Kebutuhan Investasi</span>
            <div class="text-3xl font-extrabold text-[#0B57D0]">
              {{ $proyek['nilai_investasi'] }}
            </div>

            <div class="mt-6 space-y-3 text-xs sm:text-sm text-slate-600 border-t border-slate-200 pt-5">
              <div class="flex justify-between">
                <span>Sektor:</span>
                <strong class="text-slate-900">{{ $proyek['sektor'] }}</strong>
              </div>
              <div class="flex justify-between">
                <span>Lokasi:</span>
                <strong class="text-slate-900">{{ $proyek['lokasi'] }}</strong>
              </div>
              @if(!empty($proyek['skema_kerjasama']))
              <div class="flex justify-between">
                <span>Skema Kerjasama:</span>
                <strong class="text-slate-900">{{ $proyek['skema_kerjasama'] }}</strong>
              </div>
              @endif
            </div>

            <div class="mt-8 space-y-3">
              @php $waProyek = \App\Models\SiteSetting::whatsappLink('Halo Tim Promosi DPMPTSP, saya tertarik diskusi tentang proyek ' . $proyek['judul']); @endphp
              @if($waProyek)
              <a
                href="{{ $waProyek }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-sheen w-full inline-flex items-center justify-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white font-bold text-sm py-3.5 rounded-xl shadow transition"
              >
                <span>Konsultasi Proyek (WA)</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
              @endif

              @php
                $prospektus = trim((string) $proyek['file_prospektus']);
                $prospektusUrl = ($prospektus === '' || $prospektus === '#') ? null : (strpos($prospektus, 'http') === 0 ? $prospektus : asset($prospektus));
              @endphp
              @if($prospektusUrl)
              <a
                href="{{ $prospektusUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="w-full inline-flex items-center justify-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-semibold text-xs py-3 rounded-xl transition"
              >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh Prospektus (PDF)</span>
              </a>
              @endif
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>

@endsection

