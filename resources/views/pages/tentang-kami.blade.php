@extends('layouts.app')

@section('title', 'Tentang Kami & Profil Instansi — DPMPTSP Kota Parepare')
@section('meta_description', 'Profil lengkap Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Parepare. Dasar hukum, visi misi, tupoksi, bagan struktur organisasi, profil pejabat dan staf, fasilitas Mal Pelayanan Publik (MPP), serta komitmen Zona Integritas.')
@section('meta_keywords', 'Tentang DPMPTSP Parepare, Profil Pejabat DPMPTSP, Struktur Organisasi DPMPTSP Kota Parepare, Visi Misi DPMPTSP, MPP Kota Parepare, Dasar Hukum Pelayanan Perizinan')

@section('content')

  <!-- 1. PAGE HEADER COMPONENT -->
  <x-page-header 
    title="Tentang Kami & Profil Instansi" 
    subtitle="Mengenal lebih dekat peran, dasar regulasi, struktur organisasi, dan komitmen pelayanan terpadu satu pintu di Kota Parepare."
    :breadcrumb="['Tentang Kami' => '']"
  />

  <!-- 2. STICKY TOP SUB-NAVIGATION BAR (BALANCED & FULL WIDTH) -->
  <div class="sticky top-14 sm:top-16 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90 shadow-sm py-2.5 sm:py-3 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 flex items-center justify-between gap-4">
      
      <!-- Sub-Nav Pills Scrollable -->
      <nav id="aboutToc" class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto scrollbar-none py-0.5 text-xs font-bold text-slate-600 w-full lg:w-auto">
        <a href="#latar-belakang" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap bg-blue-50 text-blue-700 hover:bg-blue-100 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-blue-600 text-white text-[10px] font-extrabold flex items-center justify-center">1</span>
          <span>Latar Belakang</span>
        </a>
        <a href="#dasar-hukum" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">2</span>
          <span>Dasar Hukum</span>
        </a>
        <a href="#visi-misi" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">3</span>
          <span>Visi & Misi</span>
        </a>
        <a href="#tupoksi" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">4</span>
          <span>Tupoksi</span>
        </a>
        <a href="#struktur-organisasi" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">5</span>
          <span>Bagan & Pejabat</span>
        </a>
        <a href="#fasilitas-layanan" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">6</span>
          <span>Fasilitas</span>
        </a>
        <a href="#integritas-prestasi" class="toc-pill px-3.5 py-1.5 rounded-full transition whitespace-nowrap text-slate-600 hover:bg-slate-100 hover:text-slate-900 flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">7</span>
          <span>Integritas & Prestasi</span>
        </a>
      </nav>

      <!-- Quick Action Right (Hidden on mobile) -->
      @php $waHelpdesk = \App\Models\SiteSetting::whatsappLink(); @endphp
      @if($waHelpdesk)
      <div class="hidden xl:flex items-center gap-3 shrink-0">
        <a href="{{ $waHelpdesk }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-full border border-emerald-200 transition">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          <span>Helpdesk WhatsApp</span>
        </a>
      </div>
      @endif

    </div>
  </div>

  <!-- 3. MAIN CENTERED CONTENT CONTAINER -->
  <main class="py-12 sm:py-16 bg-slate-50/60 relative">
    <div class="max-w-6xl mx-auto px-4 sm:px-8 lg:px-12 space-y-20 sm:space-y-24">
      @php
        // Semua isi halaman hanya dari database (menu Tentang Kami); bagian kosong menampilkan pesan kosong.
        $latar = $about['latar_belakang'];
        $dasarHukum = $about['dasar_hukum'];
        $visiMisi = $about['visi_misi'];
        $daftarMisi = isset($visiMisi['misi']) && is_array($visiMisi['misi']) ? $visiMisi['misi'] : [];
        $tupoksi = $about['tupoksi'];
        $daftarFungsi = isset($tupoksi['fungsi']) && is_array($tupoksi['fungsi']) ? $tupoksi['fungsi'] : [];
        $struktur = $about['struktur'];
        $daftarPejabat = isset($struktur['pejabat']) && is_array($struktur['pejabat']) ? $struktur['pejabat'] : [];
        $daftarStaf = isset($struktur['staf']) && is_array($struktur['staf']) ? $struktur['staf'] : [];
        $fasilitas = $about['fasilitas'];
        $daftarFasilitas = isset($fasilitas['daftar']) && is_array($fasilitas['daftar']) ? $fasilitas['daftar'] : [];
        $integritas = $about['integritas'];
        $daftarPoin = isset($integritas['poin']) && is_array($integritas['poin']) ? $integritas['poin'] : [];
        $daftarPrestasi = isset($integritas['prestasi']) && is_array($integritas['prestasi']) ? $integritas['prestasi'] : [];
        $alamatKantor = \App\Models\SiteSetting::get('instansi_alamat');
        $statistikLatar = array_filter([
          'Tahun Berdiri' => $latar['tahun_berdiri'] ?? '',
          'Layanan Terpadu' => $latar['total_layanan'] ?? '',
          'Mitra Bergabung di MPP' => $latar['instansi_bergabung'] ?? '',
        ], function ($nilai) { return trim((string) $nilai) !== ''; });
        $paragrafLatar = array_filter(array_map('trim', explode("\n", (string) ($latar['teks'] ?? ''))));
        $pesanKosong = 'text-sm text-slate-500 bg-white rounded-2xl border border-dashed border-slate-300 p-6 text-center';
      @endphp

      <!-- ========================================================= -->
      <!-- BAGIAN 1: LATAR BELAKANG                                  -->
      <!-- ========================================================= -->
      <section id="latar-belakang" class="scroll-mt-28 space-y-6">
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
            01. Sejarah & Transformasi
          </span>
        </div>
        
        @if(empty($latar))
          <p class="{{ $pesanKosong }}">Belum ada data latar belakang.</p>
        @else
        <div class="space-y-2">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ $latar['judul'] ?? 'Latar Belakang' }}
          </h2>
          @if(!empty($latar['subjudul']))
          <p class="text-sm sm:text-base font-semibold text-blue-800">
            {{ $latar['subjudul'] }}
          </p>
          @endif
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm">
          @if(!empty($latar['gambar']))
          <!-- Hero Banner Image -->
          <div class="relative h-64 sm:h-96 w-full overflow-hidden bg-slate-900">
            <img
              src="{{ asset($latar['gambar']) }}"
              alt="Gedung MPP DPMPTSP Kota Parepare"
              class="w-full h-full object-cover"
              onerror="this.src='{{ asset('images/bg.webp') }}'"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-transparent"></div>

            <div class="absolute bottom-6 left-6 right-6 flex flex-wrap items-end justify-between gap-4 text-white">
              <div>
                <span class="text-xs uppercase tracking-widest text-amber-300 font-bold block mb-1">Gedung Pelayanan Terpadu</span>
                <h3 class="text-xl sm:text-3xl font-black tracking-tight">Mal Pelayanan Publik (MPP) Kota Parepare</h3>
                @if($alamatKantor)
                  <p class="text-xs sm:text-sm text-slate-200 mt-1">{{ $alamatKantor }}</p>
                @endif
              </div>
            </div>
          </div>
          @endif

          <div class="p-6 sm:p-10 space-y-8">
            @if(count($statistikLatar) > 0)
            <!-- Stat Highlights Bar -->
            @php $kolomStat = [1 => 'sm:grid-cols-1', 2 => 'sm:grid-cols-2', 3 => 'sm:grid-cols-3']; @endphp
            <div class="grid grid-cols-1 {{ $kolomStat[count($statistikLatar)] }} gap-4 p-5 rounded-2xl bg-gradient-to-r from-slate-50 to-blue-50/50 border border-slate-200 text-center">
              @foreach($statistikLatar as $labelStat => $nilaiStat)
              <div>
                <span class="block text-2xl sm:text-3xl font-black text-blue-700">{{ $nilaiStat }}</span>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $labelStat }}</span>
              </div>
              @endforeach
            </div>
            @endif

            <!-- Narration Text -->
            <div class="prose prose-slate max-w-none text-sm sm:text-base leading-relaxed text-slate-600 space-y-4">
              @foreach($paragrafLatar as $p)
                <p>{{ $p }}</p>
              @endforeach
            </div>
          </div>
        </div>
        @endif
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 2: DASAR HUKUM                                     -->
      <!-- ========================================================= -->
      <section id="dasar-hukum" class="scroll-mt-28 space-y-6">
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
            02. Landasan Yuridis
          </span>
        </div>

        <div class="space-y-2">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Dasar Hukum Penyelenggaraan Pelayanan
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
            Seluruh proses pendelegasian wewenang, verifikasi perizinan berusaha berbasis risiko (OSS RBA), dan standar operasional pelayanan DPMPTSP Kota Parepare berlandaskan regulasi perundang-undangan nasional dan daerah.
          </p>
        </div>

        @if(count($dasarHukum) === 0)
          <p class="{{ $pesanKosong }}">Belum ada data dasar hukum.</p>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
          @foreach($dasarHukum as $hukum)
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 hover:border-blue-400 hover:shadow-md transition flex flex-col justify-between group">
              <div>
                <div class="mb-3">
                  <span class="inline-block px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider
                    @if(($hukum['kategori'] ?? '') === 'Undang-Undang') bg-purple-50 text-purple-700 border border-purple-200
                    @elseif(($hukum['kategori'] ?? '') === 'Peraturan Pemerintah') bg-blue-50 text-blue-700 border border-blue-200
                    @elseif(($hukum['kategori'] ?? '') === 'Peraturan Daerah') bg-amber-50 text-amber-800 border border-amber-200
                    @else bg-slate-100 text-slate-700 border border-slate-200
                    @endif
                  ">
                    {{ $hukum['kategori'] ?? 'Regulasi' }}
                  </span>
                </div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-blue-700 transition leading-snug">
                  {{ $hukum['nomor'] ?? '' }}
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-600 mt-2.5 leading-relaxed">
                  {{ $hukum['tentang'] ?? '' }}
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 3: VISI, MISI, MOTO & MAKLUMAT                     -->
      <!-- ========================================================= -->
      <section id="visi-misi" class="scroll-mt-28 space-y-6">
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
            03. Arah Kebijakan
          </span>
        </div>

        <div class="space-y-2">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Visi, Misi & Moto Pelayanan
          </h2>
        </div>

        @if(empty($visiMisi['visi']) && count($daftarMisi) === 0 && empty($visiMisi['moto']) && empty($visiMisi['maklumat']))
          <p class="{{ $pesanKosong }}">Belum ada data visi dan misi.</p>
        @endif

        @if(!empty($visiMisi['visi']))
        <!-- Visi Box Highlight -->
        <div class="bg-gradient-to-br from-blue-900 via-blue-950 to-slate-900 rounded-3xl p-6 sm:p-10 text-white relative overflow-hidden shadow-lg">
          <div class="relative z-10 space-y-3">
            <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Visi Instansi</span>
            <blockquote class="text-lg sm:text-2xl font-extrabold leading-snug tracking-tight text-white">
              "{{ $visiMisi['visi'] }}"
            </blockquote>
          </div>
          <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
        </div>
        @endif

        @if(count($daftarMisi) > 0)
        <!-- 4 Misi Grid -->
        <div class="space-y-4">
          <h3 class="text-sm font-bold uppercase tracking-wider text-slate-600">Misi Pelayanan & Investasi</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($daftarMisi as $idx => $misi)
              <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 flex items-start gap-4 shadow-sm hover:border-blue-300 transition">
                <span class="w-8 h-8 rounded-xl bg-blue-600 text-white text-xs font-black flex items-center justify-center shrink-0 shadow-sm shadow-blue-600/30">
                  {{ $idx + 1 }}
                </span>
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium">
                  {{ $misi }}
                </p>
              </div>
            @endforeach
          </div>
        </div>
        @endif

        @if(!empty($visiMisi['moto']) || !empty($visiMisi['maklumat']))
        <!-- Moto & Maklumat Banner -->
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-3xl p-6 sm:p-8 border border-amber-200/90 flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="space-y-2 text-center md:text-left">
            @if(!empty($visiMisi['moto']))
            <span class="text-[11px] font-bold uppercase tracking-widest text-amber-800">Moto Pelayanan Kami</span>
            <h4 class="text-xl sm:text-2xl font-black text-amber-950 tracking-tight">
              "{{ $visiMisi['moto'] }}"
            </h4>
            @endif
            @if(!empty($visiMisi['maklumat']))
            <p class="text-xs sm:text-sm text-amber-900/80 max-w-2xl leading-relaxed">
              {{ $visiMisi['maklumat'] }}
            </p>
            @endif
          </div>
          <div class="shrink-0">
            <a href="{{ url('/unduhan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs sm:text-sm font-bold transition shadow-sm">
              <span>Unduh SK Standar</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </a>
          </div>
        </div>
        @endif
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 4: TUPOKSI                                         -->
      <!-- ========================================================= -->
      <section id="tupoksi" class="scroll-mt-28 space-y-6">
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
            04. Tanggung Jawab Operasional
          </span>
        </div>

        <div class="space-y-2">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Tugas Pokok & Fungsi (Tupoksi)
          </h2>
        </div>

        @if(empty($tupoksi['tugas_pokok']) && count($daftarFungsi) === 0)
          <p class="{{ $pesanKosong }}">Belum ada data tugas pokok dan fungsi.</p>
        @endif

        @if(!empty($tupoksi['tugas_pokok']))
        <!-- Tugas Pokok -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-3">
          <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Tugas Pokok Dinas</span>
          <p class="text-sm sm:text-base text-slate-800 leading-relaxed font-semibold">
            {{ $tupoksi['tugas_pokok'] }}
          </p>
        </div>
        @endif

        @if(count($daftarFungsi) > 0)
        <!-- 5 Fungsi Utama -->
        <div class="space-y-3">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-2">Fungsi Utama Dinas</span>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            @foreach($daftarFungsi as $f)
              <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 hover:border-blue-300 transition shadow-sm space-y-2 group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 text-xs font-black flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                    {{ !empty($f['nomor']) ? $f['nomor'] : str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                  </span>
                  <h3 class="text-sm sm:text-base font-bold text-slate-900">
                    {{ $f['judul'] ?? '' }}
                  </h3>
                </div>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed pl-11">
                  {{ $f['deskripsi'] ?? '' }}
                </p>
              </div>
            @endforeach
          </div>
        </div>
        @endif
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 5: STRUKTUR ORGANISASI & PROFIL PEJABAT            -->
      <!-- ========================================================= -->
      <section id="struktur-organisasi" class="scroll-mt-28 space-y-10">
        <div class="space-y-3">
          <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
              05. Struktur & Profil Pejabat
            </span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Struktur Organisasi & Profil Aparatur
          </h2>
          <p class="text-xs sm:text-sm text-slate-600 max-w-3xl leading-relaxed">
            Susunan bagan organisasi resmi, jajaran pejabat struktural dari Kepala Dinas hingga Kepala Seksi, serta daftar staf pelaksana pelayanan DPMPTSP Kota Parepare.
          </p>
        </div>

        @if(empty($struktur['bagan_gambar']) && count($daftarPejabat) === 0 && count($daftarStaf) === 0)
          <p class="{{ $pesanKosong }}">Belum ada data struktur organisasi.</p>
        @endif

        @if(!empty($struktur['bagan_gambar']))
        <!-- 1. Bagan Struktur Organisasi (Wide Centered) -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm space-y-4">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
              <h3 class="text-base font-extrabold text-slate-900">Bagan Struktur Organisasi DPMPTSP</h3>
              @if(!empty($struktur['bagan_keterangan']))
                <p class="text-xs text-slate-500 mt-0.5">{{ $struktur['bagan_keterangan'] }}</p>
              @endif
            </div>
            <a href="{{ asset($struktur['bagan_gambar']) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
              <span>Buka Gambar Penuh</span>
            </a>
          </div>

          <div class="w-full bg-slate-50 rounded-2xl border border-slate-200 p-4 sm:p-8 overflow-hidden flex items-center justify-center">
            <img
              src="{{ asset($struktur['bagan_gambar']) }}"
              alt="Bagan Struktur Organisasi DPMPTSP Kota Parepare"
              class="max-w-full h-auto object-contain rounded-xl shadow-sm max-h-[550px]"
              loading="lazy"
            />
          </div>
        </div>
        @endif

        @if(count($daftarPejabat) > 0)
        <!-- 2. Profil Pejabat Struktural (Kadis s/d Kasi - DENGAN FOTO) -->
        <div class="space-y-5">
          <div class="border-b border-slate-200 pb-3">
            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
              Profil Pejabat Struktural (Kepala Dinas s/d Kepala Seksi)
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Pimpinan dan pejabat pengawas urusan penanaman modal serta perizinan berusaha.</p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($daftarPejabat as $pejabat)
              <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:border-blue-400 hover:shadow-lg transition-all duration-200 flex flex-col justify-between group">
                <div>
                  <!-- Foto Pejabat -->
                  <div class="h-64 w-full bg-slate-900 overflow-hidden relative flex items-center justify-center">
                    <img 
                      src="{{ asset($pejabat['foto'] ?? 'images/pejabat/avatar-pejabat.svg') }}" 
                      alt="Foto {{ $pejabat['nama'] ?? '' }}" 
                      class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300"
                      loading="lazy"
                      onerror="this.src='{{ asset('images/pejabat/avatar-pejabat.svg') }}'"
                    />
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-transparent to-transparent"></div>
                    <span class="absolute bottom-3 left-4 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-blue-600 text-white shadow-sm">
                      {{ $pejabat['jabatan'] ?? '' }}
                    </span>
                  </div>

                  <!-- Identitas Pejabat -->
                  <div class="p-5">
                    <h4 class="text-base font-extrabold text-slate-900 group-hover:text-blue-700 transition leading-snug">
                      {{ $pejabat['nama'] ?? '' }}
                    </h4>
                    
                    <div class="mt-3 space-y-1.5 text-xs text-slate-500 border-t border-slate-100 pt-3">
                      @if(!empty($pejabat['nip']))
                        <p class="flex items-center justify-between">
                          <span class="text-slate-400">NIP:</span>
                          <span class="font-mono text-slate-700 font-semibold">{{ $pejabat['nip'] }}</span>
                        </p>
                      @endif
                      @if(!empty($pejabat['pangkat']))
                        <p class="flex items-center justify-between">
                          <span class="text-slate-400">Pangkat/Gol:</span>
                          <span class="text-slate-700 font-medium">{{ $pejabat['pangkat'] }}</span>
                        </p>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        @endif

        @if(count($daftarStaf) > 0)
        <!-- 3. Staf / Pelaksana (Di Bawah Kasi - NAMA & JABATAN SAJA TANPA FOTO) -->
        <div class="space-y-4">
          <div class="border-b border-slate-200 pb-3">
            <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
              Daftar Staf Pelaksana & Tenaga Fungsional
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Aparatur pendukung operasional loket, verifikasi perizinan, pengelolaan portal, dan customer care.</p>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                    <th class="py-3.5 px-4 w-12 text-center">No</th>
                    <th class="py-3.5 px-4">Nama Lengkap</th>
                    <th class="py-3.5 px-4">Jabatan / Peran</th>
                    <th class="py-3.5 px-4">Unit / Bidang Kerja</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                  @foreach($daftarStaf as $idx => $staf)
                    <tr class="hover:bg-slate-50/70 transition">
                      <td class="py-3.5 px-4 text-center font-mono text-slate-400">{{ $loop->iteration }}</td>
                      <td class="py-3.5 px-4 font-bold text-slate-900">{{ $staf['nama'] ?? '' }}</td>
                      <td class="py-3.5 px-4 text-slate-600">{{ $staf['jabatan'] ?? '' }}</td>
                      <td class="py-3.5 px-4">
                        @if(!empty($staf['unit']))
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                          {{ $staf['unit'] }}
                        </span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
        @endif
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 6: FASILITAS PELAYANAN                             -->
      <!-- ========================================================= -->
      <section id="fasilitas-layanan" class="scroll-mt-28 space-y-6">
        <div class="flex items-center gap-2">
          <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
            06. Sarana & Prasarana
          </span>
        </div>

        <div class="space-y-2">
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Sumber Daya & Fasilitas Layanan
          </h2>
        </div>

        @if(empty($fasilitas['sdm_info']) && count($daftarFasilitas) === 0)
          <p class="{{ $pesanKosong }}">Belum ada data sumber daya dan fasilitas.</p>
        @endif

        @if(!empty($fasilitas['sdm_info']))
        <!-- SDM Overview Banner -->
        <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-sm flex flex-col md:flex-row items-center gap-6">
          <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-extrabold text-white">Dukungan Sumber Daya Manusia Bersertifikasi</h3>
            <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
              {{ $fasilitas['sdm_info'] }}
            </p>
          </div>
        </div>
        @endif

        <!-- 6 Fasilitas Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach($daftarFasilitas as $fas)
            <div class="bg-white rounded-2xl p-6 border border-slate-200/90 hover:border-blue-300 hover:shadow-md transition flex flex-col justify-between group">
              <div class="space-y-3">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                  @if(($fas['ikon'] ?? '') === 'desktop')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                  @elseif(($fas['ikon'] ?? '') === 'office')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                  @elseif(($fas['ikon'] ?? '') === 'chat')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                  @elseif(($fas['ikon'] ?? '') === 'heart')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                  @elseif(($fas['ikon'] ?? '') === 'smile')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                  @endif
                </div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-blue-700 transition">
                  {{ $fas['nama'] ?? '' }}
                </h3>
                <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                  {{ $fas['deskripsi'] ?? '' }}
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- ========================================================= -->
      <!-- BAGIAN 7: INTEGRITAS & PRESTASI                           -->
      <!-- ========================================================= -->
      <section id="integritas-prestasi" class="scroll-mt-28 space-y-8">
        <div class="space-y-3">
          <div class="flex items-center gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold text-blue-700 bg-blue-50 border border-blue-200">
              07. Akuntabilitas & Prestasi
            </span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Komitmen Integritas & Catatan Prestasi
          </h2>
        </div>

        @if(empty($integritas['judul']) && empty($integritas['teks']) && count($daftarPoin) === 0 && count($daftarPrestasi) === 0)
          <p class="{{ $pesanKosong }}">Belum ada data integritas dan prestasi.</p>
        @endif

        @if(!empty($integritas['judul']) || !empty($integritas['teks']) || count($daftarPoin) > 0)
        <!-- Komitmen Zona Integritas (WBK/WBBM) -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-sm space-y-6">
          <div class="space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Deklarasi Zona Integritas</span>
            @if(!empty($integritas['judul']))
            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">
              {{ $integritas['judul'] }}
            </h3>
            @endif
            @if(!empty($integritas['teks']))
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-3xl">
              {{ $integritas['teks'] }}
            </p>
            @endif
          </div>

          @if(count($daftarPoin) > 0)
          <!-- 4 Poin Integritas -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
            @foreach($daftarPoin as $poin)
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </span>
                <p class="text-xs sm:text-[13px] text-slate-700 font-medium leading-relaxed">
                  {{ $poin }}
                </p>
              </div>
            @endforeach
          </div>
          @endif
        </div>
        @endif

        @if(count($daftarPrestasi) > 0)
        <!-- Prestasi & Penghargaan -->
        <div class="space-y-5">
          <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
            Deretan Prestasi & Penghargaan Kinerja Pelayanan
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
            @foreach($daftarPrestasi as $pres)
              <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-sm flex items-start gap-4 hover:border-amber-400 hover:shadow-md transition">
                <span class="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs sm:text-sm font-black shrink-0">
                  {{ $pres['tahun'] ?? '' }}
                </span>
                <div class="space-y-1">
                  <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">
                    {{ $pres['nama'] ?? '' }}
                  </h4>
                  <p class="text-xs font-semibold text-blue-700">
                    {{ $pres['pemberi'] ?? '' }}
                  </p>
                  <p class="text-xs text-slate-500 leading-relaxed mt-1">
                    {{ $pres['keterangan'] ?? '' }}
                  </p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        @endif
      </section>

    </div>
  </main>

  <!-- TOC Active Scroll Observer Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const sections = document.querySelectorAll('section[id]');
      const navLinks = document.querySelectorAll('#aboutToc a');

      function changeActiveToc() {
        let currentSectionId = '';
        const scrollPosition = window.scrollY + 140;

        sections.forEach((section) => {
          if (scrollPosition >= section.offsetTop) {
            currentSectionId = section.getAttribute('id');
          }
        });

        navLinks.forEach((link) => {
          const href = link.getAttribute('href').replace('#', '');
          const pillNumber = link.querySelector('span');

          if (href === currentSectionId) {
            link.classList.remove('text-slate-600', 'hover:bg-slate-100');
            link.classList.add('bg-blue-600', 'text-white', 'shadow-sm');
            if (pillNumber) {
              pillNumber.classList.remove('bg-slate-200', 'text-slate-700', 'bg-blue-600', 'text-white');
              pillNumber.classList.add('bg-white', 'text-blue-700');
            }
          } else {
            link.classList.remove('bg-blue-600', 'text-white', 'shadow-sm');
            link.classList.add('text-slate-600', 'hover:bg-slate-100');
            if (pillNumber) {
              pillNumber.classList.remove('bg-white', 'text-blue-700');
              pillNumber.classList.add('bg-slate-200', 'text-slate-700');
            }
          }
        });
      }

      window.addEventListener('scroll', changeActiveToc, { passive: true });
      changeActiveToc();
    });
  </script>

@endsection
