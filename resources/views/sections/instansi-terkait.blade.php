@php
  $instansiTerkait = class_exists(\App\Models\Partner::class) ? \App\Models\Partner::active()->get() : null;
  if (!$instansiTerkait || $instansiTerkait->isEmpty()) {
      $instansiTerkait = config('landing.instansi_terkait');
  }
@endphp

<!-- SECTION 16: INSTANSI TERKAIT & MITRA STRATEGIS (Strip Logo Grayscale to Color) -->
<section id="mitra" class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200/80">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 text-center">
    
    <span data-reveal="fade-up" class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-8">
      Sinergi Kelembagaan & Pengawasan Pelayanan Publik
    </span>

    <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-12 lg:gap-16">
      @foreach($instansiTerkait as $index => $mitra)
        <a 
          data-reveal="fade-up"
          data-reveal-delay="{{ $index * 70 }}"
          href="{{ $mitra['url'] }}" 
          target="_blank" 
          rel="noopener noreferrer" 
          title="{{ $mitra['nama'] }} — {{ $mitra['deskripsi'] }}"
          class="group flex items-center gap-2.5 grayscale opacity-70 hover:grayscale-0 hover:opacity-100 transition-all duration-300 py-2 px-3 rounded-xl hover:bg-white hover:shadow-sm"
        >
          @if(!empty($mitra['logo']))
            <img src="{{ asset($mitra['logo']) }}" alt="Logo {{ $mitra['nama'] }}" class="h-10 w-auto max-w-[96px] object-contain shrink-0" loading="lazy">
          @else
            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs border border-blue-200/50 group-hover:bg-[#0B57D0] group-hover:text-white transition-colors">
              {{ strtoupper(substr($mitra['nama'], 0, 2)) }}
            </div>
          @endif
          <div class="text-left">
            <span class="block text-xs sm:text-sm font-bold text-slate-700 group-hover:text-blue-700 transition-colors">
              {{ $mitra['nama'] }}
            </span>
            <span class="block text-[10px] text-slate-400 max-w-[150px] truncate">
              {{ $mitra['deskripsi'] }}
            </span>
          </div>
        </a>
      @endforeach
    </div>

  </div>
</section>

