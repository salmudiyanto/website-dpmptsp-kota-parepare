@extends('layouts.app')

@section('title', 'Katalog Potensi & Peluang Investasi - DPMPTSP Kota Parepare')
@section('meta_description', 'Katalog peluang investasi strategis Kota Parepare, potensi kawasan industri BACUKIKI, waterfront tourism Mattirotasi, insentif daerah, dan peta geospasial.')

@section('content')

  <x-page-header 
    title="Katalog Peluang & Potensi Investasi" 
    subtitle="Eksplorasi proyek strategis, iklim usaha yang ramah, infrastruktur pelabuhan, dan fasilitas insentif bagi calon investor di Kota Parepare."
    :breadcrumb="['Investasi' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- Mengapa Parepare Section -->
      @include('sections.mengapa-parepare')

      <!-- Peluang Proyek Section -->
      @include('sections.peluang-investasi')

      <!-- Peta Geospasial Section -->
      <div id="peta" class="mt-8">
        @include('sections.peta-potensi')
      </div>

      <!-- Insentif & Kemudahan Investasi -->
      <div data-reveal="zoom-in" class="mt-16 bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden">
        <div class="ambient-orb absolute -right-20 -bottom-20 w-72 h-72 bg-amber-400/15 rounded-full blur-2xl pointer-events-none"></div>
        <div class="max-w-3xl relative z-10">
          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-400 text-slate-900 mb-3">
            Paket Kemudahan Daerah
          </span>
          <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Fasilitas Insentif & Kepastian Berusaha</h3>
          <p class="mt-3 text-xs sm:text-sm text-blue-100 leading-relaxed">
            Pemerintah Kota Parepare memberikan keringanan pajak dan retribusi daerah bagi sektor investasi prioritas yang menyerap tenaga kerja lokal dan berkontribusi pada pengembangan kawasan industri.
          </p>
          @php $waPromosi = \App\Models\SiteSetting::whatsappLink('Halo Tim Promosi Investasi Parepare, saya ingin konsultasi peluang investasi'); @endphp
          @if($waPromosi)
          <div class="mt-6 flex flex-wrap gap-4">
            <a
              href="{{ $waPromosi }}"
              target="_blank"
              rel="noopener noreferrer"
              class="btn-sheen inline-flex items-center gap-2 bg-[#F9B219] hover:bg-[#e6a213] text-slate-900 px-6 py-3 rounded-xl font-bold text-sm shadow transition"
            >
              <span>Hubungi Tim Promosi Investasi (WA)</span>
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
          </div>
          @endif
        </div>
      </div>

    </div>
  </div>

@endsection

