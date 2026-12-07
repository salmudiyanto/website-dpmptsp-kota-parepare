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
      @if(count($unduhan) > 0)
      <!-- Pencarian & filter kategori (diatur lewat JavaScript) -->
      <div id="filterUnduhan" class="hidden flex-col sm:flex-row gap-3 p-4 sm:p-5 border-b border-slate-100 bg-slate-50/60">
        <div class="relative flex-1">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
          <input type="search" id="cariUnduhan" autocomplete="off" placeholder="Cari formulir, SOP, atau panduan..." aria-label="Cari dokumen unduhan"
                 class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        <select id="kategoriUnduhan" aria-label="Filter kategori dokumen"
                class="h-11 px-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:w-56">
          <option value="">Semua kategori</option>
          @foreach(collect($unduhan)->pluck('kategori')->filter()->unique()->sort()->values() as $kat)
            <option value="{{ $kat }}">{{ $kat }}</option>
          @endforeach
        </select>
      </div>
      @endif
      <div class="divide-y divide-slate-100" id="daftarUnduhan">
        @forelse($unduhan as $index => $doc)
          <div data-unduhan-item data-kategori="{{ $doc['kategori'] }}" data-cari="{{ \Illuminate\Support\Str::lower($doc['judul'] . ' ' . $doc['kategori'] . ' ' . $doc['tipe']) }}" data-reveal="fade-up" data-reveal-delay="{{ ($index % 5) * 60 }}" class="p-5 sm:p-6 hover:bg-blue-50/40 transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            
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

      <div id="kosongUnduhan" class="hidden py-14 px-6 text-center">
        <p class="text-sm font-semibold text-slate-600">Dokumen tidak ditemukan.</p>
        <p class="mt-1 text-xs text-slate-400">Coba kata kunci lain atau pilih "Semua kategori".</p>
        <button type="button" id="resetUnduhan" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-blue-700 transition">Hapus pencarian</button>
      </div>

      <!-- Paginasi: 5 dokumen per halaman (diatur lewat JavaScript; tanpa JavaScript semua dokumen tetap tampil) -->
      <nav id="paginasiUnduhan" class="hidden border-t border-slate-100 bg-slate-50/60 px-4 sm:px-6 py-4 flex-col sm:flex-row items-center justify-between gap-3" aria-label="Halaman dokumen unduhan">
        <p id="infoUnduhan" class="text-xs text-slate-500" aria-live="polite"></p>
        <div id="tombolUnduhan" class="flex flex-wrap items-center justify-center gap-1.5"></div>
      </nav>
    </div>

  </div>
</section>

