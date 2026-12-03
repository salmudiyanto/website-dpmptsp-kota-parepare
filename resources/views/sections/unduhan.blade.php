@php
  // Hanya data dari database; tidak ada data contoh (dummy) saat kosong.
  $unduhan = isset($unduhan) && is_countable($unduhan)
    ? $unduhan
    : \App\Models\Download::active()->whereNotIn('kategori', array_merge(['Regulasi Daerah'], \App\Models\Download::KATEGORI_SEKRETARIAT))->get();
@endphp

<!-- SECTION 5: PUSAT UNDUHAN (Formulir, SOP & Standar Pelayanan) -->
<section id="unduhan" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
      <div>
        <x-section-header 
          badge="Dokumen & Berkas Publik" 
          badgeColor="emerald"
          title="Pusat Unduhan Formulir & SOP"
          subtitle="Unduh formulir permohonan resmi, standar operasional prosedur (SOP), dan panduan teknis perizinan secara gratis."
          :centered="false"
        />
      </div>
      <div class="shrink-0">
        <a href="{{ url('/unduhan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-blue-700 font-semibold text-xs sm:text-sm shadow-sm transition">
          <span>Lihat Semua Berkas</span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>

    <!-- Table/List Kartu Unduhan -->
    <div data-reveal="fade-up" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
      <div class="divide-y divide-slate-100">
        @forelse($unduhan as $index => $doc)
          <div data-reveal="fade-up" data-reveal-delay="{{ ($index % 6) * 60 }}" class="p-5 sm:p-6 hover:bg-blue-50/40 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
            <div class="flex items-start sm:items-center gap-4">
              <!-- File Type Icon -->
              <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl flex items-center justify-center shrink-0 font-extrabold text-xs tracking-wider
                @if($doc['tipe'] === 'PDF') bg-rose-50 text-rose-600 border border-rose-200/60
                @elseif($doc['tipe'] === 'DOCX') bg-blue-50 text-blue-600 border border-blue-200/60
                @else bg-slate-100 text-slate-700
                @endif
              ">
                {{ $doc['tipe'] }}
              </div>

              <div>
                <div class="flex items-center gap-2 mb-1">
                  <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wide bg-slate-100 px-2 py-0.5 rounded-md">
                    {{ $doc['kategori'] }}
                  </span>
                  <span class="text-[11px] text-slate-400">• {{ $doc['tanggal'] }}</span>
                  <span class="text-[11px] text-slate-400">• {{ $doc['ukuran'] }}</span>
                </div>
                <h4 class="text-sm sm:text-base font-bold text-slate-900 hover:text-blue-700 transition-colors">
                  {{ $doc['judul'] }}
                </h4>
              </div>
            </div>

            <!-- Download Button -->
            <div class="flex items-center gap-3 shrink-0 self-end sm:self-center">
              <span class="text-xs text-slate-400 hidden md:inline">
                {{ $doc['unduh_count'] }} kali diunduh
              </span>
              <a 
                href="{{ $doc['file_url'] }}" 
                download
                class="inline-flex items-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold shadow-sm hover:shadow transition"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Unduh</span>
              </a>
            </div>

          </div>
        @empty
          <div class="py-14 px-6 text-center">
            <p class="text-sm font-semibold text-slate-600">Belum ada data dokumen unduhan.</p>
            <p class="mt-1 text-xs text-slate-400">Formulir, SOP, dan panduan akan ditampilkan di sini setelah tersedia.</p>
          </div>
        @endforelse
      </div>
    </div>

  </div>
</section>

