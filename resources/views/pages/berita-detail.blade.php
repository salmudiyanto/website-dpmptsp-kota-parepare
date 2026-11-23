@extends('layouts.app')

@section('title', $artikel['judul'] . ' - DPMPTSP Parepare')
@section('meta_description', !empty($artikel['ringkasan']) ? $artikel['ringkasan'] : substr($artikel['judul'], 0, 150))

@section('content')

  <x-page-header 
    :title="$artikel['judul']" 
    :breadcrumb="['Berita' => url('/berita'), $artikel['kategori'] => '']"
  />

  <article class="py-12 bg-white">
    <div data-reveal="fade-up" class="max-w-4xl mx-auto px-4 sm:px-8">
      
      <!-- Meta Post -->
      <div class="flex items-center gap-3 text-xs sm:text-sm text-slate-500 mb-6 pb-6 border-b border-slate-100">
        <span class="bg-blue-50 text-blue-700 font-bold px-3 py-1 rounded-full uppercase tracking-wider text-xs">
          {{ $artikel['kategori'] }}
        </span>
        @if($artikel['tanggal'])
        <span>•</span>
        <span>{{ $artikel['tanggal'] }}</span>
        @endif
        @if(!empty($artikel['penulis']))
        <span>•</span>
        <span>{{ $artikel['penulis'] }}</span>
        @endif
      </div>

      @if(!empty($artikel->gambar_url))
      <!-- Featured Image -->
      <div class="rounded-3xl overflow-hidden mb-8 border border-slate-200 shadow-md">
        <img
          src="{{ $artikel->gambar_url }}"
          alt="{{ $artikel['judul'] }}"
          class="w-full h-80 sm:h-96 object-cover"
        />
      </div>
      @endif

      <!-- Article Body: ringkasan + isi berita dari menu Berita admin -->
      <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed space-y-4 berita-konten">
        @if(!empty($artikel['ringkasan']))
        <p class="text-base sm:text-lg font-semibold text-slate-900 leading-relaxed">
          {{ $artikel['ringkasan'] }}
        </p>
        @endif
        {!! $artikel->kontenAman() !!}
      </div>

      <!-- Share Box -->
      <div class="mt-12 pt-6 border-t border-slate-200 flex items-center justify-between">
        <a href="{{ url('/berita') }}" class="text-xs sm:text-sm font-bold text-blue-700 hover:underline">
          ← Kembali ke Semua Berita
        </a>
        <div class="flex items-center gap-2">
          <span class="text-xs text-slate-400">Bagikan:</span>
          <a href="https://wa.me/?text={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-bold hover:bg-emerald-100 transition">WA</a>
        </div>
      </div>

    </div>
  </article>

@endsection

