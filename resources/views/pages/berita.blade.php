@extends('layouts.app')

@section('title', 'Berita & Pengumuman Resmi - DPMPTSP Kota Parepare')
@section('meta_description', 'Portal warta berita resmi, siaran pers, pengumuman kedinasan, dan agenda penanaman modal Kota Parepare.')

@section('content')

  <x-page-header 
    title="Berita & Pengumuman Resmi" 
    subtitle="Ikuti perkembangan regulasi pelayanan, laporan capaian investasi daerah, dan pengumuman kedinasan DPMPTSP Kota Parepare."
    :breadcrumb="['Berita' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- List Berita Reused -->
      @include('sections.berita')

    </div>
  </div>

@endsection

