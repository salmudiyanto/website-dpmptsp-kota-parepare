@extends('layouts.app')

@section('title', 'Galeri Foto & Video Kegiatan - DPMPTSP Kota Parepare')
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

      @if($albums->hasPages())
        <div class="mt-10">
          {{ $albums->links() }}
        </div>
      @endif

      @php
        $dataVideo = \App\Models\SiteSetting::get('video_profil_data', []);
        $adaVideoHalaman = is_array($dataVideo) && !empty($dataVideo['youtube_id']);
      @endphp
      @if($albums->isEmpty() && !$adaVideoHalaman)
        <p class="text-center text-slate-500 py-16">Belum ada album, video, atau foto kegiatan.</p>
      @endif

    </div>
  </div>

@endsection

