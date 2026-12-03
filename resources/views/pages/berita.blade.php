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
      
      @if($articles->isEmpty())
        <p class="text-center text-slate-500 py-16">Belum ada berita yang diterbitkan.</p>
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          @foreach($articles as $item)
            <article class="group bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 hover:shadow-lg hover:border-blue-300 transition flex flex-col">
              <div class="relative h-48 w-full overflow-hidden bg-slate-200">
                @if($item->gambar_url)
                  <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
                @endif
                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#0B57D0] text-white shadow">{{ $item->kategori }}</span>
              </div>
              <div class="p-5 flex flex-col flex-1">
                <span class="text-xs text-slate-500 font-medium">{{ $item->tanggal }}</span>
                <h3 class="mt-2 text-base font-bold text-slate-900 group-hover:text-blue-700 transition-colors leading-snug line-clamp-2">
                  <a href="{{ url('/berita/' . $item->slug) }}">{{ $item->judul }}</a>
                </h3>
                <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $item->ringkasan }}</p>
                <a href="{{ url('/berita/' . $item->slug) }}" class="mt-auto pt-4 inline-flex items-center gap-2 text-sm font-bold text-blue-700 hover:text-blue-800 transition">Baca Selengkapnya &rarr;</a>
              </div>
            </article>
          @endforeach
        </div>

        <div class="mt-10">
          {{ $articles->links() }}
        </div>
      @endif

    </div>
  </div>

@endsection

