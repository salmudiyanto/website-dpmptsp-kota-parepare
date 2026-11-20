@php
  // Hanya data dari database; tidak ada data contoh (dummy) saat kosong.
  $peluang = isset($peluang) && is_countable($peluang)
    ? $peluang
    : \App\Models\InvestmentProject::featured()->take(3)->get();
@endphp

<!-- SECTION 8: PELUANG & SEKTOR INVESTASI (3 Proyek Unggulan Teratas) -->
<section id="peluang-investasi" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
      <div>
        <x-section-header 
          badge="Peluang Proyek Strategis" 
          badgeColor="amber"
          title="Peluang & Sektor Investasi Unggulan"
          subtitle="Daftar proyek prioritas penanaman modal dengan kajian kelayakan komprehensif yang siap ditawarkan kepada investor."
          :centered="false"
        />
      </div>
      <div class="shrink-0">
        <a href="{{ url('/investasi') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-blue-700 font-semibold text-xs sm:text-sm shadow-sm transition">
          <span>Katalog Investasi Lengkap</span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>

    <!-- Grid 3 Kartu Proyek -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">
      @forelse($peluang as $index => $proyek)
        <div data-reveal="fade-up" data-reveal-delay="{{ $index * 120 }}" class="spotlight-card group bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-blue-300 transition-all duration-300 flex flex-col justify-between">
          
          <div>
            <!-- Gambar Proyek -->
            <div class="relative h-52 w-full overflow-hidden bg-slate-100">
              <img 
                src="{{ $proyek['gambar'] }}" 
                alt="{{ $proyek['judul'] }}" 
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                loading="lazy"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
              
              <!-- Sektor Badge -->
              <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/95 text-blue-800 shadow-md">
                {{ $proyek['sektor'] }}
              </span>

              <!-- Status Badge -->
              <span class="absolute top-4 right-4 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider
                @if($proyek['status'] === 'Ready to Offer') bg-emerald-500 text-white
                @else bg-amber-400 text-slate-900
                @endif
              ">
                {{ $proyek['status'] }}
              </span>

              <div class="absolute bottom-3 left-4 right-4 text-white">
                <span class="text-xs text-slate-200 flex items-center gap-1">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  {{ $proyek['lokasi'] }}
                </span>
              </div>
            </div>

            <!-- Konten -->
            <div class="p-6">
              <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-700 transition-colors tracking-tight line-clamp-2">
                {{ $proyek['judul'] }}
              </h3>

              <div class="mt-3 inline-flex items-baseline gap-1 text-blue-700 font-extrabold text-xl">
                <span>{{ $proyek['nilai_investasi'] }}</span>
                <span class="text-xs text-slate-400 font-medium">(Est. Nilai)</span>
              </div>

              <p class="mt-2 text-xs sm:text-[13px] text-slate-600 leading-relaxed line-clamp-3">
                {{ $proyek['deskripsi'] }}
              </p>

              <div class="mt-4 p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700 flex items-start gap-2">
                <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <span class="italic text-[11px]">{{ $proyek['highlight'] }}</span>
              </div>
            </div>
          </div>

          <!-- Bottom Action Buttons -->
          <div class="p-6 pt-0 border-t border-slate-100 mt-2 flex items-center justify-between gap-3">
            <a 
              href="{{ url('/investasi/' . $proyek['slug']) }}" 
              class="flex-1 inline-flex items-center justify-center gap-1.5 text-xs sm:text-sm font-semibold text-blue-700 hover:text-white bg-blue-50 hover:bg-[#0B57D0] py-2.5 rounded-xl transition"
            >
              <span>Lihat Detail</span>
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            
            @php $waMinat = \App\Models\SiteSetting::whatsappLink('Halo DPMPTSP Parepare, saya tertarik proyek ' . $proyek['judul']); @endphp
            @if($waMinat)
            <a
              href="{{ $waMinat }}"
              target="_blank"
              rel="noopener noreferrer"
              class="px-3.5 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition text-xs font-semibold"
              title="Konsultasi Proyek"
            >
              Minat
            </a>
            @endif
          </div>

        </div>
      @empty
        <div class="col-span-full py-14 px-6 text-center bg-white border border-dashed border-slate-200 rounded-3xl">
          <p class="text-sm font-semibold text-slate-600">Belum ada data peluang investasi.</p>
          <p class="mt-1 text-xs text-slate-400">Proyek dan sektor investasi unggulan akan ditampilkan di sini setelah tersedia.</p>
        </div>
      @endforelse
    </div>

  </div>
</section>

