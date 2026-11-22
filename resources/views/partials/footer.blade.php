<!-- FOOTER & NEWSLETTER (Background Dark Slate-900 dengan Aksen Kuning #F9B219) -->
@php
  // Semua isi footer hanya dari database (Settings & Layanan Aplikasi); isian kosong disembunyikan.
  $footerAlamat = \App\Models\SiteSetting::get('instansi_alamat');
  $footerTelepon = \App\Models\SiteSetting::get('instansi_telepon');
  $footerEmail = \App\Models\SiteSetting::get('instansi_email');
  $footerJamLayanan = \App\Models\SiteSetting::getArray('instansi_jam_layanan');
  $footerJamSeninKamis = str_replace(['Senin – Kamis: ', 'Senin - Kamis: '], '', (string) ($footerJamLayanan['senin_kamis'] ?? ''));
  $footerJamJumat = str_replace(['Jumat: ', 'Jum\'at: '], '', (string) ($footerJamLayanan['jumat'] ?? ''));
  $footerDeskripsi = \App\Models\SiteSetting::get('instansi_deskripsi');
  $footerSosmed = array_filter(\App\Models\SiteSetting::getArray('instansi_sosmed'), function ($url) {
      return is_string($url) && trim($url) !== '';
  });
  $footerNewsletter = \App\Models\SiteSetting::getArray('newsletter_data');
  $footerSkmUrl = \App\Models\SiteSetting::getArray('skm_data')['url'] ?? null;

  // Tautan aplikasi layanan diambil dari menu Layanan Aplikasi admin
  // (tautan wa.me memakai nomor Settings; disembunyikan jika nomor kosong)
  $footerAplikasi = \App\Models\ServiceApp::active()->get()->map(function ($app) {
      $app->url = \App\Models\SiteSetting::resolveWhatsappUrl($app->url);
      return $app;
  })->filter(function ($app) {
      return !empty($app->url) && $app->url !== '#';
  });
  $footerAplikasiIzin = $footerAplikasi->where('kategori', 'Perizinan');
  $footerAplikasiAduan = $footerAplikasi->where('kategori', 'Pengaduan');
@endphp
<footer class="bg-slate-900 text-slate-300 relative overflow-hidden">
  
  <!-- Subtle decorative light effect -->
  <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>

  <!-- Newsletter Section (UI Mockup) -->
  <div class="border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-12 lg:py-16">
      <div data-reveal="fade-up" class="bg-gradient-to-r from-blue-900/60 to-slate-800/80 rounded-2xl md:rounded-3xl p-6 sm:p-10 border border-slate-700/60 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-8">
        
        <div class="max-w-xl text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold text-amber-300 bg-amber-400/10 border border-amber-400/20 mb-3">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
              <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
            </svg>
            <span>Warta & Informasi Terkini</span>
          </div>
          @if(!empty($footerNewsletter['judul']))
          <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight">
            {{ $footerNewsletter['judul'] }}
          </h3>
          @endif
          @if(!empty($footerNewsletter['deskripsi']))
          <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed">
            {{ $footerNewsletter['deskripsi'] }}
          </p>
          @endif
        </div>

        <!-- Form Newsletter Terhubung ke Database -->
        <div class="w-full lg:max-w-md">
          <form id="newsletterForm" onsubmit="submitNewsletter(event, this)" class="flex flex-col sm:flex-row gap-2.5">
            @csrf
            <div class="relative flex-1">
              <input 
                id="newsletterEmailInput"
                name="email"
                type="email" 
                required 
                placeholder="Masukkan alamat email Anda" 
                class="w-full px-4 py-3 sm:py-3.5 rounded-xl bg-slate-800/90 border border-slate-700 text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
              />
            </div>
            <button 
              type="submit" 
              class="btn-sheen inline-flex items-center justify-center gap-2 px-6 py-3 sm:py-3.5 rounded-xl bg-[#F9B219] hover:bg-[#e6a213] text-slate-900 font-bold text-sm shadow-md transition transform active:scale-95 shrink-0"
            >
              <span>Langganan</span>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
              </svg>
            </button>
          </form>
          <p id="newsletterSuccess" class="hidden mt-2 text-xs text-emerald-400 font-medium">
            ✓ Terima kasih! Alamat email Anda telah tercatat untuk berlangganan warta berita.
          </p>
          <script>
            function submitNewsletter(e, form) {
              e.preventDefault();
              const email = document.getElementById('newsletterEmailInput').value;
              fetch('{{ route('newsletter.subscribe') }}', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ email: email })
              }).then(function(res) {
                return res.json();
              }).then(function(data) {
                document.getElementById('newsletterSuccess').classList.remove('hidden');
                form.reset();
              }).catch(function() {
                document.getElementById('newsletterSuccess').classList.remove('hidden');
                form.reset();
              });
            }
          </script>
            ✓ Terima kasih! Alamat email Anda telah tercatat untuk berlangganan warta berita.
          </p>
          <span class="block mt-2 text-[11px] text-slate-400 text-center sm:text-left">
            * Kami menghormati privasi Anda. Bebas berhenti berlangganan kapan saja.
          </span>
        </div>

      </div>
    </div>
  </div>

  <!-- Main Footer Content -->
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-12 lg:py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8">
      
      <!-- Col 1 & 2: Identitas Instansi -->
      <div class="lg:col-span-2">
        <div class="flex items-center gap-3">
          <div class="h-12 w-14 bg-white/10 rounded-xl p-1 flex items-center justify-center overflow-hidden shrink-0 border border-white/20">
            <img 
              src="{{ asset('images/logo.png') }}" 
              alt="Logo DPMPTSP Parepare" 
              class="h-full w-full object-contain filter brightness-110"
            />
          </div>
          <div>
            <h4 class="text-lg font-extrabold tracking-tight text-white">DPMPTSP KOTA PAREPARE</h4>
            <p class="text-xs font-semibold text-amber-400 tracking-wider uppercase">Pemerintah Kota Parepare</p>
          </div>
        </div>

        @if($footerDeskripsi)
        <p class="mt-4 text-xs sm:text-sm text-slate-400 leading-relaxed max-w-sm">
          {{ $footerDeskripsi }}
        </p>
        @endif

        @if(count($footerSosmed) > 0)
        <!-- Social Media Links (dari Settings admin) -->
        <div class="mt-6 flex items-center gap-3">
          @if(!empty($footerSosmed['instagram']))
          <a href="{{ $footerSosmed['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram DPMPTSP" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white flex items-center justify-center transition border border-slate-700/80">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
          </a>
          @endif
          @if(!empty($footerSosmed['facebook']))
          <a href="{{ $footerSosmed['facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook DPMPTSP" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-blue-600 text-slate-300 hover:text-white flex items-center justify-center transition border border-slate-700/80">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
          </a>
          @endif
          @if(!empty($footerSosmed['youtube']))
          <a href="{{ $footerSosmed['youtube'] }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube DPMPTSP" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white flex items-center justify-center transition border border-slate-700/80">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
          @endif
        </div>
        @endif
      </div>

      <!-- Col 3: Navigasi Layanan -->
      <div>
        <h5 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-[#F9B219] pl-2.5">
          Perizinan
        </h5>
        <ul class="space-y-2.5 text-xs sm:text-[13px] text-slate-400">
          @foreach($footerAplikasiIzin as $app)
            <li><a href="{{ $app->url }}" @if(strpos($app->url, 'http') === 0) target="_blank" rel="noopener noreferrer" @endif class="hover:text-amber-400 transition">{{ $app->nama }}</a></li>
          @endforeach
          <li><a href="{{ url('/alur-perizinan') }}" class="hover:text-amber-400 transition">Alur Pelayanan</a></li>
          <li><a href="{{ url('/cek-persyaratan') }}" class="hover:text-amber-400 transition">Cek Persyaratan Izin</a></li>
          <li><a href="{{ url('/unduhan') }}" class="hover:text-amber-400 transition">Pusat Unduhan Formulir</a></li>
        </ul>
      </div>

      <!-- Col 4: Informasi & Investasi -->
      <div>
        <h5 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-blue-500 pl-2.5">
          Investasi & Info
        </h5>
        <ul class="space-y-2.5 text-xs sm:text-[13px] text-slate-400">
          <li><a href="{{ url('/tentang-kami') }}" class="hover:text-blue-400 transition">Profil & Tentang Kami</a></li>
          <li><a href="{{ url('/investasi') }}" class="hover:text-blue-400 transition">Peluang Investasi</a></li>
          <li><a href="{{ url('/investasi#peta') }}" class="hover:text-blue-400 transition">Peta Geospasial Potensi</a></li>
          <li><a href="{{ url('/berita') }}" class="hover:text-blue-400 transition">Berita & Pengumuman</a></li>
          <li><a href="{{ url('/faq') }}" class="hover:text-blue-400 transition">Tanya Jawab (FAQ)</a></li>
          <li><a href="{{ url('/pengaduan') }}" class="hover:text-blue-400 transition">Kanal Pengaduan</a></li>
          @foreach($footerAplikasiAduan as $app)
            <li><a href="{{ $app->url }}" @if(strpos($app->url, 'http') === 0) target="_blank" rel="noopener noreferrer" @endif class="hover:text-blue-400 transition">{{ $app->nama }}</a></li>
          @endforeach
          @if($footerSkmUrl)
            <li><a href="{{ $footerSkmUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-blue-400 transition">Survei Kepuasan (SKM)</a></li>
          @endif
        </ul>
      </div>

      <!-- Col 5: Kontak & Operasional -->
      <div>
        <h5 class="text-sm font-bold text-white uppercase tracking-wider mb-4 border-l-2 border-emerald-500 pl-2.5">
          Kantor Pelayanan
        </h5>
        <div class="space-y-3 text-xs sm:text-[13px] text-slate-400 leading-snug">
          @if($footerAlamat)
          <p class="flex items-start gap-2">
            <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>{{ $footerAlamat }}</span>
          </p>
          @endif
          @if($footerTelepon)
          <p class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <span>Telp: {{ $footerTelepon }}</span>
          </p>
          @endif
          @if($footerEmail)
          <p class="flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            <span>{{ $footerEmail }}</span>
          </p>
          @endif
          @if($footerJamSeninKamis !== '' || $footerJamJumat !== '' || !empty($footerJamLayanan['sabtu_minggu']))
          <div class="pt-2 border-t border-slate-800 text-[11px] text-slate-500">
            <span class="block text-slate-300 font-semibold mb-0.5">Jam Layanan MPP:</span>
            @if($footerJamSeninKamis !== '')
              Senin–Kamis {{ $footerJamSeninKamis }}<br>
            @endif
            @if($footerJamJumat !== '')
              Jumat {{ $footerJamJumat }}
            @endif
            @if(!empty($footerJamLayanan['sabtu_minggu']))
              <br><span class="text-amber-400">{{ $footerJamLayanan['sabtu_minggu'] }}</span>
            @endif
          </div>
          @endif
        </div>
      </div>

    </div>

    <!-- Statistik Pengunjung Portal (Hari Ini, Bulan Ini, Total Pengunjung) -->
    @php
      $visitorStats = class_exists(\App\Models\VisitorLog::class) 
          ? \App\Models\VisitorLog::getStats() 
          : ['hari_ini' => 0, 'bulan_ini' => 0, 'total' => 0];
    @endphp

    <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
      <div class="flex items-center gap-2">
        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
        <span class="font-semibold text-slate-300">Statistik Pengunjung Portal:</span>
      </div>

      <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-4 font-mono text-[11px] sm:text-xs">
        <div class="flex items-center gap-1.5 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-slate-700/60 shadow-sm">
          <span class="text-slate-400">Hari Ini:</span>
          <span class="font-bold text-emerald-400">{{ number_format($visitorStats['hari_ini'], 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center gap-1.5 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-slate-700/60 shadow-sm">
          <span class="text-slate-400">Bulan Ini:</span>
          <span class="font-bold text-blue-400">{{ number_format($visitorStats['bulan_ini'], 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center gap-1.5 bg-slate-800/80 px-3 py-1.5 rounded-lg border border-slate-700/60 shadow-sm">
          <span class="text-slate-400">Total Pengunjung:</span>
          <span class="font-bold text-amber-400">{{ number_format($visitorStats['total'], 0, ',', '.') }}</span>
        </div>
      </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="mt-12 pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 text-center sm:text-left">
      <p>© {{ date('Y') }} DPMPTSP Kota Parepare — Pemerintah Kota Parepare. Hak Cipta Dilindungi.</p>
      <div class="flex items-center gap-4">
        <a href="{{ url('/faq') }}" class="hover:text-slate-300 transition">Kebijakan Privasi</a>
        <span>•</span>
        <a href="{{ route('admin.login') }}" class="hover:text-amber-400 transition">Akses CMS</a>
        <span>•</span>
        <a href="#mainHeader" class="hover:text-amber-400 transition flex items-center gap-1">
          <span>Ke Atas</span>
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
        </a>
      </div>
    </div>
  </div>
</footer>

