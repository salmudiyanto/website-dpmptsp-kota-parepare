@php
  // Hanya data dari database; saat kosong tampil pesan kosong
  $alur = isset($alur) && is_countable($alur) && count($alur) > 0 ? $alur : \App\Models\PermitStep::active()->get();
@endphp

<!-- SECTION 3: ALUR PERIZINAN (Stepper 5 Langkah Ringkas dengan Progressive Line) -->
<section id="alur-perizinan" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      badge="Tahapan Pelayanan" 
      badgeColor="blue"
      title="Alur Pengajuan Perizinan Berusaha & Non-Berusaha"
      :subtitle="count($alur) > 0
        ? 'Panduan ' . count($alur) . ' langkah mudah dan transparan dari pendaftaran hak akses hingga penerbitan izin dan sertifikat resmi.'
        : 'Panduan langkah mudah dan transparan dari pendaftaran hak akses hingga penerbitan izin dan sertifikat resmi.'"
    />

    <!-- Stepper Container (Desktop Grid dengan Progressive Connector Line) -->
    <div class="relative mt-12">
      
      <!-- Garis Penghubung Desktop Progresif (Hanya muncul di lg:grid) -->
      @if(count($alur) > 0)
      <div class="hidden lg:block absolute top-1/4 left-12 right-12 h-1.5 bg-slate-200/90 rounded-full -z-0 transform -translate-y-1/2 overflow-hidden">
        <div class="stepper-line-fill h-full bg-gradient-to-r from-[#0B57D0] via-indigo-600 to-emerald-500 w-full rounded-full"></div>
      </div>
      @endif

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 sm:gap-7 relative z-10">
        @forelse($alur as $index => $step)
          <div 
            data-reveal="fade-up" 
            data-reveal-delay="{{ $index * 110 }}"
            class="spotlight-card group bg-white rounded-2xl p-6 border border-slate-200/90 shadow-sm hover:shadow-lg hover:border-blue-300 flex flex-col justify-between"
          >
            <div>
              <!-- Number badge -->
              <div class="flex items-center justify-between mb-4">
                <span class="w-10 h-10 rounded-xl bg-[#0B57D0] text-white font-extrabold text-sm flex items-center justify-center shadow-md shadow-blue-500/20 group-hover:scale-110 transition-transform ring-4 ring-blue-50">
                  {{ $step['langkah'] }}
                </span>
                <span class="text-[11px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200/60">
                  {{ $step['estimasi'] }}
                </span>
              </div>

              <!-- Title -->
              <h3 class="text-base font-bold text-slate-900 group-hover:text-blue-700 transition-colors tracking-tight">
                {{ $step['judul'] }}
              </h3>

              <!-- Description -->
              <p class="mt-2 text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                {{ $step['deskripsi'] }}
              </p>
            </div>

            <!-- Bottom Step indicator -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              <span>Langkah {{ $index + 1 }} dari {{ count($alur) }}</span>
            </div>
          </div>
        @empty
          <div class="col-span-full py-14 text-center bg-white border border-dashed border-slate-200 rounded-3xl">
            <p class="text-sm font-semibold text-slate-600">Belum ada data alur perizinan.</p>
          </div>
        @endforelse
      </div>

    </div>

    <!-- CTA Box Bawah Alur -->
    <div data-reveal="zoom-in" data-reveal-delay="200" class="mt-12 bg-blue-50/80 rounded-2xl p-6 sm:p-8 border border-blue-100 flex flex-col sm:flex-row items-center justify-between gap-6 max-w-4xl mx-auto text-center sm:text-left">
      <div>
        <h4 class="text-base sm:text-lg font-bold text-slate-900">
          Sudah tahu izin apa yang Anda butuhkan?
        </h4>
        <p class="text-xs sm:text-sm text-slate-600 mt-1">
          Gunakan Pengecek Persyaratan interaktif untuk melihat daftar berkas syarat izin tertentu secara instan.
        </p>
      </div>
      <div class="flex items-center gap-3 shrink-0">
        <a href="#cek-persyaratan" class="btn-sheen inline-flex items-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-5 py-3 rounded-xl font-semibold text-xs sm:text-sm shadow-md transition">
          <span>Cek Persyaratan Izin</span>
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </a>
      </div>
    </div>

  </div>
</section>
