@php
  // Angka hanya dari database (menu Angka Capaian); config hanya dipakai untuk label periode
  $angkaKunci = config('landing.angka_kunci');
  $angkaKunci['items'] = \App\Models\KeyMetric::active()->get();
@endphp

<!-- SECTION 6: ANGKA KUNCI (Section Highlight: Gradien Biru #0B57D0 -> #0842A0) -->
<section id="angka-kunci" class="py-16 sm:py-24 bg-gradient-to-br from-[#0B57D0] via-[#094bb8] to-[#0842A0] text-white relative overflow-hidden">
  
  <!-- Subtle geometric background ornament -->
  <div class="ambient-orb absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
  <div class="ambient-orb ambient-orb-delayed absolute -bottom-24 -left-24 w-96 h-96 bg-amber-400/15 rounded-full blur-2xl pointer-events-none"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 relative z-10">
    
    <x-section-header 
      :badge="$angkaKunci['periode']" 
      badgeColor="white"
      title="Capaian Kinerja & Kredibilitas Pelayanan"
      subtitle="Komitmen nyata transparansi pelayanan perizinan terpadu dan pertumbuhan iklim investasi Kota Parepare."
      :light="true"
    />

    <!-- Grid 4 Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 mt-12">
      @forelse($angkaKunci['items'] as $index => $item)
        <div data-reveal="zoom-in" data-reveal-delay="{{ $index * 110 }}" class="bg-white/10 backdrop-blur-md rounded-2xl p-6 sm:p-7 border border-white/15 hover:bg-white/15 hover:-translate-y-1 transition duration-300 flex flex-col justify-between text-center sm:text-left">
          
          <div>
            <div class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-white flex items-center justify-center sm:justify-start">
              <span>{{ $item['prefix'] }}</span>
              <span class="counter-value" data-target="{{ $item['nilai'] }}">{{ $item['nilai'] }}</span>
              <span class="text-amber-300">{{ $item['suffix'] }}</span>
            </div>

            <h3 class="mt-3 text-base sm:text-lg font-bold text-white tracking-tight">
              {{ $item['label'] }}
            </h3>

            <p class="mt-2 text-xs sm:text-[13px] text-blue-100/90 leading-relaxed">
              {{ $item['deskripsi'] }}
            </p>
          </div>

          <div class="mt-5 pt-3 border-t border-white/10 text-[11px] text-blue-200/80 font-medium">
            Terverifikasi Sistem Pelayanan
          </div>

        </div>
      @empty
        <div class="col-span-full py-12 text-center rounded-2xl border border-dashed border-white/30 text-sm font-semibold text-blue-100">
          Belum ada data capaian kinerja.
        </div>
      @endforelse
    </div>

  </div>
</section>

<!-- Script Animasi Counter Saat Masuk Viewport -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.counter-value');
    let animated = false;

    function runCounters() {
      const section = document.getElementById('angka-kunci');
      if (!section || animated) return;

      const rect = section.getBoundingClientRect();
      if (rect.top <= window.innerHeight * 0.85) {
        animated = true;
        counters.forEach(counter => {
          const targetStr = counter.getAttribute('data-target');
          const target = parseFloat(targetStr);
          if (isNaN(target)) return;

          const isDecimal = targetStr.includes('.');
          const duration = 1500;
          const startTime = performance.now();

          function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out quad
            const easeProgress = 1 - (1 - progress) * (1 - progress);
            const currentVal = target * easeProgress;

            counter.textContent = isDecimal ? currentVal.toFixed(2) : Math.floor(currentVal);

            if (progress < 1) {
              requestAnimationFrame(update);
            } else {
              counter.textContent = targetStr;
            }
          }
          requestAnimationFrame(update);
        });
      }
    }

    window.addEventListener('scroll', runCounters);
    runCounters();
  });
</script>

