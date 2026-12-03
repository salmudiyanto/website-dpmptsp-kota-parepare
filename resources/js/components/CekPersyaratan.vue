<template>
  <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-9">
    <!-- Pesan kosong saat belum ada data izin di database -->
    <div v-if="items.length === 0" class="py-10 text-center text-sm text-slate-500">
      Belum ada data persyaratan izin.
    </div>

    <template v-else>
    <!-- Header Filter & Search -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
      <!-- Search Input -->
      <div class="relative flex-1 max-w-md">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </div>
        <input 
          v-model="searchQuery" 
          type="text" 
          placeholder="Ketik nama izin (cth: Dokter, Bangunan, Reklame)..." 
          class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
        />
      </div>

      <!-- Category Filter Pills -->
      <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
        <button 
          v-for="cat in categories" 
          :key="cat"
          @click="selectedCategory = cat"
          :class="[
            'px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-all duration-200',
            selectedCategory === cat 
              ? 'bg-[#0B57D0] text-white shadow-sm' 
              : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
          ]"
        >
          {{ cat }}
        </button>
      </div>
    </div>

    <!-- Main 2-Column Content -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-6">
      
      <!-- Left Column: Daftar Pilihan Izin (data-lenis-prevent agar scroll internal tidak bentrok dengan Lenis) -->
      <div data-lenis-prevent class="lg:col-span-5 max-h-[480px] overflow-y-auto pr-1">
        <div 
          v-if="filteredItems.length === 0" 
          class="p-8 text-center text-slate-400 text-xs sm:text-sm bg-slate-50 rounded-2xl"
        >
          Tidak ditemukan izin yang cocok dengan kata kunci pencarian.
        </div>

        <transition-group name="list-fade" tag="div" class="space-y-2.5">
          <div 
            v-for="item in filteredItems" 
            :key="item.id"
            @click="selectItem(item)"
            :class="[
              'p-4 rounded-2xl border cursor-pointer transition-all duration-200 text-left flex flex-col justify-between gap-2',
              selectedItem && selectedItem.id === item.id 
                ? 'bg-blue-50/70 border-blue-400 shadow-sm -translate-y-0.5' 
                : 'bg-slate-50/60 border-slate-200/80 hover:bg-white hover:border-blue-200'
            ]"
          >
            <div>
              <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-[10px] font-bold text-blue-700 bg-blue-100/60 px-2 py-0.5 rounded uppercase">
                  {{ getKategori(item) }}
                </span>
                <span class="text-[11px] font-medium text-slate-400">
                  ⏱ {{ item.durasi }}
                </span>
              </div>
              <h4 class="text-sm font-bold text-slate-900 line-clamp-2">
                {{ item.nama }}
              </h4>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-500 pt-2 border-t border-slate-200/50">
              <span>{{ item.syarat.length }} Syarat Berkas</span>
              <span class="text-emerald-600 font-semibold">{{ item.biaya }}</span>
            </div>
          </div>
        </transition-group>
      </div>

      <!-- Right Column: Detail Checklist & Persyaratan (7 Kolom pada LG) -->
      <div class="lg:col-span-7 bg-slate-50 rounded-2xl p-6 sm:p-7 border border-slate-200">
        <transition name="list-fade" mode="out-in">
          <div v-if="selectedItem" :key="selectedItem.id">
            <!-- Header Detail -->
            <div class="pb-4 border-b border-slate-200">
              <span class="text-xs font-bold text-blue-700 uppercase tracking-wide">
                Checklist Kelengkapan Dokumen
              </span>
              <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1">
                {{ selectedItem.nama }}
              </h3>

              <!-- Meta Info Badges -->
              <div class="mt-3 flex flex-wrap gap-2 text-xs">
                <span class="bg-white px-3 py-1 rounded-lg border border-slate-200 font-semibold text-slate-700">
                  Estimasi Waktu: <strong class="text-blue-700">{{ selectedItem.durasi }}</strong>
                </span>
                <span class="bg-white px-3 py-1 rounded-lg border border-slate-200 font-semibold text-slate-700">
                  Biaya Retribusi: <strong class="text-emerald-600">{{ selectedItem.biaya }}</strong>
                </span>
              </div>

              <!-- Dasar Hukum -->
              <p class="mt-2.5 text-[11px] text-slate-500 leading-snug">
                <strong>Dasar Hukum:</strong> {{ selectedItem.dasar_hukum }}
              </p>
            </div>

            <!-- Progress Bar Kelengkapan Mandiri -->
            <div class="my-4 p-3 bg-white rounded-xl border border-slate-200/80">
              <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                <span class="text-slate-700">Cek Mandiri Kesiapan Berkas Anda:</span>
                <span class="text-blue-700">{{ checkedCount }} dari {{ selectedItem.syarat.length }} Siap</span>
              </div>
              <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div 
                  class="bg-[#0B57D0] h-2 rounded-full transition-all duration-300"
                  :style="{ width: progressPercentage + '%' }"
                ></div>
              </div>
            </div>

            <!-- List Syarat Berkas Interaktif -->
            <div data-lenis-prevent class="space-y-2 mt-4 max-h-[220px] overflow-y-auto pr-1">
              <label 
                v-for="(syarat, idx) in selectedItem.syarat" 
                :key="idx"
                class="flex items-start gap-3 p-2.5 rounded-xl bg-white border border-slate-200/80 hover:border-blue-300 cursor-pointer transition select-none"
              >
                <input 
                  type="checkbox" 
                  v-model="checkedItems[idx]"
                  class="mt-1 w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300 cursor-pointer"
                />
                <span 
                  :class="[
                    'text-xs leading-relaxed',
                    checkedItems[idx] ? 'text-slate-400 line-through' : 'text-slate-700 font-medium'
                  ]"
                >
                  {{ syarat }}
                </span>
              </label>
            </div>

            <!-- Bottom Action Buttons -->
            <div class="mt-6 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
              <a 
                v-if="selectedItem.formulir_unduh_url"
                :href="selectedItem.formulir_unduh_url" 
                class="btn-sheen inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-white bg-[#0B57D0] hover:bg-[#0842A0] px-4 py-2.5 rounded-xl shadow-sm transition"
              >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Akses Berkas / Formulir Terkait</span>
              </a>

              <a
                v-if="waUrl"
                :href="waUrl"
                target="_blank"
                rel="noopener noreferrer" 
                class="text-xs font-semibold text-slate-600 hover:text-blue-700 transition"
              >
                Tanya Petugas via WA →
              </a>
            </div>

          </div>

          <div v-else key="empty" class="h-full flex items-center justify-center p-8 text-center text-slate-400">
            Pilih salah satu izin di kolom sebelah kiri untuk melihat checklist persyaratan lengkap.
          </div>
        </transition>
      </div>

    </div>
    </template>
  </div>
