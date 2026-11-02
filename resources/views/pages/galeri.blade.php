@extends('layouts.app')

@section('title', 'Galeri Foto Kegiatan & Pelayanan - DPMPTSP Kota Parepare')
@section('meta_description', 'Dokumentasi visual kegiatan pelayanan publik, asistensi perizinan terpadu di Mall Pelayanan Publik (MPP), dan sosialisasi penanaman modal Kota Parepare.')

@section('content')

  <x-page-header 
    title="Galeri Dokumentasi & Media" 
    subtitle="Arsip dokumentasi visual pelayanan tatap muka di MPP, asistensi jemput bola, visitasi teknis, dan forum penanaman modal Kota Parepare."
    :breadcrumb="['Galeri Foto' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      @include('sections.video-galeri')

    </div>
  </div>

@endsection

