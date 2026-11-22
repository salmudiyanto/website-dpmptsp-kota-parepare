@php
  $jalurIzin = \App\Models\SiteSetting::getArray('jalur_cepat_perizinan');
  $jalurInvestasi = \App\Models\SiteSetting::getArray('jalur_cepat_investasi');
  // Isi kartu hanya dari Settings admin (menu Jalur Cepat); kartu tanpa judul tidak ditampilkan.
  $siapkanJalur = function ($data) {
      $tautan = [];
      foreach ((isset($data['tautan_cepat']) && is_array($data['tautan_cepat']) ? $data['tautan_cepat'] : []) as $link) {
          $label = trim((string) ($link['label'] ?? ''));
          // Tautan WhatsApp selalu memakai nomor dari Settings admin; disembunyikan jika nomor kosong
          $url = \App\Models\SiteSetting::resolveWhatsappUrl(trim((string) ($link['url'] ?? '')));
          if ($label !== '' && $url) {
              $tautan[] = ['label' => $label, 'url' => $url, 'eksternal' => strpos($url, 'http') === 0];
          }
      }
      return [
          'badge' => trim((string) ($data['badge'] ?? '')),
          'judul' => trim((string) ($data['judul'] ?? '')),
          'deskripsi' => trim((string) ($data['deskripsi'] ?? '')),
          'tautan_cepat' => $tautan,
          'cta_label' => trim((string) ($data['cta_label'] ?? '')),
          'cta_url' => trim((string) ($data['cta_url'] ?? '')),
      ];
  };
  $jalurIzin = $siapkanJalur($jalurIzin);
  $jalurInvestasi = $siapkanJalur($jalurInvestasi);
  $adaJalur = $jalurIzin['judul'] !== '' || $jalurInvestasi['judul'] !== '';
@endphp

@if($adaJalur)
<!-- SECTION 1: JALUR CEPAT (Memisahkan Audiens Pemohon Izin & Investor, Menyatu Mulus dari Hero) -->
<section id="jalur-cepat" class="pt-10 pb-16 sm:pt-14 sm:pb-22 bg-slate-50 relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      badge="Pilihan Kebutuhan Anda" 
      badgeColor="blue"
      title="Akses Cepat Layanan Sesuai Kebutuhan"
      subtitle="Pilih jalur pelayanan untuk pemohon izin usaha atau calon investor guna mendapatkan informasi dan aplikasi yang tepat secara instan."
    />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10">
      
      @if($jalurIzin['judul'] !== '')
      <!-- Card 1: Jalur Perizinan (Interactive Spotlight Blue) -->
      <div 
        data-reveal="fade-up" 
        data-reveal-delay="80" 
        style="--spotlight-color: rgba(11, 87, 208, 0.08);"
        class="spotlight-card group relative bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-blue-300 flex flex-col justify-between"
      >
        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -z-0 opacity-60 group-hover:scale-110 transition-transform pointer-events-none"></div>
        
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-5">
            @if($jalurIzin['badge'] !== '')
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/60">
              <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
              {{ $jalurIzin['badge'] }}
            </span>
            @else
            <span></span>
            @endif
            <div class="w-12 h-12 rounded-2xl bg-[#0B57D0] text-white flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
          </div>

          <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight group-hover:text-blue-700 transition-colors">
            {{ $jalurIzin['judul'] }}
          </h3>
          @if($jalurIzin['deskripsi'] !== '')
          <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
            {{ $jalurIzin['deskripsi'] }}
          </p>
          @endif

          @if(count($jalurIzin['tautan_cepat']) > 0)
          <!-- Tautan Cepat List -->
          <div class="mt-6 pt-6 border-t border-slate-100">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-3">Tautan Cepat Populer:</span>
            <ul class="space-y-2.5">
              @foreach($jalurIzin['tautan_cepat'] as $link)
                <li>
                  <a href="{{ $link['url'] }}" @if($link['eksternal']) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-blue-700 transition group/link">
                    <svg class="w-4 h-4 text-blue-600 shrink-0 transition-transform group-hover/link:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span>{{ $link['label'] }}</span>
                    @if($link['eksternal'])
                      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    @endif
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
          @endif
        </div>

        @if($jalurIzin['cta_label'] !== '' && $jalurIzin['cta_url'] !== '')
        <div class="mt-8 pt-4 relative z-10">
          <a href="{{ $jalurIzin['cta_url'] }}" class="btn-sheen w-full inline-flex items-center justify-center gap-2.5 bg-[#0B57D0] hover:bg-[#0842A0] text-white font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition duration-200">
            <span>{{ $jalurIzin['cta_label'] }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>
        @endif
      </div>
      @endif

      @if($jalurInvestasi['judul'] !== '')
      <!-- Card 2: Jalur Investasi (Interactive Spotlight Gold) -->
      <div 
        data-reveal="fade-up" 
        data-reveal-delay="180" 
        style="--spotlight-color: rgba(249, 178, 25, 0.12);"
        class="spotlight-card group relative bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-xl hover:border-amber-300 flex flex-col justify-between"
      >
        <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-bl-full -z-0 opacity-60 group-hover:scale-110 transition-transform pointer-events-none"></div>
        
        <div class="relative z-10">
          <div class="flex items-center justify-between mb-5">
            @if($jalurInvestasi['badge'] !== '')
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200/60">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
              {{ $jalurInvestasi['badge'] }}
            </span>
            @else
            <span></span>
            @endif
            <div class="w-12 h-12 rounded-2xl bg-[#F9B219] text-slate-900 flex items-center justify-center shadow-md shadow-amber-500/20 group-hover:scale-105 transition-transform">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
          </div>

          <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight group-hover:text-amber-700 transition-colors">
            {{ $jalurInvestasi['judul'] }}
          </h3>
          @if($jalurInvestasi['deskripsi'] !== '')
          <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
            {{ $jalurInvestasi['deskripsi'] }}
          </p>
          @endif

          @if(count($jalurInvestasi['tautan_cepat']) > 0)
          <!-- Tautan Cepat List -->
          <div class="mt-6 pt-6 border-t border-slate-100">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-3">Tautan Cepat Populer:</span>
            <ul class="space-y-2.5">
              @foreach($jalurInvestasi['tautan_cepat'] as $link)
                <li>
                  <a href="{{ $link['url'] }}" @if($link['eksternal']) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-amber-600 transition group/link">
                    <svg class="w-4 h-4 text-amber-500 shrink-0 transition-transform group-hover/link:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    <span>{{ $link['label'] }}</span>
                    @if($link['eksternal'])
                      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    @endif
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
          @endif
        </div>

        @if($jalurInvestasi['cta_label'] !== '' && $jalurInvestasi['cta_url'] !== '')
        <div class="mt-8 pt-4 relative z-10">
          <a href="{{ $jalurInvestasi['cta_url'] }}" class="btn-sheen w-full inline-flex items-center justify-center gap-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm sm:text-[15px] px-6 py-3.5 rounded-xl shadow-md hover:shadow-lg transition duration-200">
            <span>{{ $jalurInvestasi['cta_label'] }}</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
          </a>
        </div>
        @endif
      </div>
      @endif

    </div>

  </div>
</section>
@endif
