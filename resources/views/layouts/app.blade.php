<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>@yield('title', 'DPMPTSP Kota Parepare - Melayani Perizinan, Mendorong Investasi, Membangun Parepare')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  
  <!-- SEO & Meta Tags -->
  <meta name="description" content="@yield('meta_description', 'Portal Resmi Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Parepare. Melayani perizinan cepat, transparan, dan mendorong kemudahan investasi.')">
  <meta name="keywords" content="@yield('meta_keywords', 'DPMPTSP, Parepare, Perizinan Parepare, Investasi Parepare, Pelayanan Terpadu Satu Pintu, OSS Parepare, Pelabuhan Nusantara')">
  <meta name="author" content="DPMPTSP Kota Parepare">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('title', 'DPMPTSP Kota Parepare')">
  <meta property="og:description" content="@yield('meta_description', 'Melayani Perizinan, Mendorong Investasi, Membangun Parepare')">
  <meta property="og:image" content="{{ asset('images/bg.webp') }}">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Compiled Tailwind CSS & App Styles -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <!-- Leaflet CSS for Map -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

  @stack('styles')
  @stack('schema')
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden selection:bg-blue-100 selection:text-blue-900 flex flex-col min-h-screen">

  <!-- SPLASH PRELOADER DPMPTSP KOTA PAREPARE -->
  <div id="pagePreloader" class="page-preloader" aria-hidden="true">
    <div class="relative flex flex-col items-center">
      <!-- Outer Subtle Ring -->
      <div class="relative w-20 h-20 rounded-2xl bg-blue-50/90 border border-blue-200/70 flex items-center justify-center p-3 shadow-lg shadow-blue-600/10">
        <img 
          src="{{ asset('images/logo.png') }}" 
          alt="Logo DPMPTSP Kota Parepare" 
          class="w-full h-full object-contain brand-logo-img"
        />
      </div>
      <div class="mt-4 text-center">
        <span class="block text-sm font-extrabold tracking-tight text-slate-900">DPMPTSP KOTA PAREPARE</span>
        @php $motoSingkat = \App\Models\SiteSetting::get('instansi_moto_singkat'); @endphp
        @if($motoSingkat)
          <span class="block text-[10px] font-bold tracking-widest text-blue-700 uppercase mt-0.5">{{ $motoSingkat }}</span>
        @endif
      </div>
      <!-- Animated Progress Bar -->
      <div class="mt-4 w-36 h-1 bg-slate-200 rounded-full overflow-hidden">
        <div class="h-full w-full bg-gradient-to-r from-[#0B57D0] to-[#F9B219] rounded-full preloader-progress-fill"></div>
      </div>
    </div>
  </div>

  <div id="app" class="flex flex-col min-h-screen">
    <!-- HEADER NAVBAR -->
    @include('partials.header')

    <!-- MAIN CONTENT -->
    <main class="flex-grow">
      @yield('content')
    </main>

    <!-- FOOTER & NEWSLETTER -->
    @include('partials.footer')
  </div>

  <!-- FLOATING QUICK-ACTION & BACK-TO-TOP INDICATOR -->
  <div id="floatingActionGroup" class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-2.5 opacity-0 translate-y-4 pointer-events-none transition-all duration-300">
    <!-- Quick WhatsApp Helpdesk Pill (tampil hanya jika nomor WA sudah diisi di Settings admin) -->
    @php $waHelpdesk = \App\Models\SiteSetting::whatsappLink('Halo Admin DPMPTSP Kota Parepare, saya ingin konsultasi layanan perizinan'); @endphp
    @if($waHelpdesk)
    <a
      href="{{ $waHelpdesk }}"
      target="_blank" 
      rel="noopener noreferrer"
      aria-label="Konsultasi WhatsApp"
      class="group flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white p-2.5 sm:px-3.5 sm:py-2.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-200"
    >
      <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24">
        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/>
      </svg>
      <span class="hidden sm:inline text-xs font-bold pr-1">Helpdesk WA</span>
    </a>
    @endif

    <!-- Back-to-Top Button with SVG Progress Ring -->
    <a 
      href="#mainHeader" 
      aria-label="Kembali ke Atas"
      class="relative w-11 h-11 rounded-full bg-white hover:bg-blue-50 text-[#0B57D0] shadow-lg hover:shadow-xl border border-slate-200/80 flex items-center justify-center transition-transform duration-200 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
    >
      <svg class="absolute inset-0 w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 44 44">
        <circle cx="22" cy="22" r="18" fill="none" stroke="#E2E8F0" stroke-width="2.5"></circle>
        <circle id="backToTopRing" cx="22" cy="22" r="18" fill="none" stroke="#0B57D0" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="113.1" stroke-dashoffset="113.1"></circle>
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
      </svg>
    </a>
  </div>

  <!-- STACK MODALS (Di luar #app agar tidak terpengaruh compiler Vue / Lenis) -->
  @stack('modals')

  <!-- Compiled Application JS (Includes Vue 2, Lenis Smooth Scroll & Scroll Reveal Engine) -->
  <script src="{{ asset('js/app.js') }}"></script>

  <!-- Leaflet JS for Geospatial Maps -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <!-- Global Header Scroll & Mobile Nav Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const mobileMenuBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
          mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
          link.addEventListener('click', function () {
            mobileMenu.classList.add('hidden');
          });
        });
      }

      const header = document.getElementById('mainHeader');
      if (header) {
        function handleHeaderScroll() {
          const isScrolled = window.scrollY > 30;
          const isNotHome = window.location.pathname !== '/' && window.location.pathname !== '';

          if (isScrolled || isNotHome) {
            header.classList.remove('bg-transparent', 'pt-3', 'md:pt-5');
            header.classList.add('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-100/90', 'py-2.5');
          } else {
            header.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-100/90', 'py-2.5');
            header.classList.add('bg-transparent', 'pt-3', 'md:pt-5', 'pb-3');
          }
        }
        window.addEventListener('scroll', handleHeaderScroll, { passive: true });
        handleHeaderScroll();
      }
    });
  </script>

  @stack('scripts')
</body>
</html>
