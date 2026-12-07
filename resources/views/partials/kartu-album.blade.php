{{-- Kartu album galeri: sampul, judul, lencana jumlah foto/video. Variabel: $album (dengan foto_media_count, video_media_count), $idx --}}
@php
  $jumlahFoto = max((int) $album->foto_media_count, 1);
  $jumlahVideo = (int) $album->video_media_count;
@endphp
<a href="{{ route('galeri.detail', $album->slug) }}"
   data-reveal="zoom-in"
   data-reveal-delay="{{ (($idx ?? 0) % 6) * 70 }}"
   class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-200 shadow-sm hover:shadow-lg transition-all border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500"
   aria-label="Buka album {{ $album->judul }}">
  <img src="{{ $album->gambar_url }}" alt="{{ $album->judul }}" loading="lazy"
       class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">

  @if($jumlahVideo > 0)
  <span class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-black/60 backdrop-blur text-white flex items-center justify-center" title="Album ini berisi video">
    <svg class="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
  </span>
  @endif

  <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/90 via-slate-900/50 to-transparent p-3 pt-10">
    <span class="block text-[11px] sm:text-xs font-bold text-white line-clamp-2 leading-tight">{{ $album->judul }}</span>
    <span class="mt-1 block text-[10px] font-semibold text-slate-200">
      {{ $jumlahFoto }} foto @if($jumlahVideo > 0)&middot; {{ $jumlahVideo }} video @endif
    </span>
  </div>
</a>
