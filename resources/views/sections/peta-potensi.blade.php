@php
  // Titik kantor dari koordinat di Settings (jika diisi), ditambah proyek investasi dari database
  $titik = [];
  $titikKantor = \App\Models\SiteSetting::titikKantor();
  if ($titikKantor) {
      $titik[] = $titikKantor;
  }
  foreach (\App\Models\InvestmentProject::forMap()->get() as $proyek) {
      $titik[] = $proyek;
  }
  $pusatPeta = \App\Models\SiteSetting::pusatPeta();
@endphp

<!-- SECTION 9: PETA POTENSI INTERAKTIF (Komponen Vue 2 Leaflet OSM) -->
<section id="peta-potensi" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-12 gap-6">
      <div>
        <x-section-header 
          badge="Geospasial Investasi" 
          badgeColor="emerald"
          title="Peta Potensi & Sebaran Titik Investasi"
          subtitle="Visualisasi sebaran proyek penanaman modal, kawasan strategis pergudangan, destinasi maritim, dan fasilitas pelayanan satu pintu di Kota Parepare."
          :centered="false"
        />
      </div>
      <div class="shrink-0 flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl">
          <span class="w-2 h-2 rounded-full bg-blue-600"></span>
          OpenStreetMap Parepare
        </span>
      </div>
    </div>

    <!-- Vue Component Mounting Container -->
    <div data-reveal="fade-up" class="mt-4">
      @if(count($titik) > 0)
      <peta-potensi
        :points="{{ json_encode($titik) }}"
        :center="{{ json_encode($pusatPeta) }}"
        :zoom="13"
        katalog-url="{{ url('/investasi') }}"
      ></peta-potensi>
      @else
      <p class="text-sm text-slate-500 bg-slate-50 rounded-3xl border border-dashed border-slate-300 p-10 text-center">Belum ada data titik pada peta potensi.</p>
      @endif
    </div>

  </div>
</section>

