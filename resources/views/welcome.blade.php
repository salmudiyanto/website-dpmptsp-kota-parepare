<!DOCTYPE html>
<html lang="id">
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
      box-shadow: 0 20px 45px -10px rgba(11, 87, 208, 0.08), 0 8px 20px -6px rgba(0, 0, 0, 0.06);
    }
  </style>
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen relative flex flex-col justify-between selection:bg-blue-100 selection:text-blue-900">

  <!-- Background Image Layer -->
  <div class="fixed inset-0 pointer-events-none z-0">
    <img 
      src="{{ asset('images/bg.webp') }}" 
      alt="Latar Belakang DPMPTSP Parepare" 
      class="w-full h-full object-cover object-right-bottom select-none"
    />
  </div>

  <!-- Main Content Wrapper -->
  <div class="relative z-10 flex flex-col justify-between min-h-screen">
    
    <!-- HEADER NAVBAR -->
    <header class="w-full pt-4 md:pt-6 px-4 sm:px-8 lg:px-12">
      <div class="max-w-7xl mx-auto flex items-center justify-between">
        
        <!-- Logo & Title -->
        <a href="{{ url('/') }}" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg">
          <div class="h-12 w-14 sm:h-14 sm:w-16 flex items-center justify-center overflow-hidden">
            <img 
              src="{{ asset('images/logo.png') }}" 
              alt="Logo DPMPTSP Parepare" 
              class="h-full w-full object-contain brand-logo-img scale-110"
            />
          </div>
          <div class="flex flex-col leading-tight">
            <span class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">DPMPTSP</span>
            <span class="text-[11px] sm:text-xs font-bold tracking-wider text-slate-700 uppercase">KOTA PAREPARE</span>
          </div>
        </a>

        <!-- Desktop Navigation Menu -->
        <nav class="hidden md:flex items-center gap-7 lg:gap-9 text-[15px] font-medium text-slate-600">
          <a href="{{ url('/') }}" class="text-blue-700 font-semibold relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:bg-blue-700 after:rounded-full">Beranda</a>
          <a href="#profil" class="hover:text-blue-700 transition-colors py-1">Profil</a>
          <a href="#layanan" class="hover:text-blue-700 transition-colors py-1">Layanan</a>
          <a href="#informasi" class="hover:text-blue-700 transition-colors py-1">Informasi</a>
          <a href="#investasi" class="hover:text-blue-700 transition-colors py-1">Investasi</a>
          <a href="#regulasi" class="hover:text-blue-700 transition-colors py-1">Regulasi</a>
          <a href="#kontak" class="hover:text-blue-700 transition-colors py-1">Kontak</a>
        </nav>

        <!-- Right Action Items (Search & Login) -->
        <div class="flex items-center gap-3 sm:gap-4">
          <!-- Search Icon Button -->
          <button aria-label="Cari" class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-blue-50 hover:bg-blue-100 flex items-center justify-center text-blue-600 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </button>

          <!-- Login Button -->
          <a href="#" class="inline-flex items-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-5 sm:px-6 py-2.5 rounded-full font-semibold text-sm sm:text-[15px] shadow-sm hover:shadow-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white/90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Login</span>
          </a>

          <!-- Mobile Hamburger Toggle Button -->
          <button id="mobileMenuBtn" aria-label="Menu" class="md:hidden w-10 h-10 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-700 hover:bg-slate-50 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>

      </div>

      <!-- Mobile Dropdown Navigation -->
      <div id="mobileMenu" class="hidden md:hidden mt-3 p-4 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl border border-slate-100 flex flex-col gap-3 font-medium text-slate-700">
        <a href="{{ url('/') }}" class="text-blue-700 font-bold px-2 py-1.5 rounded-lg bg-blue-50">Beranda</a>
        <a href="#profil" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Profil</a>
        <a href="#layanan" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Layanan</a>
        <a href="#informasi" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Informasi</a>
        <a href="#investasi" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Investasi</a>
        <a href="#regulasi" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Regulasi</a>
        <a href="#kontak" class="px-2 py-1.5 hover:bg-slate-50 rounded-lg">Kontak</a>
      </div>
    </header>

    <!-- HERO SECTION -->
    <main class="w-full px-4 sm:px-8 lg:px-12 py-8 sm:py-12 md:py-16">
      <div class="max-w-7xl mx-auto">
        <div class="w-full lg:max-w-2xl xl:max-w-[620px] flex flex-col items-start text-left">
          
          <!-- Headline with decorative yellow stroke -->
          <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold tracking-tight text-slate-900 leading-[1.18] sm:leading-[1.16]">
            Melayani Perizinan,<br>
            Mendorong Investasi,<br>
            <span class="inline-flex items-center gap-2 text-[#0B57D0]">
              Membangun Parepare
              <!-- Yellow sparkle/accent ornament -->
              <svg class="w-6 h-6 sm:w-8 sm:h-8 text-[#F9B219] inline-block -mt-2 animate-pulse" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2L14.2 9.8L22 12L14.2 14.2L12 22L9.8 14.2L2 12L9.8 9.8L12 2Z"/>
              </svg>
            </span>
          </h1>

          <!-- Subheadline -->
          <p class="mt-5 sm:mt-6 text-sm sm:text-base md:text-lg text-slate-600 leading-relaxed max-w-xl">
            DPMPTSP Kota Parepare hadir untuk memberikan pelayanan perizinan yang mudah, cepat, transparan dan berintegritas demi kemajuan kota yang kita cintai.
          </p>

          <!-- Big Search Bar -->
          <div class="mt-8 sm:mt-9 w-full max-w-lg bg-white rounded-2xl shadow-[0_10px_30px_rgba(0,0,0,0.07)] border border-slate-100 p-2.5 sm:p-3 flex items-center gap-3 sm:gap-4 transition-all hover:shadow-[0_14px_35px_rgba(0,0,0,0.1)]">
            <!-- Icon Box -->
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl bg-[#0B57D0] flex items-center justify-center shrink-0 text-white shadow-sm">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 sm:w-7 sm:h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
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
            <button aria-label="Mulai pencarian" class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white flex items-center justify-center shrink-0 shadow-md transition transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-blue-400">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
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
    </main>

    <!-- BOTTOM FLOATING FEATURE CARDS -->
    <section class="w-full px-4 sm:px-8 lg:px-12 pb-6 sm:pb-8 pt-4">
      <div class="max-w-7xl mx-auto">
        <div class="bg-white/95 backdrop-blur-md rounded-2xl md:rounded-3xl p-5 sm:p-7 feature-card-shadow border border-slate-100">
          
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
            <div class="flex items-start gap-4 pt-4 sm:pt-0 lg:pl-6">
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
            <div class="flex items-start gap-4 pt-4 sm:pt-0 lg:pl-6">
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
            <div class="flex items-start gap-4 pt-4 sm:pt-0 lg:pl-6">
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

  </div>

  <!-- Small interactive script for mobile menu toggle -->
  <script>
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }
  </script>
</body>
</html>
