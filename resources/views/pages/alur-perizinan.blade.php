@extends('layouts.app')

@section('title', 'Alur Pelayanan & Standar Waktu - DPMPTSP Kota Parepare')
@section('meta_description', 'Panduan langkah demi langkah pengajuan perizinan berusaha dan non-berusaha di DPMPTSP Kota Parepare beserta SLA estimasi durasi pelayanan.')

@section('content')

  <x-page-header 
    title="Alur Pelayanan & Standar Waktu" 
    subtitle="Pahami tahapan lengkap dari persiapan akun hingga penyerahan izin resmi secara elektronik dengan standar waktu terukur."
    :breadcrumb="['Alur Pelayanan' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- Stepper Section Reused -->
      @include('sections.alur-perizinan')

      <!-- Penjelasan Klasifikasi Risiko OSS RBA -->
      <div data-reveal="fade-up" class="mt-16">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-6">
          Standar Pelayanan Sesuai Tingkat Risiko Usaha (OSS RBA)
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          
          <div data-reveal="fade-up" data-reveal-delay="0" class="spotlight-card p-6 rounded-2xl bg-emerald-50 border border-emerald-200">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-600 text-white mb-2">
              Risiko Rendah (R)
            </span>
            <h4 class="font-bold text-slate-900">NIB Otomatis Terbit</h4>
            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
              Nomor Induk Berusaha (NIB) berlaku sebagai legalitas operasional penuh. Tanpa verifikasi lapangan.
            </p>
            <div class="mt-4 pt-3 border-t border-emerald-200/60 text-xs font-bold text-emerald-800">
              Waktu: Instan (< 15 Menit)
            </div>
          </div>

          <div data-reveal="fade-up" data-reveal-delay="100" class="spotlight-card p-6 rounded-2xl bg-blue-50 border border-blue-200">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-600 text-white mb-2">
              Menengah Rendah (MR)
            </span>
            <h4 class="font-bold text-slate-900">NIB + Sertifikat Standar</h4>
            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
              Sertifikat Standar terbit otomatis berdasarkan surat pernyataan pemenuhan standar mandiri (self-declare).
            </p>
            <div class="mt-4 pt-3 border-t border-blue-200/60 text-xs font-bold text-blue-800">
              Waktu: Instan (< 30 Menit)
            </div>
          </div>

          <div data-reveal="fade-up" data-reveal-delay="200" class="spotlight-card p-6 rounded-2xl bg-amber-50 border border-amber-200">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-600 text-white mb-2">
              Menengah Tinggi (MT)
            </span>
            <h4 class="font-bold text-slate-900">Verifikasi Sertifikat Standar</h4>
            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
              Memerlukan verifikasi kelengkapan sarana prasarana dan dokumen teknis oleh dinas/OPD terkait sebelum operasional.
            </p>
            <div class="mt-4 pt-3 border-t border-amber-200/60 text-xs font-bold text-amber-800">
              Waktu: 3 – 5 Hari Kerja
            </div>
          </div>

          <div data-reveal="fade-up" data-reveal-delay="300" class="spotlight-card p-6 rounded-2xl bg-rose-50 border border-rose-200">
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-600 text-white mb-2">
              Risiko Tinggi (T)
            </span>
            <h4 class="font-bold text-slate-900">NIB + Izin Terverifikasi</h4>
            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
              Wajib melalui uji kelayakan teknis mendalam dan audit visitasi lapangan lintas dinas sebelum izin operasional diterbitkan.
            </p>
            <div class="mt-4 pt-3 border-t border-rose-200/60 text-xs font-bold text-rose-800">
              Waktu: 5 – 14 Hari Kerja
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>

@endsection

