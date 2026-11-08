@php
  $mengapa = config('landing.mengapa_parepare');
  $factorsDb = class_exists(\App\Models\InvestmentFactor::class) ? \App\Models\InvestmentFactor::active()->get() : null;
  // Hanya data dari database (menu Faktor Keunggulan); tidak ada data contoh (dummy) saat kosong.
  $poin = $factorsDb ?: collect();
@endphp

<!-- SECTION 7: MENGAPA PAREPARE (Persuasi Calon Investor - 5 Pilar Faktor Investasi) -->
<section id="mengapa-parepare" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      :badge="$mengapa['badge'] ?? 'Daya Tarik & Keunggulan'" 
      badgeColor="amber"
      :title="$mengapa['headline'] ?? 'Mengapa Memilih Berinvestasi di Kota Parepare?'"
      :subtitle="$mengapa['subheadline'] ?? 'Simpul logistik utama di pesisir Selat Makassar dengan ekosistem pelabuhan lengkap dan iklim investasi yang kondusif.'"
    />

    @if(count($poin) > 0)
    <!-- Main Grid Container: 4 Kartu Pilar (2x2 di Tablet/Desktop) + 1 Kartu Highlight Bawah -->
    <div class="mt-12 space-y-6 sm:space-y-7">
      
      <!-- Top Grid: 4 Pilar Utama (2 Kolom Sejajar & Simetris) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-7 items-stretch">
        
        {{-- KARTU 1: Posisi Geografis & Simpul Logistik --}}
        @if(isset($poin[0]))
          <div data-reveal="fade-up" data-reveal-delay="0" class="spotlight-card group bg-slate-50/90 hover:bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 hover:border-blue-300 hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-full">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-blue-600/10 text-[#0B57D0] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  {{-- Map / Location Icon --}}
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                  </svg>
                </div>
                <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-blue-700 bg-blue-50 px-3 py-1 rounded-full border border-blue-200/60">
                  {{ $poin[0]['nomor'] ?? 'Faktor 01' }}
                </span>
              </div>

              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-blue-700 transition-colors tracking-tight leading-snug">
                {{ $poin[0]['judul'] }}
              </h3>

              <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $poin[0]['deskripsi'] }}
              </p>
            </div>

            {{-- Badges / Chips --}}
            @if(!empty($poin[0]['badges']))
              <div class="mt-6 pt-5 border-t border-slate-200/70 flex flex-wrap gap-2">
                @foreach($poin[0]['badges'] as $badge)
                  <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 mr-1.5 shrink-0"></span>
                    <span>{{ $badge }}</span>
                  </span>
                @endforeach
              </div>
            @endif
          </div>
        @endif

        {{-- KARTU 2: Infrastruktur 5 Pelabuhan --}}
        @if(isset($poin[1]))
          <div data-reveal="fade-up" data-reveal-delay="100" class="spotlight-card group bg-slate-50/90 hover:bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 hover:border-emerald-300 hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-full">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-emerald-600/10 text-emerald-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  {{-- Maritime Port / Truck Icon --}}
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                  </svg>
                </div>
                <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200/60">
                  {{ $poin[1]['nomor'] ?? 'Faktor 02' }}
                </span>
              </div>

              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-emerald-700 transition-colors tracking-tight leading-snug">
                {{ $poin[1]['judul'] }}
              </h3>

              <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $poin[1]['deskripsi'] }}
              </p>
            </div>

            {{-- Badges / Chips --}}
            @if(!empty($poin[1]['badges']))
              <div class="mt-6 pt-5 border-t border-slate-200/70 flex flex-wrap gap-2">
                @foreach($poin[1]['badges'] as $badge)
                  <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 mr-1.5 shrink-0"></span>
                    <span>{{ $badge }}</span>
                  </span>
                @endforeach
              </div>
            @endif
          </div>
        @endif

        {{-- KARTU 3: Struktur Ekonomi Makro & Sektor Basis LQ --}}
        @if(isset($poin[2]))
          <div data-reveal="fade-up" data-reveal-delay="150" class="spotlight-card group bg-slate-50/90 hover:bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 hover:border-indigo-300 hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-full">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600/10 text-indigo-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  {{-- Chart Bar Icon --}}
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                  </svg>
                </div>
                <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200/60">
                  {{ $poin[2]['nomor'] ?? 'Faktor 03' }}
                </span>
              </div>

              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-indigo-700 transition-colors tracking-tight leading-snug">
                {{ $poin[2]['judul'] }}
              </h3>

              <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $poin[2]['deskripsi'] }}
              </p>
            </div>

            {{-- Badges / Chips --}}
            @if(!empty($poin[2]['badges']))
              <div class="mt-6 pt-5 border-t border-slate-200/70 flex flex-wrap gap-2">
                @foreach($poin[2]['badges'] as $badge)
                  <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 mr-1.5 shrink-0"></span>
                    <span>{{ $badge }}</span>
                  </span>
                @endforeach
              </div>
            @endif
          </div>
        @endif

        {{-- KARTU 4: City Branding B.J. Habibie & Pariwisata --}}
        @if(isset($poin[3]))
          <div data-reveal="fade-up" data-reveal-delay="200" class="spotlight-card group bg-slate-50/90 hover:bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 hover:border-amber-300 hover:shadow-xl transition-all duration-300 flex flex-col justify-between h-full">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                  {{-- Sparkles / Brand Icon --}}
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                  </svg>
                </div>
                <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200/60">
                  {{ $poin[3]['nomor'] ?? 'Faktor 04' }}
                </span>
              </div>

              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-amber-700 transition-colors tracking-tight leading-snug">
                {{ $poin[3]['judul'] }}
              </h3>

              <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $poin[3]['deskripsi'] }}
              </p>
            </div>

            {{-- Badges / Chips --}}
            @if(!empty($poin[3]['badges']))
              <div class="mt-6 pt-5 border-t border-slate-200/70 flex flex-wrap gap-2">
                @foreach($poin[3]['badges'] as $badge)
                  <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-white text-slate-700 border border-slate-200 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 shrink-0"></span>
                    <span>{{ $badge }}</span>
                  </span>
                @endforeach
              </div>
            @endif
          </div>
        @endif

      </div>

      {{-- KARTU 5: Regulasi, Skema KPBU & Dokumen IPRO Teruji (Full-Width Highlight Banner Card) --}}
      @if(isset($poin[4]))
        <div data-reveal="fade-up" data-reveal-delay="250" class="spotlight-card bg-gradient-to-br from-slate-50 via-blue-50/40 to-indigo-50/50 rounded-3xl p-7 sm:p-9 lg:p-10 border-2 border-blue-200 hover:border-blue-400 hover:shadow-2xl transition-all duration-300 relative overflow-hidden">
          
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            
            <!-- Konten Kiri (Informasi & Chips IPRO) -->
            <div class="max-w-4xl">
              <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-2xl bg-[#0B57D0] text-white flex items-center justify-center shadow-md shadow-blue-600/20 shrink-0">
                  {{-- Shield Check Icon --}}
                  <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                  </svg>
                </div>
                <div>
                  <span class="inline-flex items-center text-[11px] font-extrabold uppercase tracking-wider text-blue-700 bg-blue-100/80 px-3 py-1 rounded-full border border-blue-200">
                    {{ $poin[4]['nomor'] ?? 'Faktor 05' }}
                  </span>
                  <span class="text-xs font-bold text-slate-500 ml-2 hidden sm:inline">• Kepastian Investasi</span>
                </div>
              </div>

              <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                {{ $poin[4]['judul'] }}
              </h3>

              <p class="mt-3 text-xs sm:text-sm text-slate-700 leading-relaxed">
                {{ $poin[4]['deskripsi'] }}
              </p>

              {{-- Metrik Chips IPRO & FS --}}
              @if(!empty($poin[4]['badges']))
                <div class="mt-5 flex flex-wrap gap-2">
                  @foreach($poin[4]['badges'] as $badge)
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-white text-blue-900 border border-blue-200/90 shadow-sm">
                      <svg class="w-3.5 h-3.5 text-blue-600 mr-1.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                      </svg>
                      <span>{{ $badge }}</span>
                    </span>
                  @endforeach
                </div>
              @endif
            </div>

            <!-- Tombol CTA Kanan -->
            <div class="shrink-0 flex flex-col sm:flex-row lg:flex-col gap-3.5 items-stretch lg:items-end justify-center pt-2 lg:pt-0 lg:border-l lg:border-slate-200/90 lg:pl-8">
              <a href="#peluang-investasi" class="btn-sheen inline-flex items-center justify-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-6 py-3.5 rounded-xl font-bold text-sm shadow-md transition text-center">
                <span>Lihat Peluang Proyek Investasi</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
              </a>
              <a href="{{ url('/investasi') }}" class="inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-700 bg-white hover:bg-slate-50 px-5 py-3 rounded-xl border border-slate-200/90 shadow-sm transition text-center">
                <span>Pelajari Profil & Insentif Pajak</span>
                <span>→</span>
              </a>
            </div>

          </div>

        </div>
      @endif

    </div>
    @else
    <div data-reveal="fade-up" class="mt-12 py-14 px-6 text-center bg-slate-50 border border-dashed border-slate-200 rounded-3xl">
      <p class="text-sm font-semibold text-slate-600">Belum ada data faktor keunggulan.</p>
      <p class="mt-1 text-xs text-slate-400">Informasi keunggulan investasi Kota Parepare akan ditampilkan di sini setelah tersedia.</p>
    </div>
    @endif

  </div>
</section>
