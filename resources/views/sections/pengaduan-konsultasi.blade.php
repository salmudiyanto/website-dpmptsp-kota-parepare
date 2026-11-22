@php
  // Isi kartu hanya dari Settings admin (menu Pengaduan & Konsultasi); kartu tanpa judul tidak ditampilkan.
  $kartuPengaduan = \App\Models\SiteSetting::getArray('pengaduan_data');
  $kartuKonsultasi = \App\Models\SiteSetting::getArray('konsultasi_data');
  $adaPengaduan = !empty($kartuPengaduan['judul']);
  $adaKonsultasi = !empty($kartuKonsultasi['judul']);

  // Nomor WA selalu dari Settings admin; tombol disembunyikan jika belum diisi.
  // Teks pesan diambil dari isian "pesan"; data lama berupa URL wa.me tetap didukung.
  if (!empty($kartuKonsultasi['pesan'])) {
      $waKonsultasi = \App\Models\SiteSetting::whatsappLink($kartuKonsultasi['pesan']);
  } else {
      $waKonsultasi = \App\Models\SiteSetting::resolveWhatsappUrl($kartuKonsultasi['url'] ?? null) ?: \App\Models\SiteSetting::whatsappLink();
  }
  $waNomorTampil = \App\Models\SiteSetting::get('instansi_whatsapp');
@endphp

@if($adaPengaduan || $adaKonsultasi)
<!-- SECTION 13: PENGADUAN & KONSULTASI (SP4N-LAPOR! & WhatsApp Resmi) -->
<section id="pengaduan-konsultasi" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">

    <x-section-header
      badge="Kanal Partisipasi & Bantuan"
      badgeColor="blue"
      title="Pengaduan & Konsultasi Langsung"
      subtitle="Kami siap mendengar keluhan Anda melalui portal pengaduan resmi nasional dan menyediakan konsultasi perizinan langsung via WhatsApp."
    />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 mt-10">

      @if($adaPengaduan)
      <!-- Card 1: Pengaduan SP4N-LAPOR! -->
      <div data-reveal="fade-up" data-reveal-delay="0" class="spotlight-card bg-rose-50/50 rounded-3xl p-7 sm:p-9 border border-rose-100 flex flex-col justify-between hover:border-rose-300 hover:shadow-lg transition duration-200">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center shadow-md shadow-rose-600/20 mb-5">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>

          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-100 text-rose-700 mb-3">
            Saluran Aspirasi Resmi Nasional
          </span>

          <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            {{ $kartuPengaduan['judul'] }}
          </h3>

          @if(!empty($kartuPengaduan['deskripsi']))
          <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
            {{ $kartuPengaduan['deskripsi'] }}
          </p>
          @endif
        </div>

        @if(!empty($kartuPengaduan['url']) && !empty($kartuPengaduan['cta']))
        <div class="mt-8 pt-4">
          <a
            href="{{ $kartuPengaduan['url'] }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-sheen inline-flex items-center justify-center gap-2.5 w-full bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm px-6 py-3.5 rounded-xl shadow-md transition"
          >
            <span>{{ $kartuPengaduan['cta'] }}</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
          </a>
        </div>
        @endif
      </div>
      @endif

      @if($adaKonsultasi)
      <!-- Card 2: Konsultasi WhatsApp -->
      <div data-reveal="fade-up" data-reveal-delay="140" class="spotlight-card bg-emerald-50/50 rounded-3xl p-7 sm:p-9 border border-emerald-100 flex flex-col justify-between hover:border-emerald-300 hover:shadow-lg transition duration-200">
        <div>
          <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 mb-5">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/>
            </svg>
          </div>

          <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 mb-3">
            Bantuan Cepat Hari Kerja
          </span>

          <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            {{ $kartuKonsultasi['judul'] }}
          </h3>

          @if(!empty($kartuKonsultasi['deskripsi']))
          <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
            {{ $kartuKonsultasi['deskripsi'] }}
          </p>
          @endif
        </div>

        @if($waKonsultasi)
        <div class="mt-8 pt-4">
          <a
            href="{{ $waKonsultasi }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-sheen inline-flex items-center justify-center gap-2.5 w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-6 py-3.5 rounded-xl shadow-md transition"
          >
            <span>{{ !empty($kartuKonsultasi['cta']) ? $kartuKonsultasi['cta'] : 'Chat WhatsApp' }}@if($waNomorTampil) ({{ $waNomorTampil }})@endif</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
        </div>
        @endif
      </div>
      @endif

    </div>

  </div>
</section>
@endif