</template>

<script>
export default {
  name: 'CekPersyaratan',
  props: {
    items: {
      type: Array,
      required: true,
      default: () => []
    },
    // Tautan WhatsApp helpdesk (dari Settings admin). Kosong = tautan disembunyikan.
    waUrl: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      searchQuery: '',
      selectedCategory: 'Semua',
      selectedItem: null,
      checkedItems: {}
    }
  },
  computed: {
    categories() {
      const cats = ['Semua'];
      this.items.forEach(item => {
        const kategori = this.getKategori(item);
        if (kategori && !cats.includes(kategori)) {
          cats.push(kategori);
        }
      });
      return cats;
    },
    filteredItems() {
      return this.items.filter(item => {
        const matchesCat = this.selectedCategory === 'Semua' || this.getKategori(item) === this.selectedCategory;
        const matchesQuery = this.searchQuery === '' || 
          item.nama.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
          (item.singkatan || '').toLowerCase().includes(this.searchQuery.toLowerCase()) ||
          this.getKategori(item).toLowerCase().includes(this.searchQuery.toLowerCase());
        return matchesCat && matchesQuery;
      });
    },
    checkedCount() {
      if (!this.selectedItem) return 0;
      let count = 0;
      for (let i = 0; i < this.selectedItem.syarat.length; i++) {
        if (this.checkedItems[i]) count++;
      }
      return count;
    },
    progressPercentage() {
      if (!this.selectedItem || this.selectedItem.syarat.length === 0) return 0;
      return Math.round((this.checkedCount / this.selectedItem.syarat.length) * 100);
    }
  },
  watch: {
    selectedItem() {
      this.checkedItems = {};
    }
  },
  created() {
    if (this.items && this.items.length > 0) {
      this.selectedItem = this.items[0];
    }
  },
  methods: {
    // Label kategori = nama dinas OPD (fallback ke field kategori jika ada)
    getKategori(item) {
      return item.nama_opd || item.kategori || '';
    },
    selectItem(item) {
      this.selectedItem = item;
    }
  }
}
</script>
