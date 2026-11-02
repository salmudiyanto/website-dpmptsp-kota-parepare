@php
  $beritaFeatured = class_exists(\App\Models\NewsArticle::class) ? \App\Models\NewsArticle::featured()->first() : null;
  if (!$beritaFeatured) {
      $beritaFeatured = config('landing.berita.featured');
  }
  $beritaList = class_exists(\App\Models\NewsArticle::class) ? \App\Models\NewsArticle::published()->where('is_featured', 0)->take(3)->get() : null;
  if (!$beritaList || $beritaList->isEmpty()) {
      $beritaList = config('landing.berita.items');
  }
@endphp

<!-- SECTION 11: BERITA & PENGUMUMAN (Layout Majalah Featured + List) -->
<section id="berita" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
      <div>
        <x-section-header 
          badge="Informasi Publik" 
          badgeColor="blue"
          title="Berita & Pengumuman Terkini"
          subtitle="Kabar perkembangan penanaman modal, jadwal pelayanan perizinan, dan siaran pers resmi DPMPTSP Parepare."
          :centered="false"
        />
      </div>
      <div class="shrink-0">
        <a href="{{ url('/berita') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-blue-700 font-semibold text-xs sm:text-sm shadow-sm transition">
          <span>Arsip Berita & Artikel</span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- Kolom Kiri: 1 Berita Utama Besar -->
      <div data-reveal="fade-up" class="lg:col-span-7">
        <article class="spotlight-card group bg-slate-50 rounded-3xl overflow-hidden border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300">
          <div class="relative h-64 sm:h-80 w-full overflow-hidden bg-slate-100">
            <img 
              src="{{ $beritaFeatured['gambar'] }}" 
              alt="{{ $beritaFeatured['judul'] }}" 
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            />
            <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#0B57D0] text-white shadow">
              {{ $beritaFeatured['kategori'] }}
            </span>
          </div>

          <div class="p-6 sm:p-8">
            <div class="flex items-center gap-3 text-xs text-slate-500 mb-3 font-medium">
              <span>{{ $beritaFeatured['tanggal'] }}</span>
              <span>•</span>
              <span>Oleh {{ $beritaFeatured['penulis'] }}</span>
            </div>

            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 group-hover:text-blue-700 transition-colors tracking-tight leading-snug">
              <a href="{{ url('/berita/' . $beritaFeatured['slug']) }}">
                {{ $beritaFeatured['judul'] }}
              </a>
            </h3>

            <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
              {{ $beritaFeatured['ringkasan'] }}
            </p>

            <div class="mt-6 pt-4 border-t border-slate-200/80">
              <a href="{{ url('/berita/' . $beritaFeatured['slug']) }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-800 transition">
                <span>Baca Selengkapnya</span>
                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
            </div>
          </div>
        </article>
      </div>

      <!-- Kolom Kanan: 3 Berita/Pengumuman Pendamping -->
      <div class="lg:col-span-5 flex flex-col gap-5">
        @foreach($beritaList as $index => $item)
          <article data-reveal="fade-left" data-reveal-delay="{{ $index * 110 }}" class="spotlight-card group bg-slate-50 rounded-2xl p-4 sm:p-5 border border-slate-200 hover:bg-white hover:border-blue-300 hover:shadow-md transition duration-200 flex gap-4 sm:gap-5 items-center">
            
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-xl overflow-hidden shrink-0 bg-slate-200">
              <img 
                src="{{ $item['gambar'] }}" 
                alt="{{ $item['judul'] }}" 
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                loading="lazy"
              />
            </div>

            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-1.5">
                <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wide bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200/50">
                  {{ $item['kategori'] }}
                </span>
                <span class="text-[11px] text-slate-400">{{ $item['tanggal'] }}</span>
              </div>

              <h4 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-blue-700 transition-colors line-clamp-2 leading-snug">
                <a href="{{ url('/berita/' . $item['slug']) }}">
                  {{ $item['judul'] }}
                </a>
              </h4>

              <a href="{{ url('/berita/' . $item['slug']) }}" class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 hover:text-blue-700 transition">
                <span>Selengkapnya</span>
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
              </a>
            </div>

          </article>
        @endforeach
      </div>

    </div>

  </div>
</section>

