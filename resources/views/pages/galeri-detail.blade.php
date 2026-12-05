@extends('layouts.app')

@section('title', $album->judul . ' - Galeri DPMPTSP Kota Parepare')
@section('meta_description', $album->ringkasCaption())
@section('og_image', $album->gambar_url)

@push('schema')
@php
  $skema = array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'ImageGallery',
    'name' => $album->judul,
    'description' => $album->ringkasCaption(300),
    'url' => route('galeri.detail', $album->slug),
    'image' => $album->gambar_url,
    'datePublished' => $album->tanggal_kegiatan ? $album->tanggal_kegiatan->toDateString() : null,
    'publisher' => ['@type' => 'GovernmentOrganization', 'name' => 'DPMPTSP Kota Parepare'],
  ]);
@endphp
<script type="application/ld+json">
{!! json_encode($skema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@endpush

@section('content')

  <x-page-header
    :title="$album->judul"
    :breadcrumb="['Galeri' => route('galeri'), $album->judul => '']"
  />

  <article class="py-12 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-8">

      <!-- Meta album -->
      <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm text-slate-500 mb-6 pb-6 border-b border-slate-100">
        <span class="bg-blue-50 text-blue-700 font-bold px-3 py-1 rounded-full uppercase tracking-wider text-xs">{{ $album->kategori }}</span>
        @if($album->tanggal_kegiatan)
          <span>&bull;</span>
          <time datetime="{{ $album->tanggal_kegiatan->toDateString() }}">{{ $album->tanggal_kegiatan->format('d F Y') }}</time>
        @endif
        <span>&bull;</span>
        <span>{{ $foto->count() }} foto @if($video->count() > 0)&middot; {{ $video->count() }} video @endif</span>
      </div>

      @if(count($album->paragrafCaption()) > 0)
      <!-- Caption album (teks biasa, aman dari HTML) -->
      <div class="max-w-3xl text-sm sm:text-base text-slate-700 leading-relaxed space-y-4 mb-10 break-words" style="overflow-wrap: anywhere;">
        @foreach($album->paragrafCaption() as $paragraf)
          <p>{!! nl2br(e($paragraf)) !!}</p>
        @endforeach
      </div>
      @endif

      @if($video->count() > 0)
      <!-- Video album -->
      <section class="mb-10" aria-label="Video album">
        <h2 class="text-base font-bold text-slate-900 mb-4">Video</h2>
        <div class="space-y-5">
          @foreach($video as $v)
            <video controls preload="metadata" playsinline
                   @if(!empty($album->gambar_url)) poster="{{ $album->gambar_url }}" @endif
                   class="w-full max-h-[70vh] rounded-2xl border border-slate-200 bg-black shadow-md">
              <source src="{{ $v->url }}" type="video/mp4">
              Browser Anda tidak mendukung pemutaran video.
            </video>
          @endforeach
        </div>
      </section>
      @endif

      @if($foto->count() > 0)
      <!-- Foto album -->
      <section id="fotoAlbum" aria-label="Foto album">
        <h2 class="text-base font-bold text-slate-900 mb-4">Foto</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
          @foreach($foto as $i => $f)
            <button type="button" data-foto-album-src="{{ $f->url }}"
                    class="group relative aspect-[4/3] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    aria-label="Perbesar foto {{ $i + 1 }}">
              <img src="{{ $f->url }}" alt="{{ $album->judul }} - foto {{ $i + 1 }}" loading="lazy"
                   class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            </button>
          @endforeach
        </div>
      </section>

      <!-- Tampilan besar foto -->
      <div id="lightboxAlbum" class="hidden fixed inset-0 z-[100] bg-black/90 items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Foto album">
        <button type="button" id="lbAlbumTutup" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Tutup">&times;</button>
        <button type="button" id="lbAlbumSebelumnya" class="absolute left-3 sm:left-6 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Foto sebelumnya">&#8249;</button>
        <img id="lbAlbumGambar" src="" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain">
        <button type="button" id="lbAlbumBerikutnya" class="absolute right-3 sm:right-6 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Foto berikutnya">&#8250;</button>
        <span id="lbAlbumNomor" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-xs font-semibold text-white/80"></span>
      </div>
      @endif

      <div class="mt-10">
        <a href="{{ route('galeri') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-blue-700 font-semibold text-xs sm:text-sm shadow-sm transition">
          <span>&larr; Kembali ke Galeri</span>
        </a>
      </div>
    </div>
  </article>

  @if($lainnya->count() > 0)
  <section class="py-12 bg-slate-50 border-t border-slate-100" aria-label="Album lainnya">
    <div class="max-w-5xl mx-auto px-4 sm:px-8">
      <h2 class="text-base font-bold text-slate-900 mb-5">Album Lainnya</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-4">
        @foreach($lainnya as $idx => $lain)
          @include('partials.kartu-album', ['album' => $lain, 'idx' => $idx])
        @endforeach
      </div>
    </div>
  </section>
  @endif

@endsection

@push('scripts')
<script>
  // Dijalankan SETELAH Vue memasang #app (app.js). Vue membuat ulang DOM di dalam #app,
  // sehingga event listener yang dipasang sebelumnya akan hilang.
  function mulaiLightboxAlbum() {
    var tombol = Array.prototype.slice.call(document.querySelectorAll('[data-foto-album-src]'));
    var modal = document.getElementById('lightboxAlbum');
    var gambar = document.getElementById('lbAlbumGambar');
    var nomor = document.getElementById('lbAlbumNomor');
    if (!modal || !gambar || tombol.length === 0) { return; }
    var aktif = 0;

    function tampil(i) {
      aktif = (i + tombol.length) % tombol.length;
      gambar.src = tombol[aktif].getAttribute('data-foto-album-src');
      nomor.textContent = (aktif + 1) + ' / ' + tombol.length;
    }
    function buka(i) { tampil(i); modal.classList.remove('hidden'); modal.classList.add('flex'); }
    function tutup() { modal.classList.add('hidden'); modal.classList.remove('flex'); gambar.src = ''; }

    tombol.forEach(function (b, i) { b.addEventListener('click', function () { buka(i); }); });
    document.getElementById('lbAlbumTutup').addEventListener('click', tutup);
    document.getElementById('lbAlbumSebelumnya').addEventListener('click', function () { tampil(aktif - 1); });
    document.getElementById('lbAlbumBerikutnya').addEventListener('click', function () { tampil(aktif + 1); });
    modal.addEventListener('click', function (e) { if (e.target === modal) { tutup(); } });
    document.addEventListener('keydown', function (e) {
      if (modal.classList.contains('hidden')) { return; }
      if (e.key === 'Escape') { tutup(); }
      else if (e.key === 'ArrowLeft') { tampil(aktif - 1); }
      else if (e.key === 'ArrowRight') { tampil(aktif + 1); }
    });
  }

  (function () {
    function jalankan() { setTimeout(mulaiLightboxAlbum, 0); }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', jalankan);
    } else {
      jalankan();
    }
  })();
</script>
@endpush
