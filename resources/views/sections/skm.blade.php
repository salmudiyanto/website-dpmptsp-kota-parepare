@php
  // Data SKM hanya dari Settings admin (menu SKM); isian kosong disembunyikan.
  $skm = array_map(function ($nilai) {
      return is_string($nilai) ? trim($nilai) : $nilai;
  }, \App\Models\SiteSetting::getArray('skm_data'));
  $skmJudul = $skm['judul'] ?? '';
  $skmNilai = $skm['nilai_ikm'] ?? '';
  // Kategori mutu dihitung dari nilai IKM, bukan ditulis tetap
  $skmKategori = \App\Models\SiteSetting::kategoriIkm($skmNilai);
  $skmUrl = $skm['url'] ?? '';
  $adaSkm = $skmJudul !== '' || $skmNilai !== '';
@endphp

@if($adaSkm)
<!-- SECTION 14: SURVEI KEPUASAN MASYARAKAT (SKM) ONLINE (Section Mandiri) -->
<section id="skm" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">

    <div data-reveal="zoom-in" class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-8 sm:p-12 lg:p-14 text-white relative overflow-hidden shadow-xl">

      <!-- Decorative circle -->
      <div class="ambient-orb absolute -right-20 -bottom-20 w-80 h-80 bg-amber-400/15 rounded-full blur-2xl pointer-events-none"></div>
      <div class="ambient-orb ambient-orb-delayed absolute -left-20 -top-20 w-72 h-72 bg-blue-400/10 rounded-full blur-2xl pointer-events-none"></div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

        <div class="lg:col-span-8">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-400/20 text-amber-300 border border-amber-400/30 mb-4">
            ★ Pengukuran Mutu Pelayanan
          </span>

          @if($skmJudul !== '')
          <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight">
            {{ $skmJudul }}
          </h3>
          @endif

          @if(!empty($skm['deskripsi']))
          <p class="mt-3 text-sm sm:text-base text-blue-100/90 leading-relaxed max-w-2xl">
            {{ $skm['deskripsi'] }}
          </p>
          @endif

          @if(!empty($skm['periode']) || !empty($skm['predikat']))
          <div class="mt-6 flex flex-wrap items-center gap-6 text-xs sm:text-sm text-blue-200">
            @if(!empty($skm['periode']))
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
              <span>Periode: <strong>{{ $skm['periode'] }}</strong></span>
            </div>
            @endif
            @if(!empty($skm['predikat']))
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-amber-400"></span>
              <span>{{ $skm['predikat'] }}</span>
            </div>
            @endif
          </div>
          @endif
        </div>

        <!-- Kolom Nilai IKM & CTA Button -->
        <div class="lg:col-span-4 flex flex-col items-center lg:items-end text-center lg:text-right">
          @if($skmNilai !== '')
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 w-full max-w-xs mb-5">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-200 block mb-1">Indeks Kepuasan Terakhir</span>
            <div class="text-4xl sm:text-5xl font-extrabold text-[#F9B219] tracking-tight">
              {{ $skmNilai }}
              <span class="text-base text-white font-normal">/ 100</span>
            </div>
            @if($skmKategori)
              <span class="text-[11px] text-blue-100 block mt-1">{{ $skmKategori }}</span>
            @endif
          </div>
          @endif

          @if($skmUrl !== '')
          <a
            href="{{ $skmUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-sheen inline-flex items-center justify-center gap-2 bg-[#F9B219] hover:bg-[#e6a213] text-slate-900 font-extrabold text-sm sm:text-[15px] px-7 py-3.5 rounded-xl shadow-lg transition transform hover:scale-[1.02] w-full max-w-xs"
          >
            <span>{{ !empty($skm['cta']) ? $skm['cta'] : 'Isi Survei' }}</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
          @endif
        </div>

      </div>

    </div>

  </div>
</section>
@endif
