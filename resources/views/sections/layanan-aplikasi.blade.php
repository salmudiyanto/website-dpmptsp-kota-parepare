@php
  // Hanya data dari database; tidak ada data contoh (dummy) saat kosong.
  $aplikasi = isset($aplikasi) && is_countable($aplikasi) && count($aplikasi) > 0 ? $aplikasi : \App\Models\ServiceApp::active()->get();
  $adaAplikasi = count($aplikasi) > 0;
  // Tautan "Lihat Semua" hanya untuk beranda; halaman /layanan mengirim showMoreLink = false
  $tampilkanLinkSemua = $showMoreLink ?? true;
@endphp

<!-- SECTION 2: LAYANAN & APLIKASI (Portal Aplikasi Resmi & Pengelola) -->
<section id="aplikasi" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
      <div>
        <x-section-header 
          badge="Portal Digital Pelayanan" 
          badgeColor="indigo"
          title="Layanan & Aplikasi Resmi"
          subtitle="Akses langsung ke ekosistem aplikasi perizinan nasional, non-berusaha daerah, dan kanal pengaduan publik yang terintegrasi."
          :centered="false"
        />
      </div>
      
      @if($adaAplikasi)
      <!-- Filter Tabs (Smooth Animated Filter) -->
      <div data-reveal="fade-left" class="flex flex-wrap items-center gap-1.5 p-1.5 bg-slate-100/90 rounded-2xl border border-slate-200/80 shrink-0 self-start md:self-auto">
        <button type="button" onclick="filterAplikasi('all', this)" class="app-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 bg-white text-blue-700 shadow-sm">
          Semua
        </button>
        @php
          // Tombol filter mengikuti kategori yang dipakai data aplikasi (urutan sesuai ServiceApp::KATEGORI)
          $kategoriDipakai = collect($aplikasi)->pluck('kategori')->filter()->unique()->all();
          $kategoriFilter = array_values(array_unique(array_merge(
              array_values(array_intersect(\App\Models\ServiceApp::KATEGORI, $kategoriDipakai)),
              array_values(array_diff($kategoriDipakai, \App\Models\ServiceApp::KATEGORI))
          )));
        @endphp
        @foreach($kategoriFilter as $kategori)
        <button type="button" data-kategori="{{ $kategori }}" onclick="filterAplikasi(this.dataset.kategori, this)" class="app-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 text-slate-600 hover:text-slate-900">
          {{ $kategori }}
        </button>
        @endforeach
      </div>
      @endif
    </div>

    <!-- Grid Aplikasi -->
    <div id="aplikasiGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
      @forelse($aplikasi as $item)
        @php
          $itemImg = is_object($item) ? $item->gambar_url : (isset($item['gambar']) && strpos($item['gambar'], 'http') === 0 ? $item['gambar'] : asset($item['gambar'] ?? 'images/aplikasi/oss-rba.svg'));
        @endphp
        <div 
          data-reveal="fade-up" 
          data-reveal-delay="{{ ($loop->index % 3) * 90 }}"
          class="aplikasi-card spotlight-card group relative bg-white rounded-3xl overflow-hidden border border-slate-200 hover:border-blue-400 hover:shadow-xl flex flex-col justify-between" 
          data-kategori="{{ $item['kategori'] }}"
        >
          
          <div>
            <!-- Gambar Aplikasi -->
            <div class="relative h-44 sm:h-48 w-full overflow-hidden bg-slate-100 border-b border-slate-100">
              <img 
                src="{{ $itemImg }}" 
                alt="Preview Aplikasi {{ $item['nama'] }}" 
                width="800"
                height="450"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                onerror="this.onerror=null; this.src='{{ asset('images/aplikasi/oss-rba.svg') }}';"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent pointer-events-none"></div>

              <!-- Top Badges Overlay -->
              <div class="absolute top-3.5 left-4 right-4 flex items-center justify-between gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider shadow-sm backdrop-blur-md
                  @if($item['kategori'] === 'Perizinan') bg-white/95 text-blue-700
                  @elseif($item['kategori'] === 'Investasi') bg-white/95 text-emerald-700
                  @elseif($item['kategori'] === 'Pengaduan') bg-white/95 text-rose-700
                  @else bg-white/95 text-slate-700
                  @endif
                ">
                  {{ $item['badge'] }}
                </span>

                <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wide bg-slate-900/75 text-white backdrop-blur-md">
                  {{ $item['kategori'] }}
                </span>
              </div>
            </div>

            <!-- Card Body -->
            <div class="p-6 sm:p-7 pb-0 sm:pb-0">
              <!-- Title & Institution -->
              <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-blue-700 transition-colors tracking-tight">
                {{ $item['nama'] }}
              </h3>
              <p class="text-xs font-semibold text-slate-500 mt-1 mb-3">
                {{ $item['pengelola'] }}
              </p>

              <!-- Description -->
              <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                {{ $item['deskripsi'] }}
              </p>
            </div>
          </div>

          <!-- Bottom Action -->
          @php $itemUrl = \App\Models\SiteSetting::resolveWhatsappUrl($item['url']); @endphp
          <div class="p-6 sm:p-7 pt-5 mt-5 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-400">Portal Online</span>
            @if($itemUrl)
            <a
              href="{{ $itemUrl }}"
              @if(strpos($itemUrl, 'http') === 0) target="_blank" rel="noopener noreferrer" @endif
              class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-blue-700 hover:text-white group/btn bg-blue-50 hover:bg-[#0B57D0] px-4 py-2 rounded-xl transition"
            >
              <span>Buka Aplikasi</span>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
              </svg>
            </a>
            @endif
          </div>

        </div>
      @empty
        <div class="col-span-full py-14 text-center bg-slate-50 border border-dashed border-slate-200 rounded-3xl">
          <p class="text-sm font-semibold text-slate-600">Belum ada aplikasi layanan yang tersedia.</p>
          <p class="mt-1 text-xs text-slate-400">Silakan kembali lagi nanti atau hubungi kami untuk informasi layanan.</p>
        </div>
      @endforelse
    </div>

    @if($tampilkanLinkSemua && $adaAplikasi)
    <!-- More Info Link -->
    <div data-reveal="fade-up" class="mt-10 text-center">
      <a href="{{ url('/layanan') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-800 hover:underline">
        <span>Lihat Semua Direktori Layanan & Standar Pelayanan</span>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
      </a>
    </div>
    @endif

  </div>
</section>

<script>
  function filterAplikasi(kategori, btn) {
    // Update active tab buttons
    document.querySelectorAll('.app-filter-btn').forEach(function (b) {
      b.classList.remove('bg-white', 'text-blue-700', 'shadow-sm');
      b.classList.add('text-slate-600');
    });
    btn.classList.add('bg-white', 'text-blue-700', 'shadow-sm');
    btn.classList.remove('text-slate-600');

    // Smooth Filter Animation
    const cards = document.querySelectorAll('.aplikasi-card');
    cards.forEach(function (card) {
      const cardCat = card.getAttribute('data-kategori');
      const shouldShow = (kategori === 'all' || cardCat === kategori);

      if (shouldShow) {
        card.classList.remove('hidden');
        requestAnimationFrame(function () {
          card.classList.remove('is-filtering-out');
        });
      } else {
        card.classList.add('is-filtering-out');
        setTimeout(function () {
          if (card.classList.contains('is-filtering-out')) {
            card.classList.add('hidden');
          }
        }, 240);
      }
    });
  }
</script>
