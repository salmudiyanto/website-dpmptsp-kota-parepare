@extends('layouts.app')

@section('title', 'Direktori Layanan & Portal Aplikasi - DPMPTSP Kota Parepare')
@section('meta_description', 'Direktori lengkap layanan perizinan berusaha OSS RBA, layanan perizinan non-berusaha La-SIAP Online, dan kanal pelayanan publik DPMPTSP Kota Parepare.')

@section('content')

  <x-page-header 
    title="Direktori Layanan & Portal Aplikasi" 
    subtitle="Akses seluruh sistem perizinan digital nasional dan daerah, standar operasional, serta kanal permohonan resmi dalam satu pintu."
    :breadcrumb="['Layanan' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      @php
        // Maklumat Pelayanan diatur dari Admin > Pengaturan Web; banner disembunyikan jika belum diisi
        $maklumat = \App\Models\SiteSetting::get('maklumat_pelayanan_data', []);
        $maklumat = is_array($maklumat) ? $maklumat : [];
        $mkJudul = trim((string) ($maklumat['judul'] ?? ''));
        $mkDeskripsi = trim((string) ($maklumat['deskripsi'] ?? ''));
        $mkFile = trim((string) ($maklumat['file'] ?? ''));
        // Tombol hanya tampil jika file PDF benar-benar ada
        if ($mkFile === '' || strpos($mkFile, '..') !== false || !file_exists(public_path($mkFile))) {
          $mkFile = '';
        }
      @endphp

      @if($mkJudul !== '' || $mkDeskripsi !== '')
      <!-- Maklumat Pelayanan Banner -->
      <div data-reveal="fade-up" class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white mb-14 shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <span class="text-xs font-bold text-amber-300 uppercase tracking-widest block mb-1">Maklumat Pelayanan</span>
          @if($mkJudul !== '')
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">{{ $mkJudul }}</h2>
          @endif
          @if($mkDeskripsi !== '')
            <p class="mt-2 text-xs sm:text-sm text-blue-100 max-w-2xl leading-relaxed">
              {{ $mkDeskripsi }}
            </p>
          @endif
        </div>
        @if($mkFile !== '')
        <div class="shrink-0">
          <a href="{{ asset($mkFile) }}" target="_blank" rel="noopener noreferrer" class="btn-sheen inline-flex items-center gap-2 bg-[#F9B219] hover:bg-[#e6a213] text-slate-900 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow transition">
            <span>Unduh SK Standar Pelayanan</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          </a>
        </div>
        @endif
      </div>
      @endif

      <!-- Grid Aplikasi -->
      @include('sections.layanan-aplikasi', ['showMoreLink' => false])

    </div>
  </div>

@endsection

