@extends('layouts.app')

@section('title', 'Pengecek Persyaratan Izin Mandiri - DPMPTSP Kota Parepare')
@section('meta_description', 'Gunakan aplikasi pengecek syarat izin mandiri untuk mengetahui berkas kelengkapan, estimasi waktu proses, dan dasar hukum sebelum mengajukan permohonan.')

@section('content')

  <x-page-header 
    title="Pengecek Persyaratan Izin Mandiri" 
    subtitle="Pilih izin yang Anda butuhkan dan gunakan checklist interaktif untuk memeriksa kesiapan berkas sebelum mendatangi loket atau mengajukan online."
    :breadcrumb="['Cek Persyaratan' => '']"
  />

  <div class="py-12 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- Vue Component -->
      @include('sections.cek-persyaratan')

      <!-- Tips Pengajuan Berkas -->
      <div data-reveal="fade-up" class="mt-12 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200">
        <h3 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
          <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
          <span>Tips Sukses Validasi Berkas Perizinan</span>
        </h3>
        <ul class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs sm:text-[13px] text-slate-600">
          <li class="p-4 rounded-xl bg-slate-50 border border-slate-100">
            <strong class="text-slate-900 block mb-1">1. Format & Ukuran File</strong>
            Pastikan scan berkas berformat PDF atau JPG/PNG dengan resolusi terbaca jelas dan ukuran maksimal 2 MB per file.
          </li>
          <li class="p-4 rounded-xl bg-slate-50 border border-slate-100">
            <strong class="text-slate-900 block mb-1">2. Masa Berlaku Dokumen</strong>
            Periksa STR, sertifikat tanah, atau KTP pemohon dalam masa berlaku aktif saat permohonan didaftarkan.
          </li>
          <li class="p-4 rounded-xl bg-slate-50 border border-slate-100">
            <strong class="text-slate-900 block mb-1">3. Kesesuaian Nama & NIK</strong>
            Pastikan ejaan nama, NIK, dan alamat pada dokumen identitas sama persis dengan yang terdaftar di basis data Disdukcapil.
          </li>
        </ul>
      </div>

    </div>
  </div>

@endsection

