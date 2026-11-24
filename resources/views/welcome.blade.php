@extends('layouts.app')

@section('title', 'DPMPTSP Kota Parepare - Melayani Perizinan, Mendorong Investasi, Membangun Parepare')
@section('meta_description', 'Portal Resmi Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Parepare. Melayani perizinan cepat, transparan, dan mendorong kemudahan investasi.')

@section('content')

@php
  // Isi hero hanya dari Settings admin (menu Hero). Judul kosong memakai tagline/nama instansi dari Settings.
  $heroBadge = \App\Models\SiteSetting::get('hero_badge');
  $heroHeadline = trim((string) \App\Models\SiteSetting::get('hero_headline'));
  if ($heroHeadline === '') {
      $heroHeadline = trim((string) (\App\Models\SiteSetting::get('instansi_tagline') ?: \App\Models\SiteSetting::get('instansi_nama')));
  }
  // Baris terakhir judul diberi aksen warna biru + ornamen kuning
  $heroBaris = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $heroHeadline)), 'strlen'));
  $heroBarisAkhir = count($heroBaris) > 1 ? array_pop($heroBaris) : null;
  $heroSubheadline = \App\Models\SiteSetting::get('hero_subheadline');
  // Pencarian populer: jenis izin aktif dari menu Jenis Perizinan admin
  $heroPopuler = \App\Models\PermitType::active()->take(4)->get()->map(function ($izin) {
      // Singkatan izin; nama lengkap sebagai cadangan untuk data lama
      return $izin->singkatan ?: $izin->nama;
  });
