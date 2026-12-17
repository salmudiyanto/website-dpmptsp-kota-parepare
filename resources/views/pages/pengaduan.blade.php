@extends('layouts.app')

@section('title', 'Layanan Pengaduan, Statistik & Tindak Lanjut - DPMPTSP Kota Parepare')
@section('meta_description', 'Sampaikan pengaduan dan aspirasi pelayanan perizinan DPMPTSP Kota Parepare, serta pantau statistik dan status tindak lanjut pengaduan secara transparan.')

@section('content')

  <x-page-header 
    title="Layanan Pengaduan & Aspirasi" 
    subtitle="Kami berkomitmen memberikan pelayanan prima, transparan, dan berintegritas. Sampaikan kendala atau saran Anda, dan tim kami akan segera menindaklanjuti."
    :breadcrumb="['Pengaduan' => '']"
  />

  <div class="py-12 sm:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 space-y-16">

      <!-- Navigasi cepat antar bagian halaman -->
      <nav aria-label="Bagian halaman pengaduan" class="-mb-8 flex flex-wrap gap-2">
        <a href="#form-pengaduan" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 transition">Formulir Pengaduan</a>
        <a href="#statistik-pengaduan" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 transition">Statistik</a>
        <a href="#tindak-lanjut" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:border-blue-300 hover:text-blue-700 transition">Tindak Lanjut</a>
      </nav>
      
      <!-- SECTION UTAMA: FORMULIR PENGADUAN & PANDUAN RINGKAS -->
      <section id="form-pengaduan" class="relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
          
          <!-- Kolom Kiri: Formulir Pengisian Aduan -->
          <div data-reveal="fade-right" class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm relative">
            <div class="mb-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-50 text-rose-600 border border-rose-200/60 mb-2">
                <svg class="w-3.5 h-3.5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                Formulir Pengaduan Pelayanan
              </span>
              <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Sampaikan Aduan atau Aspirasi
              </h2>
              <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Isi data di bawah dengan benar. Tanggapan resmi dari dinas akan kami kirimkan ke kontak (Email atau WhatsApp) Anda.
              </p>
            </div>

            <!-- Pesan Sukses -->
            @if(session('success_aduan'))
              <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 animate-fade-in">
                <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                  </svg>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-emerald-900">Pengaduan Berhasil Dikirim!</h4>
                  <p class="text-xs sm:text-sm text-emerald-800 mt-0.5 leading-relaxed">
                    {{ session('success_aduan') }}
                  </p>
                </div>
              </div>
            @endif

            <!-- Pesan Error Validasi -->
            @if(isset($errors) && $errors->any())
              <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1">
                <div class="font-bold flex items-center gap-1.5 mb-1 text-rose-900">
                  <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                  <span>Mohon periksa isian formulir:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 pl-1">
                  @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <!-- Form -->
            <form action="{{ route('pengaduan.store') }}" method="POST" class="space-y-5">
              @csrf

              <!-- 1. Nama Lengkap -->
              <div>
                <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                  Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input 
                  type="text" 
                  id="nama_lengkap" 
                  name="nama_lengkap" 
                  value="{{ old('nama_lengkap') }}" 
                  required
                  placeholder="Masukkan nama lengkap Anda..."
                  class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                >
              </div>

              <!-- 2. Kontak Balasan: Email & WhatsApp (Grid 2 Kolom) -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Kontak Balasan <span class="text-rose-500">*</span>
                  </label>
                  <span class="text-[11px] font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">
                    Wajib isi salah satu / keduanya
                  </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <!-- Email Input -->
                  <div>
                    <label for="email" class="block text-xs font-semibold text-slate-500 mb-1">
                      Alamat Email
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                      </div>
                      <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="contoh@domain.com"
                        class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                      >
                    </div>
                  </div>

                  <!-- WhatsApp Input -->
                  <div>
                    <label for="whatsapp" class="block text-xs font-semibold text-slate-500 mb-1">
                      Nomor WhatsApp
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-emerald-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/></svg>
                      </div>
                      <input 
                        type="text" 
                        id="whatsapp" 
                        name="whatsapp" 
                        value="{{ old('whatsapp') }}" 
                        placeholder="08123456789"
                        class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                      >
                    </div>
                  </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-1.5">
                  Jawaban resmi akan dikirim otomatis ke WhatsApp atau Email yang Anda cantumkan di atas.
                </p>
              </div>

              <!-- 3. Isi Pengaduan -->
              <div>
                <label for="isi_aduan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                  Uraian Pengaduan / Aspirasi <span class="text-rose-500">*</span>
                </label>
                <textarea 
                  id="isi_aduan" 
                  name="isi_aduan" 
                  rows="5" 
                  required
                  placeholder="Jelaskan secara rinci kronologi, lokasi loket/layanan, jenis perizinan, atau kendala yang Anda alami..."
                  class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm leading-relaxed"
                >{{ old('isi_aduan') }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1">Uraikan secara jelas dan santun agar memudahkan tim verifikasi menindaklanjuti.</p>
              </div>

              <!-- Tombol Submit -->
              <div class="pt-2">
                <button 
                  type="submit" 
                  class="btn-sheen w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-600/20 hover:shadow-lg transition-all"
                >
                  <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                  </svg>
                  <span>Kirim Pengaduan Sekarang</span>
                </button>
              </div>
            </form>
          </div>

          <!-- Kolom Kanan: Panduan, Standar Layanan & Alternatif Saluran -->
          <div data-reveal="fade-left" class="lg:col-span-5 space-y-6">
            
            @php
              // Isi kartu samping hanya dari Settings admin (menu Halaman Pengaduan); bagian kosong disembunyikan
              $halPengaduan = \App\Models\SiteSetting::getArray('pengaduan_halaman_data');
              $alurAduan = array_values(array_filter(isset($halPengaduan['alur']) && is_array($halPengaduan['alur']) ? $halPengaduan['alur'] : [], function ($langkah) {
                  return is_array($langkah) && trim((string) ($langkah['judul'] ?? '')) !== '';
              }));
              $standarRespons = trim((string) ($halPengaduan['standar_respons'] ?? ''));
              $laporDeskripsi = trim((string) ($halPengaduan['lapor_deskripsi'] ?? ''));
              $laporUrl = trim((string) (\App\Models\SiteSetting::getArray('pengaduan_data')['url'] ?? ''));
            @endphp

            @if(count($alurAduan) > 0 || $standarRespons !== '')
            <!-- Kartu Alur Penanganan Aduan -->
            <div class="bg-gradient-to-br from-blue-900 to-slate-900 rounded-3xl p-7 text-white shadow-xl relative overflow-hidden">
              <div class="absolute top-0 right-0 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>

              <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-400/20 mb-4">
                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
                </svg>
                <span>Komitmen Layanan</span>
              </div>

              @if(count($alurAduan) > 0)
              <h3 class="text-xl font-bold tracking-tight text-white mb-4">
                Alur Tindak Lanjut Pengaduan
              </h3>

              <div class="space-y-4 text-xs sm:text-[13px] text-slate-300">
                @foreach($alurAduan as $langkah)
                <div class="flex items-start gap-3">
                  <div class="w-6 h-6 rounded-full bg-blue-600/40 text-blue-300 border border-blue-400/30 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">{{ $loop->iteration }}</div>
                  <div>
                    <strong class="text-white block">{{ $langkah['judul'] }}</strong>
                    {{ $langkah['deskripsi'] ?? '' }}
                  </div>
                </div>
                @endforeach
              </div>
              @endif

              @if($standarRespons !== '')
              <div class="mt-6 pt-5 border-t border-slate-700/60 flex items-center justify-between text-xs text-slate-400">
                <span>Standar Respons Pelayanan:</span>
                <span class="font-bold text-amber-400">{{ $standarRespons }}</span>
              </div>
              @endif
            </div>
            @endif

            @if($laporUrl !== '')
            <!-- Kartu Alternatif Saluran Nasional (SP4N-LAPOR!) -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-slate-900">Saluran SP4N-LAPOR! Nasional</h4>
                  <p class="text-xs text-slate-500">Portal Pengaduan Pelayanan Publik Nasional</p>
                </div>
              </div>
              @if($laporDeskripsi !== '')
              <p class="text-xs text-slate-600 leading-relaxed">
                {{ $laporDeskripsi }}
              </p>
              @endif
              <a 
                href="{{ $laporUrl }}" 
                target="_blank" 
                rel="noopener noreferrer" 
                class="inline-flex items-center gap-2 text-xs font-bold text-rose-600 hover:text-rose-700 hover:underline"
              >
                <span>Buka Portal SP4N-LAPOR!</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
              </a>
            </div>
            @endif


            <!-- Kartu Layanan Konsultasi Cepat (WhatsApp) -->
            <div class="bg-emerald-50/70 rounded-3xl p-6 sm:p-7 border border-emerald-200/80 shadow-sm space-y-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/></svg>
                </div>
                <div>
                  <h4 class="text-sm font-bold text-slate-900">Perlu Konsultasi Cepat?</h4>
                  <p class="text-xs text-slate-500">Hotline Bantuan Hari Kerja</p>
                </div>
              </div>
              <p class="text-xs text-slate-600 leading-relaxed">
                Untuk pertanyaan teknis perizinan berusaha atau panduan aplikasi, Anda dapat chat langsung dengan petugas loket informasi MPP Parepare.
              </p>
              @php
                $waNumber = \App\Models\SiteSetting::get('instansi_whatsapp');
                $waUrl = \App\Models\SiteSetting::whatsappLink();
              @endphp
              @if($waUrl)
              <a
                href="{{ $waUrl }}"
                target="_blank" 
                rel="noopener noreferrer" 
                class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 hover:text-emerald-800 hover:underline"
              >
                <span>Chat Petugas Hotline ({{ $waNumber }})</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
              </a>
              @endif
            </div>

          </div>

        </div>
      </section>

      <!-- SECTION: STATISTIK & TINDAK LANJUT PENGADUAN -->
      @include('sections.tindak-lanjut-pengaduan')

      <!-- SECTION KEDUA: INFORMASI KANTOR, JAM PELAYANAN MPP & PETA LOKASI -->
      <section id="informasi-kantor" class="pt-8 border-t border-slate-200">
        @include('sections.kontak')
      </section>

    </div>
  </div>

@endsection
