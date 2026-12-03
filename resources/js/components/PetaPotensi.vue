<template>
  <div class="relative w-full rounded-3xl overflow-hidden border border-slate-200 shadow-xl bg-slate-100">
    
    <!-- Floating Glassmorphism Filter Panel (Kiri Atas) -->
    <div data-lenis-prevent class="absolute top-4 left-4 z-[400] max-w-xs w-full bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-xl border border-white/80 hidden sm:block">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold text-slate-900 uppercase tracking-wide">Peta Potensi Parepare</span>
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      </div>
      <p class="text-[11px] text-slate-500 mb-3 leading-tight">
        Klik titik marker pada peta untuk melihat profil ringkas proyek investasi strategis.
      </p>

      <!-- Filter Sektor Pills -->
      <div class="space-y-1">
        <button 
          v-for="sektor in sektorList" 
          :key="sektor"
          @click="filterSektor(sektor)"
          :class="[
            'w-full text-left px-2.5 py-1.5 rounded-lg text-xs font-semibold transition flex items-center justify-between',
            activeSektor === sektor 
              ? 'bg-[#0B57D0] text-white shadow-sm' 
              : 'hover:bg-slate-100 text-slate-700'
          ]"
        >
          <span>{{ sektor }}</span>
          <span class="text-[10px] opacity-80">({{ getCount(sektor) }})</span>
        </button>
      </div>
    </div>

    <!-- Map Canvas Container -->
    <div ref="mapContainer" data-lenis-prevent class="w-full h-[520px] z-0"></div>

    <!-- Active Item Preview Drawer for Mobile (< 640px) -->
    <div 
      v-if="selectedPoint" 
      class="sm:hidden absolute bottom-3 left-3 right-3 z-[400] bg-white rounded-2xl p-4 shadow-2xl border border-slate-200"
    >
      <div class="flex items-center justify-between mb-1">
        <span class="text-[10px] font-bold text-blue-700 uppercase">{{ selectedPoint.sektor }}</span>
        <button @click="selectedPoint = null" class="text-slate-400 hover:text-slate-700 text-xs">✕ Tutup</button>
      </div>
      <h4 class="text-sm font-bold text-slate-900">{{ selectedPoint.nama }}</h4>
      <p class="text-xs font-semibold text-emerald-600 mt-0.5">{{ selectedPoint.nilai }}</p>
    </div>

  </div>
</template>

<script>
export default {
  name: 'PetaPotensi',
  props: {
    points: {
      type: Array,
      required: true,
      default: () => []
    },
    // Pusat peta dari koordinat kantor di Settings admin. Null = pakai titik pertama yang tersedia.
    center: {
      type: Array,
      default: null
    },
    // Alamat halaman katalog investasi dari Blade (agar benar di subfolder)
    katalogUrl: {
      type: String,
      default: "/investasi"
    },
    zoom: {
      type: Number,
      default: 13
    },
    // Diisi dari Blade (url('/investasi')) supaya tetap benar bila aplikasi berada di subfolder
    investasiUrl: {
      type: String,
      default: '/investasi'
    }
  },
  data() {
    return {
      map: null,
      markers: [],
      activeSektor: 'Semua',
      selectedPoint: null,
      isInitialized: false
    }
  },
  computed: {
    // Hanya titik dengan koordinat valid yang dipakai (peta, filter, dan hitungan)
    validPoints() {
      const angka = v => v !== null && v !== undefined && v !== '' && isFinite(Number(v));
      return this.points.filter(p => p && angka(p.lat) && angka(p.lng));
    },
    sektorList() {
      const list = ['Semua'];
      this.validPoints.forEach(p => {
        if (!list.includes(p.sektor)) {
          list.push(p.sektor);
        }
      });
      return list;
    }
  },
  mounted() {
    this.setupLazyInit();
  },
  beforeDestroy() {
    if (this.map) {
      this.map.remove();
    }
  },
  methods: {
    // Pusat peta: prop center jika valid, jika tidak titik valid pertama, jika tidak ada sama sekali null
    pusatPeta() {
      if (Array.isArray(this.center) && this.center.length === 2 &&
          isFinite(Number(this.center[0])) && isFinite(Number(this.center[1]))) {
        return [Number(this.center[0]), Number(this.center[1])];
      }
      const pertama = this.validPoints[0];
      return pertama ? [Number(pertama.lat), Number(pertama.lng)] : null;
    },
    setupLazyInit() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !this.isInitialized) {
            this.initMap();
            observer.disconnect();
          }
        });
      }, { rootMargin: '100px' });

      if (this.$refs.mapContainer) {
        observer.observe(this.$refs.mapContainer);
      }
    },
    initMap() {
      if (typeof L === 'undefined') {
        console.warn('Leaflet (L) library is not loaded.');
        return;
      }

      const pusat = this.pusatPeta();
      if (!pusat) {
        return;
      }

      this.isInitialized = true;
      this.map = L.map(this.$refs.mapContainer, {
        scrollWheelZoom: false
      }).setView(pusat, this.zoom);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
      }).addTo(this.map);

      this.renderMarkers();
    },
    renderMarkers() {
      if (!this.map || typeof L === 'undefined') return;

      // Clear existing markers
      this.markers.forEach(m => this.map.removeLayer(m));
      this.markers = [];

      const filtered = this.activeSektor === 'Semua' 
        ? this.validPoints 
        : this.validPoints.filter(p => p.sektor === this.activeSektor);

      filtered.forEach(point => {
        const marker = L.circleMarker([point.lat, point.lng], {
          radius: 10,
          fillColor: point.warna || '#0B57D0',
          color: '#ffffff',
          weight: 3,
          opacity: 1,
          fillOpacity: 0.9
        }).addTo(this.map);

        const katalogUrl = this.katalogUrl;
        const popupContent = `
          <div style="font-family: inherit; font-size: 12px; line-height: 1.4; min-width: 170px;">
            <span style="font-size: 9px; font-weight: 800; text-transform: uppercase; color: #0B57D0; display: block; margin-bottom: 2px;">
              ${point.sektor}
            </span>
            <strong style="font-size: 13px; color: #0f172a; display: block; margin-bottom: 4px;">
              ${point.nama}
            </strong>
            <span style="color: #059669; font-weight: 700; display: block; margin-bottom: 6px;">
              Est. Nilai: ${point.nilai}
            </span>
 main
              Lihat Katalog &rarr;
            </a>
          </div>
        `;

        marker.bindPopup(popupContent);
        marker.on('click', () => {
          this.selectedPoint = point;
        });

        this.markers.push(marker);
      });
    },
    filterSektor(sektor) {
      this.activeSektor = sektor;
      this.renderMarkers();
    },
    getCount(sektor) {
      if (sektor === 'Semua') return this.validPoints.length;
      return this.validPoints.filter(p => p.sektor === sektor).length;
    }
  }
}
</script>

