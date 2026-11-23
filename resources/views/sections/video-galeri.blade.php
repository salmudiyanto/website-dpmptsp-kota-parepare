@php
  // Hanya data dari database; video tanpa YouTube ID dan galeri kosong tidak ditampilkan
  $video = \App\Models\SiteSetting::get('video_profil_data', []);
  $video = array_merge(
    ['youtube_id' => '', 'judul' => '', 'durasi' => '', 'thumbnail' => '', 'deskripsi' => ''],
    array_filter(is_array($video) ? $video : [])
  );
  $adaVideo = !empty($video['youtube_id']);
  $galeri = \App\Models\Gallery::active()->get();
  $adaGaleri = $galeri->isNotEmpty();
  $kolomVideo = $adaGaleri ? 'lg:col-span-5' : 'lg:col-span-12 max-w-3xl mx-auto w-full';
  $kolomGaleri = $adaVideo ? 'lg:col-span-7' : 'lg:col-span-12';
  $gridGaleri = $adaVideo ? 'grid-cols-2 sm:grid-cols-3' : 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-4';
@endphp

@if($adaVideo || $adaGaleri)

<!-- SECTION 10: VIDEO PROFIL & GALERI (Teknik Facade YouTube + Lightbox Galeri) -->
<section id="video-galeri" class="py-16 sm:py-24 bg-slate-50 relative border-t border-slate-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      badge="Dokumentasi & Media" 
      badgeColor="purple"
      title="Video Profil & Galeri Kegiatan Pelayanan"
      subtitle="Menampilkan transparansi pelayanan langsung, dedikasi aparatur MPP, serta pesona kemajuan kota niaga Parepare."
    />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 mt-12 items-start">
      
      @if($adaVideo)
      <!-- Video Profil dengan Facade (5 Kolom pada LG) -->
      <div data-reveal="fade-right" class="{{ $kolomVideo }} flex flex-col justify-between h-full">
        <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/90 shadow-sm p-5 sm:p-6">
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Video Profil Resmi</span>
          <h3 class="text-lg font-bold text-slate-900 mb-4">{{ $video['judul'] }}</h3>
          
          <!-- Facade Container -->
          <div id="videoFacadeContainer" class="relative rounded-2xl overflow-hidden aspect-video bg-slate-900 group cursor-pointer shadow-md">
            @if(!empty($video['thumbnail']))
              <img
                src="{{ $video['thumbnail'] }}"
                alt="{{ $video['judul'] }}"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 opacity-90"
                loading="lazy"
              />
            @endif
            
            <div class="absolute inset-0 bg-black/30 flex items-center justify-center group-hover:bg-black/20 transition-colors">
              <button 
                onclick="loadYouTubeVideo('{{ $video['youtube_id'] }}')" 
                aria-label="Putar Video Profil"
                class="w-16 h-16 rounded-full bg-[#0B57D0] hover:bg-[#0842A0] text-white flex items-center justify-center shadow-2xl transition transform group-hover:scale-110"
              >
                <svg class="w-7 h-7 fill-current ml-1" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
              </button>
            </div>

            <span class="absolute bottom-3 right-3 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">
              {{ $video['durasi'] }}
            </span>
          </div>

          <p class="mt-4 text-xs text-slate-600 leading-relaxed">
            {{ $video['deskripsi'] }}
          </p>
        </div>
      </div>

      @endif

      @if($adaGaleri)
      <!-- Galeri Foto (7 Kolom pada LG) -->
      <div data-reveal="fade-left" class="{{ $kolomGaleri }}">
        <div class="flex items-center justify-between mb-4">
          <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dokumentasi Pelayanan Terpadu</span>
          <a href="{{ url('/galeri') }}" class="text-xs font-bold text-blue-700 hover:underline">Lihat Semua Foto →</a>
        </div>

        <div class="grid {{ $gridGaleri }} gap-3.5 sm:gap-4">
          @foreach($galeri as $idx => $foto)
            <div 
              data-reveal="zoom-in"
              data-reveal-delay="{{ $idx * 70 }}"
              onclick="openLightbox('{{ $foto->gambar_url }}', '{{ addslashes($foto['judul']) }}')"
              class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-200 cursor-pointer shadow-sm hover:shadow-lg transition-all border border-slate-200"
            >
              <img 
                src="{{ $foto->gambar_url }}" 
                alt="{{ $foto['judul'] }}" 
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                loading="lazy"
              />
              <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-3">
                <span class="text-[11px] font-bold text-white line-clamp-2 leading-tight">
                  {{ $foto['judul'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @endif

    </div>

  </div>
</section>

<!-- Lightbox Modal untuk Galeri Foto -->
<div id="imageLightboxModal" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4 backdrop-blur-sm" onclick="closeLightbox()">
  <div class="relative max-w-4xl w-full" onclick="event.stopPropagation()">
    <button onclick="closeLightbox()" aria-label="Tutup" class="absolute -top-10 right-0 text-white text-2xl font-bold hover:text-amber-400">
      ✕
    </button>
    <img id="lightboxImg" src="" alt="Preview Foto" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl">
    <p id="lightboxCaption" class="mt-3 text-center text-white text-sm font-semibold"></p>
  </div>
</div>

<script>
  function loadYouTubeVideo(videoId) {
    const container = document.getElementById('videoFacadeContainer');
    if (!container) return;
    container.innerHTML = `
      <iframe 
        class="w-full h-full" 
        src="https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0" 
        title="Video Profil DPMPTSP Kota Parepare" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
        allowfullscreen
      ></iframe>
    `;
  }

  function openLightbox(src, caption) {
    const modal = document.getElementById('imageLightboxModal');
    const img = document.getElementById('lightboxImg');
    const cap = document.getElementById('lightboxCaption');
    if (modal && img) {
      img.src = src;
      cap.textContent = caption;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeLightbox() {
    const modal = document.getElementById('imageLightboxModal');
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }
</script>
@endif
