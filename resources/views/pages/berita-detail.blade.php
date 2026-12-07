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
      <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed space-y-4 berita-konten break-words" style="overflow-wrap: anywhere;">
        @if(!empty($artikel['ringkasan']))
        <p class="text-base sm:text-lg font-semibold text-slate-900 leading-relaxed">
          {{ $artikel['ringkasan'] }}
        </p>
        @endif
        {!! $artikel->kontenAman() !!}
      </div>

      @if(!empty($artikel->video_url))
      <!-- Video berita (satu video, setelah isi berita) -->
      <div class="mt-10" id="videoBerita">
        <h2 class="text-base font-bold text-slate-900 mb-4">Video</h2>
        <video controls preload="metadata" playsinline
               @if(!empty($artikel->gambar_url)) poster="{{ $artikel->gambar_url }}" @endif
               class="w-full max-h-[70vh] rounded-2xl border border-slate-200 bg-black shadow-md">
          <source src="{{ $artikel->video_url }}" type="video/mp4">
          Browser Anda tidak mendukung pemutaran video.
        </video>
      </div>
      @endif

      @php
        // Gambar pertama adalah sampul (tampil di atas); gambar lain tampil di bawah isi berita
        $gambarTambahan = $artikel->gambarBerita->slice(1)->values();
      @endphp

      @if($gambarTambahan->count() > 0)
      <!-- Galeri gambar berita -->
      <div class="mt-10" id="galeriBerita">
        <h2 class="text-base font-bold text-slate-900 mb-4">Foto Lainnya</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
          @foreach($gambarTambahan as $i => $foto)
            <button type="button" data-galeri-indeks="{{ $i }}" data-galeri-src="{{ $foto->gambar_url }}"
                    class="group relative aspect-[4/3] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    aria-label="Perbesar foto {{ $i + 1 }}">
              <img src="{{ $foto->gambar_url }}" alt="{{ $artikel['judul'] }} - foto {{ $i + 2 }}" loading="lazy"
                   class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            </button>
          @endforeach
        </div>
      </div>

      <!-- Lightbox galeri berita -->
      <div id="lightboxBerita" class="hidden fixed inset-0 z-[100] bg-black/90 items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Foto berita">
        <button type="button" id="lbTutup" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Tutup">&times;</button>
        <button type="button" id="lbSebelumnya" class="absolute left-3 sm:left-6 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Foto sebelumnya">&#8249;</button>
        <img id="lbGambar" src="" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain">
        <button type="button" id="lbBerikutnya" class="absolute right-3 sm:right-6 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-xl" aria-label="Foto berikutnya">&#8250;</button>
      </div>
      <script>
        (function () {
          var tombol = Array.prototype.slice.call(document.querySelectorAll('[data-galeri-src]'));
          var modal = document.getElementById('lightboxBerita');
          var gambar = document.getElementById('lbGambar');
          if (!modal || !gambar || tombol.length === 0) { return; }
          var aktif = 0;

          function tampil(i) {
            aktif = (i + tombol.length) % tombol.length;
            gambar.src = tombol[aktif].getAttribute('data-galeri-src');
          }
          function buka(i) { tampil(i); modal.classList.remove('hidden'); modal.classList.add('flex'); }
          function tutup() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

          tombol.forEach(function (b, i) { b.addEventListener('click', function () { buka(i); }); });
          document.getElementById('lbTutup').addEventListener('click', tutup);
          document.getElementById('lbSebelumnya').addEventListener('click', function () { tampil(aktif - 1); });
          document.getElementById('lbBerikutnya').addEventListener('click', function () { tampil(aktif + 1); });
          modal.addEventListener('click', function (e) { if (e.target === modal) { tutup(); } });
          document.addEventListener('keydown', function (e) {
            if (modal.classList.contains('hidden')) { return; }
            if (e.key === 'Escape') { tutup(); }
            if (e.key === 'ArrowLeft') { tampil(aktif - 1); }
            if (e.key === 'ArrowRight') { tampil(aktif + 1); }
          });
        })();
      </script>
      @endif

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

