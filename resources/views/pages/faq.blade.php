@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) - DPMPTSP Kota Parepare')
@section('meta_description', 'Pusat tanya jawab seputar izin OSS RBA, perizinan di La-SIAP Online, retribusi resmi, pengaduan masyarakat di DPMPTSP Kota Parepare.')

@section('content')

  <x-page-header 
    title="Pusat Tanya Jawab (FAQ)" 
    subtitle="Pertanyaan yang paling sering diajukan masyarakat, pelaku usaha, dan calon investor terkait prosedur pelayanan satu pintu."
    :breadcrumb="['FAQ' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      @include('sections.faq')

    </div>
  </div>

@endsection