@push('scripts')
<script>
  // Dijalankan SETELAH Vue memasang #app (app.js). Vue membuat ulang DOM di dalam #app,
  // sehingga event listener yang dipasang sebelumnya akan hilang.
  function mulaiPaginasiUnduhan() {
    var PER_HALAMAN = 5;
    var daftar = document.getElementById('daftarUnduhan');
    var nav = document.getElementById('paginasiUnduhan');
    if (!daftar || !nav) { return; }

    var semua = Array.prototype.slice.call(daftar.querySelectorAll('[data-unduhan-item]'));
    if (semua.length === 0) { return; }

    var filterBox = document.getElementById('filterUnduhan');
    var inputCari = document.getElementById('cariUnduhan');
    var pilihKategori = document.getElementById('kategoriUnduhan');
    var kosong = document.getElementById('kosongUnduhan');
    var reset = document.getElementById('resetUnduhan');
    var info = document.getElementById('infoUnduhan');
    var wadah = document.getElementById('tombolUnduhan');

    var hasil = semua;   // dokumen yang cocok dengan pencarian dan kategori
    var aktif = 1;
    var timer = null;

    function total() { return Math.max(1, Math.ceil(hasil.length / PER_HALAMAN)); }

    function tombol(teks, label, halaman, opsi) {
      var b = document.createElement('button');
      b.type = 'button';
      b.textContent = teks;
      b.setAttribute('aria-label', label);
      var dasar = 'min-w-[2.25rem] h-9 px-3 rounded-xl text-xs sm:text-sm font-semibold transition ';
      if (opsi.aktif) {
        b.className = dasar + 'bg-[#0B57D0] text-white shadow-sm';
        b.setAttribute('aria-current', 'page');
      } else if (opsi.nonaktif) {
        b.className = dasar + 'bg-white border border-slate-200 text-slate-300 cursor-not-allowed';
        b.disabled = true;
      } else {
        b.className = dasar + 'bg-white border border-slate-200 text-slate-700 hover:bg-blue-50 hover:text-blue-700';
        b.addEventListener('click', function () { tampil(halaman, true); });
      }
      return b;
    }

    function nomorYangTampil() {
      // Halaman pertama, terakhir, dan sekitar halaman aktif; sisanya diringkas dengan "…"
      var daftarNomor = [];
      for (var i = 1; i <= total(); i++) {
        if (i === 1 || i === total() || Math.abs(i - aktif) <= 1) { daftarNomor.push(i); }
        else if (daftarNomor[daftarNomor.length - 1] !== '…') { daftarNomor.push('…'); }
      }
      return daftarNomor;
    }

    function tampil(halaman, gulir) {
      aktif = Math.max(1, Math.min(total(), halaman));
      var awal = (aktif - 1) * PER_HALAMAN;

      semua.forEach(function (el) { el.classList.add('hidden'); });
      hasil.forEach(function (el, i) {
        el.classList.toggle('hidden', i < awal || i >= awal + PER_HALAMAN);
      });

      kosong.classList.toggle('hidden', hasil.length > 0);
      var perluNav = hasil.length > PER_HALAMAN;
      nav.classList.toggle('hidden', !perluNav && hasil.length === semua.length);
      nav.classList.toggle('flex', perluNav || hasil.length !== semua.length);

      if (hasil.length === 0) {
        info.textContent = '0 dokumen cocok';
        wadah.innerHTML = '';
        return;
      }

      info.textContent = 'Menampilkan ' + (awal + 1) + '–' + Math.min(awal + PER_HALAMAN, hasil.length) + ' dari ' + hasil.length + ' dokumen' +
        (hasil.length !== semua.length ? ' (dari total ' + semua.length + ')' : '');

      wadah.innerHTML = '';
      if (perluNav) {
        wadah.appendChild(tombol('‹ Sebelumnya', 'Halaman sebelumnya', aktif - 1, { nonaktif: aktif === 1 }));
        nomorYangTampil().forEach(function (n) {
          if (n === '…') {
            var titik = document.createElement('span');
            titik.textContent = '…';
            titik.className = 'px-1 text-slate-400';
            wadah.appendChild(titik);
          } else {
            wadah.appendChild(tombol(String(n), 'Halaman ' + n, n, { aktif: n === aktif }));
          }
        });
        wadah.appendChild(tombol('Berikutnya ›', 'Halaman berikutnya', aktif + 1, { nonaktif: aktif === total() }));
      }

      // Bila bagian atas daftar sudah di luar layar, geser agar daftar baru terlihat dari awal
      if (gulir) {
        var atas = daftar.getBoundingClientRect().top;
        if (atas < 80) {
          window.scrollTo({ top: window.pageYOffset + atas - 100, behavior: 'smooth' });
        }
      }
    }

    function terapkanFilter() {
      // Semua kata kunci harus ada di judul/kategori/jenis file (tanpa membedakan huruf besar-kecil)
      var kata = (inputCari ? inputCari.value : '').toLowerCase().trim().split(/\s+/).filter(Boolean);
      var kategori = pilihKategori ? pilihKategori.value : '';

      hasil = semua.filter(function (el) {
        if (kategori && el.getAttribute('data-kategori') !== kategori) { return false; }
        var teks = el.getAttribute('data-cari') || '';
        return kata.every(function (k) { return teks.indexOf(k) !== -1; });
      });
      tampil(1, false);
    }

    if (filterBox) {
      filterBox.classList.remove('hidden');
      filterBox.classList.add('flex');
    }
    if (inputCari) {
      inputCari.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(terapkanFilter, 150);
      });
    }
    if (pilihKategori) { pilihKategori.addEventListener('change', terapkanFilter); }
    if (reset) {
      reset.addEventListener('click', function () {
        if (inputCari) { inputCari.value = ''; }
        if (pilihKategori) { pilihKategori.value = ''; }
        terapkanFilter();
        if (inputCari) { inputCari.focus(); }
      });
    }

    tampil(1, false);
  }

  (function () {
    function jalankan() { setTimeout(mulaiPaginasiUnduhan, 0); }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', jalankan);
    } else {
      jalankan();
    }
  })();
</script>
@endpush
