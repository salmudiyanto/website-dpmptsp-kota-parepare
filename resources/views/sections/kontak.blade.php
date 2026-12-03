@php
  // Semua data kontak hanya dari menu Settings admin; isian kosong disembunyikan.
  $kontakNamaLengkap = \App\Models\SiteSetting::get('instansi_nama_lengkap');
  $kontakNama = \App\Models\SiteSetting::get('instansi_nama');
  $kontakAlamat = \App\Models\SiteSetting::get('instansi_alamat');
  $kontakTelepon = \App\Models\SiteSetting::get('instansi_telepon');
  $kontakTeleponLink = \App\Models\SiteSetting::teleponLink();
  $kontakEmail = \App\Models\SiteSetting::get('instansi_email');
  $kontakJam = \App\Models\SiteSetting::getArray('instansi_jam_layanan');
  $kontakKoordinat = \App\Models\SiteSetting::koordinatKantor();
  $adaJam = !empty($kontakJam['senin_kamis']) || !empty($kontakJam['jumat']) || !empty($kontakJam['sabtu_minggu']);

  // Data JSON-LD hanya berisi isian yang sudah diisi admin
  $schemaKontak = [
    '@context' => 'https://schema.org',
    '@type' => 'GovernmentOrganization',
    'url' => url('/'),
    'logo' => asset('images/logo.png'),
  ];
  if ($kontakNamaLengkap) { $schemaKontak['name'] = $kontakNamaLengkap; }
  if ($kontakNama) { $schemaKontak['alternateName'] = $kontakNama; }
  if ($kontakAlamat) { $schemaKontak['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $kontakAlamat, 'addressCountry' => 'ID']; }
  if ($kontakTelepon) { $schemaKontak['telephone'] = $kontakTelepon; }
  if ($kontakEmail) { $schemaKontak['email'] = $kontakEmail; }
  if ($kontakKoordinat) { $schemaKontak['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $kontakKoordinat['lat'], 'longitude' => $kontakKoordinat['lng']]; }
@endphp

<!-- SECTION 15: KONTAK & LOKASI KANTOR (2 Kolom Info + Peta Lokasi) -->
<section id="kontak" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">

    <x-section-header
      badge="Pusat Informasi & Pelayanan"
      badgeColor="emerald"
      title="Kontak & Lokasi Mall Pelayanan Publik"
      subtitle="Kunjungi kantor dinas kami untuk mendapatkan asistensi langsung atau hubungi saluran informasi resmi."
    />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start mt-12">

      <!-- Kolom Kiri: Rincian Kontak & Jam Pelayanan -->
      <div data-reveal="fade-right" class="lg:col-span-5 space-y-6">

        @if(!$kontakAlamat && !$kontakTelepon && !$kontakEmail && !$adaJam)
          <p class="text-sm text-slate-500 bg-slate-50 rounded-2xl border border-dashed border-slate-300 p-6 text-center">Belum ada data kontak.</p>
        @endif

        @if($kontakAlamat)
        <!-- Kartu Alamat -->
        <div class="spotlight-card bg-slate-50 rounded-2xl p-6 border border-slate-200">
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
              <h4 class="text-base font-bold text-slate-900">Alamat Kantor Pelayanan</h4>
              <p class="mt-1 text-xs sm:text-sm text-slate-600 leading-relaxed">
                {{ $kontakAlamat }}
              </p>
            </div>
          </div>
        </div>
        @endif

        @if($kontakTelepon || $kontakEmail)
        <!-- Kartu Telepon & Email -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          @if($kontakTelepon)
          <div class="spotlight-card bg-slate-50 rounded-2xl p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Telepon Dinas</span>
            <a href="{{ $kontakTeleponLink }}" class="text-sm font-bold text-slate-900 hover:text-blue-700 transition">
              {{ $kontakTelepon }}
            </a>
          </div>
          @endif
          @if($kontakEmail)
          <div class="spotlight-card bg-slate-50 rounded-2xl p-5 border border-slate-200">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Surat Elektronik</span>
            <a href="mailto:{{ $kontakEmail }}" class="text-xs font-bold text-slate-900 hover:text-blue-700 transition truncate block">
              {{ $kontakEmail }}
            </a>
          </div>
          @endif
        </div>
        @endif

        @if($adaJam)
        <!-- Kartu Jam Layanan -->
        <div class="spotlight-card bg-slate-50 rounded-2xl p-6 border border-slate-200">
          <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3 flex items-center gap-2">
            <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Jam Operasional Pelayanan MPP</span>
          </h4>
          <ul class="space-y-2 text-xs sm:text-[13px] text-slate-600">
            @if(!empty($kontakJam['senin_kamis']))
            <li class="flex items-center justify-between border-b border-slate-200/60 pb-1.5">
              <span>Senin – Kamis</span>
              <span class="font-bold text-slate-900">{{ str_replace(['Senin – Kamis: ', 'Senin - Kamis: '], '', $kontakJam['senin_kamis']) }}</span>
            </li>
            @endif
            @if(!empty($kontakJam['jumat']))
            <li class="flex items-center justify-between border-b border-slate-200/60 pb-1.5">
              <span>Jumat</span>
              <span class="font-bold text-slate-900">{{ str_replace(['Jumat: ', 'Jum\'at: '], '', $kontakJam['jumat']) }}</span>
            </li>
            @endif
            @if(!empty($kontakJam['sabtu_minggu']))
            <li class="flex items-center justify-between border-b border-slate-200/60 pb-1.5">
              <span>Sabtu – Minggu</span>
              <span class="font-bold text-amber-600">{{ str_replace(['Sabtu & Minggu: ', 'Sabtu - Minggu: '], '', $kontakJam['sabtu_minggu']) }}</span>
            </li>
            @endif
            @if(!empty($kontakJam['istirahat']))
            <li class="text-[11px] text-slate-500 pt-1">
              * Istirahat: {{ str_replace('Istirahat: ', '', $kontakJam['istirahat']) }}
            </li>
            @endif
            @if(!empty($kontakJam['keterangan']))
            <li class="text-[11px] text-slate-500 italic">
              {{ $kontakJam['keterangan'] }}
            </li>
            @endif
          </ul>
        </div>
        @endif

      </div>

      <!-- Kolom Kanan: Peta Interaktif Lokasi Kantor MPP Parepare -->
      <div data-reveal="fade-left" class="lg:col-span-7">
        @if($kontakKoordinat)
        <div class="bg-slate-100 rounded-3xl overflow-hidden border border-slate-200 shadow-md relative h-[420px]">
          <!-- Peta Leaflet Container -->
          <div id="officeMap" data-lenis-prevent class="w-full h-full z-0"
               data-lat="{{ $kontakKoordinat['lat'] }}"
               data-lng="{{ $kontakKoordinat['lng'] }}"
               data-nama="{{ $kontakNama }}"
               data-alamat="{{ $kontakAlamat }}"></div>

          <!-- Floating Info Card -->
          <div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:max-w-xs bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-lg border border-white/80 z-10 text-xs">
            <span class="font-bold text-slate-900 block mb-0.5">Mall Pelayanan Publik Parepare</span>
            <p class="text-slate-600 leading-tight">Gedung Pusat Pelayanan Terpadu Satu Pintu Kota Parepare.</p>
            <a
              href="https://www.google.com/maps/search/?api=1&query={{ $kontakKoordinat['lat'] }},{{ $kontakKoordinat['lng'] }}"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-1 text-blue-700 font-bold mt-2 hover:underline"
            >
              <span>Buka di Google Maps</span>
              <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
          </div>
        </div>
        @else
        <p class="text-sm text-slate-500 bg-slate-50 rounded-3xl border border-dashed border-slate-300 p-10 text-center">Lokasi kantor pada peta belum tersedia.</p>
        @endif
      </div>

    </div>

  </div>
</section>

<!-- JSON-LD GovernmentOrganization Schema (hanya isian yang sudah diatur admin) -->
@push('schema')
<script type="application/ld+json">
{!! json_encode($schemaKontak, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@if($kontakKoordinat)
<!-- Inisialisasi Peta Lokasi Kantor dengan Leaflet (Lazy on Viewport) -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let mapInitialized = false;

    function initOfficeMap() {
      const container = document.getElementById('officeMap');
      if (!container || mapInitialized || typeof L === 'undefined') return;

      const rect = container.getBoundingClientRect();
      if (rect.top <= window.innerHeight + 200) {
        mapInitialized = true;
        const lat = parseFloat(container.dataset.lat);
        const lng = parseFloat(container.dataset.lng);

        const map = L.map('officeMap', {
          scrollWheelZoom: false
        }).setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Isi popup dibuat sebagai teks (bukan HTML) agar aman dari isian admin
        const popup = document.createElement('div');
        const judul = document.createElement('b');
        judul.textContent = 'Mall Pelayanan Publik (MPP)';
        popup.appendChild(judul);
        [container.dataset.nama, container.dataset.alamat].forEach(function (baris) {
          if (baris) {
            popup.appendChild(document.createElement('br'));
            popup.appendChild(document.createTextNode(baris));
          }
        });

        L.marker([lat, lng])
          .addTo(map)
          .bindPopup(popup)
          .openPopup();
      }
    }

    window.addEventListener('scroll', initOfficeMap);
    initOfficeMap();
  });
</script>
@endif
