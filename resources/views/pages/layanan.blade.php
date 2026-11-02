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
      
      <!-- Maklumat Pelayanan Banner -->
      <div data-reveal="fade-up" class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white mb-14 shadow-md flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <span class="text-xs font-bold text-amber-300 uppercase tracking-widest block mb-1">Maklumat Pelayanan</span>
          <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">"Melayani dengan Hati, Cepat, Tepat, dan Berintegritas"</h2>
          <p class="mt-2 text-xs sm:text-sm text-blue-100 max-w-2xl leading-relaxed">
            Kami aparatur DPMPTSP Kota Parepare menyatakan sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan siap menerima sanksi apabila terjadi penyimpangan.
          </p>
        </div>
        <div class="shrink-0">
          <a href="{{ url('/unduhan') }}" class="btn-sheen inline-flex items-center gap-2 bg-[#F9B219] hover:bg-[#e6a213] text-slate-900 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow transition">
            <span>Unduh SK Standar Pelayanan</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          </a>
        </div>
      </div>

      <!-- Grid Aplikasi -->
      @include('sections.layanan-aplikasi')

      <!-- CTA Jalur Alur & Syarat -->
      <div data-reveal="fade-up" class="mt-16 bg-slate-50 rounded-3xl p-8 sm:p-12 border border-slate-200 text-center max-w-4xl mx-auto">
        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">Perlu Mengetahui Dokumen Persyaratan?</h3>
        <p class="mt-2 text-xs sm:text-sm text-slate-600 max-w-xl mx-auto">
          Gunakan fitur Pengecek Persyaratan Mandiri untuk mengetahui berkas apa saja yang harus disiapkan sebelum mengajukan permohonan.
        </p>
        <div class="mt-6 flex flex-wrap justify-center gap-4">
          <a href="{{ url('/cek-persyaratan') }}" class="btn-sheen inline-flex items-center gap-2 bg-[#0B57D0] hover:bg-[#0842A0] text-white px-6 py-3 rounded-xl font-semibold text-sm shadow transition">
            <span>Cek Persyaratan Izin Sekarang</span>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
          </a>
          <a href="{{ url('/alur-perizinan') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 px-6 py-3 rounded-xl font-semibold text-sm transition">
            <span>Pelajari Alur Pelayanan</span>
          </a>
        </div>
      </div>

    </div>
  </div>

@endsection

