@extends('layouts.app')

@section('title', 'Pusat Unduhan Formulir & SOP - DPMPTSP Kota Parepare')
@section('meta_description', 'Pusat unduhan formulir permohonan perizinan resmi, Standar Pelayanan, SOP, dan regulasi daerah penanaman modal Kota Parepare.')

@section('content')

  <x-page-header 
    title="Pusat Unduhan Formulir, SOP & Regulasi" 
    subtitle="Unduh dokumen resmi, formulir cetak permohonan, Standar Operasional Prosedur, dan buku panduan pelaku usaha secara gratis."
    :breadcrumb="['Unduhan' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- List Unduhan Lengkap -->
      @include('sections.unduhan')

      <!-- Kategori Tambahan Dokumen Regulasi -->
      <div data-reveal="fade-up" class="mt-16 bg-slate-50 rounded-3xl p-8 border border-slate-200">
        <h3 class="text-xl font-bold text-slate-900 mb-6">
          Regulasi & Produk Hukum Daerah Terkait Penanaman Modal
        </h3>

        <div class="space-y-3">
          <div class="p-4 bg-white rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">PDF</span>
              <div>
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">Peraturan Daerah Kota Parepare tentang Pemberian Insentif dan Kemudahan Penanaman Modal</h4>
                <span class="text-[11px] text-slate-400">Perda No. 3 Tahun 2023 • 840 KB</span>
              </div>
            </div>
            <a href="#" class="px-4 py-2 bg-slate-100 hover:bg-blue-50 text-blue-700 rounded-xl text-xs font-bold transition">Unduh</a>
          </div>

          <div class="p-4 bg-white rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">PDF</span>
              <div>
                <h4 class="text-xs sm:text-sm font-bold text-slate-900">Peraturan Walikota Parepare tentang Pendelegasian Wewenang Pelayanan Perizinan ke DPMPTSP</h4>
                <span class="text-[11px] text-slate-400">Perwali No. 18 Tahun 2022 • 610 KB</span>
              </div>
            </div>
            <a href="#" class="px-4 py-2 bg-slate-100 hover:bg-blue-50 text-blue-700 rounded-xl text-xs font-bold transition">Unduh</a>
          </div>
        </div>
      </div>

    </div>
  </div>

@endsection