@endphp

  <!-- SECTION 0: HERO SECTION DENGAN BACKGROUND BG.WEBP, PARALLAX, FEATURE CARDS & WAVE BRIDGE -->
  <section class="relative w-full min-h-screen pt-24 sm:pt-28 lg:pt-24 pb-14 sm:pb-16 lg:pb-16 px-4 sm:px-8 lg:px-12 overflow-hidden flex flex-col justify-between">
    
    <!-- Background Image Layer khusus Hero Section (Full Cover, Subtle Zoom & Parallax) -->
    <div data-hero-parallax="0.18" class="absolute inset-0 pointer-events-none select-none z-0 overflow-hidden">
      <img 
        src="{{ asset('images/bg.webp') }}" 
        alt="Latar Belakang DPMPTSP Parepare" 
        class="w-full h-full object-cover object-right-top hero-bg-zoom"
      />
      <!-- Gradient Overlay Kiri-ke-Kanan untuk menjaga kontras dan keterbacaan teks headline -->
      <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 sm:via-white/75 lg:via-white/20 to-transparent"></div>
      <!-- Smooth Gradient Blend Bawah (Menyatukan Hero ke Latar Slate-50 Section Jalur Cepat) -->
      <div class="absolute inset-x-0 bottom-0 h-36 sm:h-44 bg-gradient-to-b from-transparent via-slate-50/75 to-slate-50"></div>
    </div>

    <!-- Hero Main Content Container (Headline, Search Bar + Quick-Pills, CTA) -->
    <div class="max-w-7xl mx-auto w-full relative z-10 my-auto py-4 sm:py-6 lg:py-4">
      <div class="w-full lg:max-w-2xl xl:max-w-[620px] flex flex-col items-start text-left">
        
        @if($heroBadge)
        <!-- Badge Hero (dari Settings admin) -->
        <span class="hero-stagger inline-flex items-center gap-1.5 px-3 py-1 mb-4 rounded-full text-[11px] sm:text-xs font-bold tracking-wide uppercase bg-[#E8F0FE] text-blue-700 border border-blue-200/70" style="--stagger-delay: 60ms;">
          <span class="w-1.5 h-1.5 rounded-full bg-[#F9B219]"></span>
          {{ $heroBadge }}
        </span>
        @endif

        <!-- Headline dengan Staggered Entrance dan aksen kuning -->
        <h1 class="hero-stagger text-3xl sm:text-4xl md:text-5xl lg:text-[52px] font-extrabold tracking-tight text-slate-900 leading-[1.2] sm:leading-[1.16]" style="--stagger-delay: 120ms;">
          @foreach($heroBaris as $baris)
            {{ $baris }}<br>
          @endforeach
          @if($heroBarisAkhir)
            <span class="inline-flex items-center gap-2 text-[#0B57D0]">
              {{ $heroBarisAkhir }}
              <!-- Yellow sparkle/accent ornament -->
              <svg class="w-6 h-6 sm:w-8 sm:h-8 text-[#F9B219] inline-block -mt-1.5 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
              </svg>
            </span>
          @endif
        </h1>

        @if($heroSubheadline)
        <!-- Subheadline -->
        <p class="hero-stagger mt-4 sm:mt-6 text-sm sm:text-base md:text-lg text-slate-600 leading-relaxed max-w-xl" style="--stagger-delay: 200ms;">
          {{ $heroSubheadline }}
        </p>
        @endif

        <!-- Big Search Bar + Interactive Search Quick-Pills -->
        <div class="hero-stagger mt-6 sm:mt-8 w-full max-w-lg" style="--stagger-delay: 270ms;">
          <form action="{{ url('/layanan') }}" method="GET" class="w-full bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.06)] border border-slate-100 p-2 sm:p-2.5 flex items-center gap-2.5 sm:gap-3.5 transition-all hover:shadow-[0_14px_35px_rgba(0,0,0,0.1)] focus-within:ring-2 focus-within:ring-blue-500">
            <!-- Icon Box -->
            <div class="w-11 h-11 sm:w-13 sm:h-13 rounded-xl bg-[#0B57D0] flex items-center justify-center shrink-0 text-white shadow-sm p-2.5">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            
            <!-- Inputs -->
            <div class="flex-1 flex flex-col justify-center min-w-0 pr-1">
              <label for="serviceSearchInput" class="text-xs sm:text-[13px] font-bold text-slate-900 tracking-tight cursor-pointer">
                Cari layanan perizinan
              </label>
              <input 
                id="serviceSearchInput" 
                name="q"
                type="text" 
                autocomplete="off"
                placeholder="Contoh: Izin Usaha, IMB, Reklame, dll" 
                class="w-full text-xs sm:text-[13px] text-slate-700 placeholder-slate-400 bg-transparent border-none outline-none focus:ring-0 p-0 truncate mt-0.5"
              />
            </div>

            <!-- Submit Search Button -->
            <button type="submit" aria-label="Mulai pencarian" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white flex items-center justify-center shrink-0 shadow-md transition transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
          </form>

          @if($heroPopuler->isNotEmpty())
          <!-- Interactive Search Quick-Pills (jenis izin aktif dari database) -->
          <div class="mt-2.5 flex flex-wrap items-center gap-1.5 text-[11px]">
            <span class="font-bold text-slate-500 mr-1">Populer:</span>
            @foreach($heroPopuler as $namaIzin)
            <button type="button" data-kata-kunci="{{ $namaIzin }}" onclick="applyHeroQuickSearch(this.dataset.kataKunci)" class="px-2.5 py-1 rounded-full bg-white/90 hover:bg-[#0B57D0] text-slate-700 hover:text-white border border-slate-200/90 font-semibold shadow-sm transition-all duration-200">
              {{ $namaIzin }}
            </button>
            @endforeach
          </div>
          @endif
        </div>

        <!-- CTA Buttons -->
        <div class="hero-stagger mt-5 sm:mt-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 w-full sm:w-auto" style="--stagger-delay: 350ms;">
          <!-- CTA 1: Ajukan Perizinan Online (with Button Sheen) -->
          <a href="#jalur-cepat" class="btn-sheen inline-flex items-center justify-center gap-2.5 bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition duration-200 group focus:outline-none focus:ring-2 focus:ring-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Ajukan Perizinan Online</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>

          <!-- CTA 2: Lihat Peluang Investasi -->
          <a href="#mengapa-parepare" class="inline-flex items-center justify-center gap-2 bg-white/95 hover:bg-white text-[#0B57D0] border border-slate-200 hover:border-blue-300 font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-sm hover:shadow transition duration-200 group focus:outline-none focus:ring-2 focus:ring-blue-500">
            <span>Lihat Peluang Investasi</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>

      </div>
    </div>

    <!-- FEATURE CARDS (Bagian Terintegrasi dari Hero Section, Staggered Entrance per Item) -->
    <div id="fitur-layanan" class="max-w-7xl mx-auto w-full relative z-10 pt-2 pb-2 sm:pt-4">
      <div class="bg-white/95 backdrop-blur-md rounded-2xl md:rounded-3xl p-5 sm:p-6 lg:p-7 feature-card-shadow border border-white/80 shadow-[0_15px_35px_rgba(0,0,0,0.07)]">
        
        <!-- Grid: Mobile 1 Kolom (Vertically Stacked), Tablet 2 Kolom, Desktop 4 Kolom -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-7 divide-y sm:divide-y-0 lg:divide-x divide-slate-100">
          
          <!-- Item 1: Cepat & Mudah -->
          <div class="hero-stagger flex items-start gap-4 pt-4 sm:pt-0 group" style="--stagger-delay: 420ms;">
            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M13 2L3 14H12L11 22L21 10H12L13 2Z"/>
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight">Cepat & Mudah</h2>
              <p class="text-xs sm:text-[13px] text-slate-500 mt-1 leading-snug">
                Proses perizinan cepat dan praktis secara online.
              </p>
            </div>
          </div>

          <!-- Item 2: Transparan -->
          <div class="hero-stagger flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6 group" style="--stagger-delay: 500ms;">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200/60 flex items-center justify-center text-amber-600 shrink-0 transition-transform duration-300 group-hover:scale-110">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight">Transparan</h2>
              <p class="text-xs sm:text-[13px] text-slate-500 mt-1 leading-snug">
                Informasi jelas dan terbuka untuk semua masyarakat.
              </p>
            </div>
          </div>

          <!-- Item 3: Terintegrasi -->
          <div class="hero-stagger flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6 group" style="--stagger-delay: 580ms;">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-200/60 flex items-center justify-center text-indigo-700 shrink-0 transition-transform duration-300 group-hover:scale-110">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight">Terintegrasi</h2>
              <p class="text-xs sm:text-[13px] text-slate-500 mt-1 leading-snug">
                Sistem terintegrasi untuk pelayanan yang lebih baik.
              </p>
            </div>
          </div>

          <!-- Item 4: Dukung Investasi -->
          <div class="hero-stagger flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6 group" style="--stagger-delay: 660ms;">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200/60 flex items-center justify-center text-emerald-600 shrink-0 transition-transform duration-300 group-hover:scale-110">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900 tracking-tight">Dukung Investasi</h2>
              <p class="text-xs sm:text-[13px] text-slate-500 mt-1 leading-snug">
                Mendorong pertumbuhan ekonomi dan lapangan kerja di Parepare.
              </p>
            </div>
          </div>

        </div>

      </div>
    </div>

    <!-- LAYERED SVG WAVE BRIDGE (Menyambungkan Hero secara mulus ke Section 1: Jalur Cepat) -->
    <div class="absolute bottom-0 left-0 right-0 w-full overflow-hidden leading-none pointer-events-none z-10">
      <svg class="relative block w-full h-7 sm:h-10 text-slate-50" viewBox="0 0 1440 64" fill="none" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 24C240 60 480 60 720 32C960 4 1200 4 1440 28V64H0V24Z" fill="currentColor" fill-opacity="0.55"/>
        <path d="M0 40C320 8 640 56 960 36C1160 24 1320 12 1440 32V64H0V40Z" fill="currentColor"/>
      </svg>
    </div>
  </section>

  <!-- Script untuk Interactive Quick-Pills di Hero Search -->
  <script>
    function applyHeroQuickSearch(keyword) {
      const heroInput = document.getElementById('serviceSearchInput');
      if (heroInput) {
        heroInput.value = keyword;
      }
      // Arahkan mulus ke section Cek Persyaratan dan isi kolom pencarian Vue
      const cekSection = document.getElementById('cek-persyaratan');
      if (cekSection) {
        if (window.lenis) {
          window.lenis.scrollTo(cekSection, { offset: -84, duration: 1.2 });
        } else {
          cekSection.scrollIntoView({ behavior: 'smooth' });
        }
        setTimeout(function () {
          const vueSearchInput = cekSection.querySelector('input[type="text"]');
          if (vueSearchInput) {
            vueSearchInput.value = keyword;
            vueSearchInput.dispatchEvent(new Event('input', { bubbles: true }));
            vueSearchInput.focus();
          }
        }, 450);
      }
    }
  </script>

  <!-- SECTION 1: JALUR CEPAT -->
  @include('sections.jalur-cepat')

  <!-- SECTION 2: LAYANAN & APLIKASI -->
  @include('sections.layanan-aplikasi')

  <!-- SECTION 3: ALUR PERIZINAN -->
  @include('sections.alur-perizinan')

  <!-- SECTION 4: CEK PERSYARATAN (VUE 2) -->
  @include('sections.cek-persyaratan')

  <!-- SECTION 5: PUSAT UNDUHAN -->
  @include('sections.unduhan')

  <!-- SECTION 6: ANGKA KUNCI (HIGHLIGHT) -->
  @include('sections.angka-kunci')

  <!-- SECTION 7: MENGAPA PAREPARE -->
  @include('sections.mengapa-parepare')

  <!-- SECTION 8: PELUANG & SEKTOR INVESTASI -->
  @include('sections.peluang-investasi')

  <!-- SECTION 9: PETA POTENSI INTERAKTIF (VUE 2) -->
  @include('sections.peta-potensi')

  <!-- SECTION 10: VIDEO PROFIL & GALERI -->
  @include('sections.video-galeri')

  <!-- SECTION 11: BERITA & PENGUMUMAN -->
  @include('sections.berita')

  <!-- SECTION 12: FAQ -->
  @include('sections.faq')

  <!-- SECTION 13: PENGADUAN & KONSULTASI -->
  @include('sections.pengaduan-konsultasi')

  <!-- SECTION 14: SURVEI KEPUASAN MASYARAKAT (SKM) -->
  @include('sections.skm')

  <!-- SECTION 15: KONTAK & LOKASI MPP -->
  @include('sections.kontak')

  <!-- SECTION 16: INSTANSI TERKAIT & MITRA STRATEGIS -->
  @include('sections.instansi-terkait')

@endsection

@push('modals')
  <!-- MODAL POPUP PENGUMUMAN UTAMA -->
  @include('partials.modal-pengumuman')
@endpush
