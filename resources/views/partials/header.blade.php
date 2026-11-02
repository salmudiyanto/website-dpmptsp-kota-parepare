<!-- HEADER NAVBAR (Menyatu dengan Hero di posisi atas, transisi glassmorphism saat scroll) -->
<header id="mainHeader" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 pt-3 md:pt-5 pb-3 px-4 sm:px-8 lg:px-12 bg-transparent">
  
  <!-- Top Scroll Progress Bar (Compositor-Friendly scaleX) -->
  <div class="fixed top-0 left-0 right-0 h-[3px] bg-transparent pointer-events-none z-50 overflow-hidden">
    <div id="scrollProgressBar" class="h-full w-full bg-gradient-to-r from-[#0B57D0] via-blue-500 to-[#F9B219] origin-left" style="transform: scaleX(0);"></div>
  </div>

  <div class="max-w-7xl mx-auto flex items-center justify-between hero-stagger" style="--stagger-delay: 40ms;">
    
    <!-- Logo & Title -->
    <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg">
      <div class="h-11 w-13 sm:h-14 sm:w-16 flex items-center justify-center overflow-hidden shrink-0">
        <img 
          src="{{ asset('images/logo.png') }}" 
          alt="Logo DPMPTSP Parepare" 
          class="h-full w-full object-contain brand-logo-img scale-110 transition-transform duration-300 group-hover:scale-125"
        />
      </div>
      <div class="flex flex-col leading-tight">
        <span class="text-lg sm:text-2xl font-extrabold tracking-tight text-slate-900 group-hover:text-blue-700 transition-colors">DPMPTSP</span>
        <span class="text-[10px] sm:text-xs font-bold tracking-wider text-slate-700 uppercase">KOTA PAREPARE</span>
      </div>
    </a>

    <!-- Desktop Navigation Menu (>= 1024px) -->
    <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-[14px] xl:text-[15px] font-medium text-slate-600">
      <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Beranda</a>
      <a href="{{ url('/tentang-kami') }}" class="{{ request()->is('tentang-kami*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Tentang Kami</a>
      <a href="{{ url('/layanan') }}" class="{{ request()->is('layanan*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Layanan</a>
      <a href="{{ url('/alur-perizinan') }}" class="{{ request()->is('alur-perizinan*') || request()->is('cek-persyaratan*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Alur & Syarat</a>
      <a href="{{ url('/investasi') }}" class="{{ request()->is('investasi*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Investasi</a>
      <a href="{{ url('/unduhan') }}" class="{{ request()->is('unduhan*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Unduhan</a>
      <a href="{{ url('/berita') }}" class="{{ request()->is('berita*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Informasi</a>
      <a href="{{ url('/pengaduan') }}" class="{{ request()->is('pengaduan*') || request()->is('kontak*') ? 'text-blue-700 font-semibold relative py-1 after:content-[\'\'] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full' : 'hover:text-blue-700 transition-colors py-1' }}">Pengaduan</a>
    </nav>

    <!-- Right Action Items (Search, Login, Mobile Toggle) -->
    <div class="flex items-center gap-2.5 sm:gap-3.5">
      <!-- Search Icon Button -->
      <a href="{{ request()->is('/') ? '#cek-persyaratan' : url('/cek-persyaratan') }}" aria-label="Cari Persyaratan Layanan" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-blue-50 hover:bg-blue-100 flex items-center justify-center text-blue-600 transition-all shadow-sm hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </a>

      <!-- Login / Portal Izin Button with Sheen -->
      <a href="https://oss.go.id" target="_blank" rel="noopener noreferrer" class="btn-sheen inline-flex items-center gap-1.5 sm:gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-4 sm:px-5 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-[14px] shadow-sm hover:shadow-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
        <span>Portal Izin</span>
      </a>

      <!-- Hamburger Toggle Button (< 1024px) -->
      <button id="mobileMenuBtn" aria-label="Buka Menu" class="lg:hidden w-9 h-9 sm:w-10 sm:h-10 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <svg id="hamburgerIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>

  </div>

  <!-- Mobile Dropdown Navigation (< 1024px) -->
  <div id="mobileMenu" class="hidden lg:hidden mt-3 p-4 bg-white/98 backdrop-blur-lg rounded-2xl shadow-xl border border-slate-100 flex flex-col gap-1.5 font-medium text-slate-700 transition-all">
    <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg {{ request()->is('/') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Beranda</a>
    <a href="{{ url('/tentang-kami') }}" class="px-3 py-2 rounded-lg {{ request()->is('tentang-kami*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Tentang Kami</a>
    <a href="{{ url('/layanan') }}" class="px-3 py-2 rounded-lg {{ request()->is('layanan*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Layanan</a>
    <a href="{{ url('/alur-perizinan') }}" class="px-3 py-2 rounded-lg {{ request()->is('alur-perizinan*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Alur & Persyaratan</a>
    <a href="{{ url('/investasi') }}" class="px-3 py-2 rounded-lg {{ request()->is('investasi*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Peluang Investasi</a>
    <a href="{{ url('/unduhan') }}" class="px-3 py-2 rounded-lg {{ request()->is('unduhan*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Pusat Unduhan</a>
    <a href="{{ url('/berita') }}" class="px-3 py-2 rounded-lg {{ request()->is('berita*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Berita & Pengumuman</a>
    <a href="{{ url('/faq') }}" class="px-3 py-2 rounded-lg {{ request()->is('faq*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">FAQ</a>
    <a href="{{ url('/pengaduan') }}" class="px-3 py-2 rounded-lg {{ request()->is('pengaduan*') || request()->is('kontak*') ? 'text-blue-700 font-bold bg-blue-50' : 'hover:bg-slate-50 hover:text-blue-700' }}">Pengaduan</a>
  </div>
</header>
