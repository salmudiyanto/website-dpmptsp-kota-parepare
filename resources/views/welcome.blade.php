<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DPMPTSP Kota Parepare - Melayani Perizinan, Mendorong Investasi, Membangun Parepare</title>
  
  <!-- SEO & Meta Tags -->
  <meta name="description" content="Portal Resmi Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Parepare. Melayani perizinan cepat, transparan, dan mendorong kemudahan investasi.">
  <meta name="keywords" content="DPMPTSP, Parepare, Perizinan Parepare, Investasi Parepare, Pelayanan Terpadu Satu Pintu, OSS Parepare">
  <meta name="author" content="DPMPTSP Kota Parepare">

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              blue: '#0B57D0',
              blueDark: '#0842A0',
              blueLight: '#E8F0FE',
              yellow: '#F9B219',
              dark: '#1E293B',
              muted: '#64748B'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    }
    /* Logo styling handling */
    .brand-logo-img {
      object-fit: contain;
      mix-blend-mode: multiply;
    }
    /* Wave accent custom glow */
    .feature-card-shadow {
      box-shadow: 0 15px 35px -5px rgba(11, 87, 208, 0.07), 0 5px 15px -3px rgba(0, 0, 0, 0.04);
    }
  </style>
</head>
<body class="bg-white text-slate-800 antialiased overflow-x-hidden selection:bg-blue-100 selection:text-blue-900">

  <!-- HEADER NAVBAR (Transparan di posisi atas menyatu dengan Hero, bertransisi saat di-scroll) -->
  <header id="mainHeader" class="fixed top-0 left-0 w-full z-50 transition-all duration-300 pt-3 md:pt-5 pb-3 px-4 sm:px-8 lg:px-12 bg-transparent">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
      
      <!-- Logo & Title -->
      <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3 group focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg">
        <div class="h-11 w-13 sm:h-14 sm:w-16 flex items-center justify-center overflow-hidden shrink-0">
          <img 
            src="{{ asset('images/logo.png') }}" 
            alt="Logo DPMPTSP Parepare" 
            class="h-full w-full object-contain brand-logo-img scale-110"
          />
        </div>
        <div class="flex flex-col leading-tight">
          <span class="text-lg sm:text-2xl font-extrabold tracking-tight text-slate-900">DPMPTSP</span>
          <span class="text-[10px] sm:text-xs font-bold tracking-wider text-slate-700 uppercase">KOTA PAREPARE</span>
        </div>
      </a>

      <!-- Desktop Navigation Menu (Tampil pada layar >= 1024px) -->
      <nav class="hidden lg:flex items-center gap-7 lg:gap-9 text-[15px] font-medium text-slate-600">
        <a href="{{ url('/') }}" class="text-blue-700 font-semibold relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full">Beranda</a>
        <a href="#profil" class="hover:text-blue-700 transition-colors py-1">Profil</a>
        <a href="#layanan" class="hover:text-blue-700 transition-colors py-1">Layanan</a>
        <a href="#informasi" class="hover:text-blue-700 transition-colors py-1">Informasi</a>
        <a href="#investasi" class="hover:text-blue-700 transition-colors py-1">Investasi</a>
        <a href="#regulasi" class="hover:text-blue-700 transition-colors py-1">Regulasi</a>
        <a href="#kontak" class="hover:text-blue-700 transition-colors py-1">Kontak</a>
      </nav>

      <!-- Right Action Items (Search, Login, Hamburger) -->
      <div class="flex items-center gap-2.5 sm:gap-4">
        <!-- Search Icon Button -->
        <button aria-label="Cari" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-blue-50 hover:bg-blue-100 flex items-center justify-center text-blue-600 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </button>

        <!-- Login Button -->
        <a href="#" class="inline-flex items-center gap-1.5 sm:gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-4 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-[15px] shadow-sm hover:shadow-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
          <span>Login</span>
        </a>

        <!-- Hamburger Toggle Button (Aktif di Mobile & Tablet < 1024px) -->
        <button id="mobileMenuBtn" aria-label="Buka Menu" class="lg:hidden w-9 h-9 sm:w-10 sm:h-10 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-400">
          <svg id="hamburgerIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>

    </div>

    <!-- Mobile & Tablet Dropdown Navigation (< 1024px) -->
    <div id="mobileMenu" class="hidden lg:hidden mt-3 p-4 bg-white/98 backdrop-blur-lg rounded-2xl shadow-xl border border-slate-100 flex flex-col gap-2 font-medium text-slate-700 transition-all">
      <a href="{{ url('/') }}" class="text-blue-700 font-bold px-3 py-2 rounded-lg bg-blue-50">Beranda</a>
      <a href="#profil" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Profil</a>
      <a href="#layanan" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Layanan</a>
      <a href="#informasi" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Informasi</a>
      <a href="#investasi" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Investasi</a>
      <a href="#regulasi" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Regulasi</a>
      <a href="#kontak" class="px-3 py-2 hover:bg-slate-50 hover:text-blue-700 rounded-lg transition-colors">Kontak</a>
    </div>
  </header>

  <!-- SECTION 1: HERO SECTION DENGAN BACKGROUND BG.WEBP (Memenuhi seluruh tampilan awal desktop) -->
  <section class="relative w-full min-h-[580px] sm:min-h-[640px] lg:min-h-screen lg:h-screen pt-24 sm:pt-28 md:pt-32 lg:pt-20 pb-14 sm:pb-18 lg:pb-14 px-4 sm:px-8 lg:px-12 overflow-hidden flex items-center">
    
    <!-- Background Image Layer khusus Hero Section -->
    <div class="absolute right-0 bottom-0 w-full h-full lg:h-[92%] pointer-events-none select-none z-0 overflow-hidden flex justify-end items-end">
      <img 
        src="{{ asset('images/bg.webp') }}" 
        alt="Latar Belakang DPMPTSP Parepare" 
        class="w-full h-full object-cover lg:object-contain object-right-bottom"
      />
      <!-- Gradient Overlay untuk menjaga kontras dan keterbacaan teks headline -->
      <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 sm:via-white/75 lg:via-white/20 to-transparent"></div>
    </div>

    <!-- Hero Content Container -->
    <div class="max-w-7xl mx-auto w-full relative z-10">
      <div class="w-full lg:max-w-2xl xl:max-w-[620px] flex flex-col items-start text-left">
        
        <!-- Headline dengan teks responsif dan aksen kuning -->
        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[52px] font-extrabold tracking-tight text-slate-900 leading-[1.2] sm:leading-[1.16]">
          Melayani Perizinan,<br>
          Mendorong Investasi,<br>
          <span class="inline-flex items-center gap-2 text-[#0B57D0]">
            Membangun Parepare
            <!-- Yellow sparkle/accent ornament -->
            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-[#F9B219] inline-block -mt-1.5 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
            </svg>
          </span>
        </h1>

        <!-- Subheadline -->
        <p class="mt-4 sm:mt-6 text-sm sm:text-base md:text-lg text-slate-600 leading-relaxed max-w-xl">
          DPMPTSP Kota Parepare hadir untuk memberikan pelayanan perizinan yang mudah, cepat, transparan dan berintegritas demi kemajuan kota yang kita cintai.
        </p>

        <!-- Big Search Bar -->
        <div class="mt-7 sm:mt-9 w-full max-w-lg bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.06)] border border-slate-100 p-2 sm:p-2.5 flex items-center gap-2.5 sm:gap-3.5 transition-all hover:shadow-[0_14px_35px_rgba(0,0,0,0.1)] focus-within:ring-2 focus-within:ring-blue-500">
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
              type="text" 
              placeholder="Contoh: Izin Usaha, IMB, Reklame, dll" 
              class="w-full text-xs sm:text-[13px] text-slate-700 placeholder-slate-400 bg-transparent border-none outline-none focus:ring-0 p-0 truncate mt-0.5"
            />
          </div>

          <!-- Submit Search Button -->
          <button aria-label="Mulai pencarian" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white flex items-center justify-center shrink-0 shadow-md transition transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </button>
        </div>

        <!-- CTA Buttons -->
        <div class="mt-6 sm:mt-7 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 w-full sm:w-auto">
          <!-- CTA 1: Ajukan Perizinan Online -->
          <a href="#" class="inline-flex items-center justify-center gap-2.5 bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition duration-200 group focus:outline-none focus:ring-2 focus:ring-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Ajukan Perizinan Online</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>

          <!-- CTA 2: Lihat Peluang Investasi -->
          <a href="#investasi" class="inline-flex items-center justify-center gap-2 bg-white/95 hover:bg-white text-[#0B57D0] border border-slate-200 hover:border-blue-300 font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-sm hover:shadow transition duration-200 group focus:outline-none focus:ring-2 focus:ring-blue-500">
            <span>Lihat Peluang Investasi</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>

      </div>
    </div>

    <!-- Indikator Scroll ke Bawah (Khusus Desktop) -->
    <a href="#layanan" aria-label="Gulir ke konten berikutnya" class="hidden lg:inline-flex absolute bottom-6 left-1/2 -translate-x-1/2 z-10 flex-col items-center gap-1 text-slate-400 hover:text-blue-600 transition-colors group">
      <span class="text-[11px] font-semibold tracking-wider uppercase text-slate-400 group-hover:text-blue-600 transition-colors">Pelajari Lebih Lanjut</span>
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-hover:text-blue-600 animate-bounce transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
      </svg>
    </a>
  </section>

  <!-- SECTION 2: CONTENT & BOTTOM FEATURE CARDS (Latar Belakang Putih/Jernih & Vertically Stacked di Mobile) -->
  <section id="layanan" class="relative z-10 w-full bg-white border-t border-slate-100 py-12 sm:py-16 lg:py-20 px-4 sm:px-8 lg:px-12">
    <div class="max-w-7xl mx-auto">
      
      <!-- Feature Card Container -->
      <div class="bg-white/95 backdrop-blur-md rounded-2xl md:rounded-3xl p-5 sm:p-7 feature-card-shadow border border-slate-100">
        
        <!-- Grid: Mobile 1 Kolom (Vertically Stacked), Tablet 2 Kolom, Desktop 4 Kolom -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-7 divide-y sm:divide-y-0 lg:divide-x divide-slate-100">
          
          <!-- Item 1: Cepat & Mudah -->
          <div class="flex items-start gap-4 pt-4 sm:pt-0">
            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white shrink-0 shadow-sm">
              <!-- Bolt Icon -->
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
          <div class="flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200/60 flex items-center justify-center text-amber-600 shrink-0">
              <!-- Feedback / Transparent Icon -->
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
          <div class="flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-200/60 flex items-center justify-center text-indigo-700 shrink-0">
              <!-- Puzzle / Connected Icon -->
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
          <div class="flex items-start gap-4 pt-5 sm:pt-0 lg:pl-6">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200/60 flex items-center justify-center text-emerald-600 shrink-0">
              <!-- Growth Chart Icon -->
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
  </section>

  <!-- Interactive Script: Header Fade on Scroll & Mobile Menu Toggle -->
  <script>
    // 1. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });

      // Menutup menu saat klik tautan di dalamnya
      mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
        });
      });
    }

    // 2. Header: Transparan saat di atas menyatu dengan Hero, Glassmorphism saat di-scroll
    const header = document.getElementById('mainHeader');
    function handleHeaderScroll() {
      if (window.scrollY > 30) {
        // Terapkan latar belakang kaca/glassmorphism saat scroll ke bawah
        header.classList.remove('bg-transparent', 'pt-3', 'md:pt-5');
        header.classList.add('bg-white/85', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-100/80', 'py-2.5');
      } else {
        // Kembali menjadi transparan sepenuhnya di posisi atas menyatu dengan Hero
        header.classList.remove('bg-white/85', 'backdrop-blur-md', 'shadow-sm', 'border-b', 'border-slate-100/80', 'py-2.5');
        header.classList.add('bg-transparent', 'pt-3', 'md:pt-5', 'pb-3');
      }
    }
    window.addEventListener('scroll', handleHeaderScroll);
    handleHeaderScroll(); // Cek status awal saat halaman dimuat
  </script>
</body>
</html>
