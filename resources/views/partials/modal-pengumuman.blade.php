@php
  $activeAnnouncements = class_exists(\App\Models\Announcement::class) 
      ? \App\Models\Announcement::active()->get() 
      : collect();
@endphp

@if($activeAnnouncements->isNotEmpty())
  <!-- MODAL POP-UP PENGUMUMAN BESAR (HAMPIR SATU LAYAR PENUH) -->
  <div 
    id="portalAnnouncementModal" 
    style="position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; padding: 16px; background-color: rgba(2, 6, 23, 0.85); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); opacity: 0; transition: opacity 0.3s ease;"
    role="dialog" 
    aria-modal="true"
    aria-labelledby="modalAnnouncementTitle"
  >
    <!-- Modal Card Container (Near-Fullscreen: 94vw & up to 86vh) -->
    <div 
      id="modalCardContainer" 
      style="position: relative; width: 94vw; max-width: 1060px; height: 86vh; max-height: 820px; min-height: 480px; background-color: #0f172a; border: 1px solid rgba(51, 65, 85, 0.8); border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7); overflow: hidden; display: flex; flex-direction: column; transform: scale(0.95); transition: transform 0.3s ease;"
      onclick="event.stopPropagation()"
    >
      <!-- Top Action Bar (Close Button) -->
      <div style="position: absolute; top: 16px; right: 16px; z-index: 50; display: flex; align-items: center; gap: 8px;">
        <button 
          type="button" 
          onclick="closeAnnouncementModal()" 
          style="width: 40px; height: 40px; border-radius: 9999px; background-color: rgba(2, 6, 23, 0.85); color: #cbd5e1; border: 1px solid #334155; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;"
          onmouseover="this.style.backgroundColor='#1e293b'; this.style.color='#fff';"
          onmouseout="this.style.backgroundColor='rgba(2, 6, 23, 0.85)'; this.style.color='#cbd5e1';"
          aria-label="Tutup Pengumuman"
        >
          <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- Slide Wrapper Area -->
      <div style="position: relative; flex: 1; width: 100%; height: calc(100% - 50px); overflow: hidden; background-color: #020617; display: flex; align-items: center; justify-content: center;">
        @foreach($activeAnnouncements as $index => $item)
          <div 
            class="announcement-slide"
            style="position: absolute; inset: 0; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: space-between; transition: opacity 0.3s ease; {{ $index === 0 ? 'opacity: 1; z-index: 10; pointer-events: auto;' : 'opacity: 0; z-index: 0; pointer-events: none;' }}"
            data-slide-index="{{ $index }}"
          >
            <!-- Media Display Container -->
            <div style="position: relative; flex: 1; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; overflow: hidden; background-color: rgba(0, 0, 0, 0.6);">
              @if($item->tipe_media === 'gambar' && $item->media_path)
                @if($item->tautan_url)
                  <a href="{{ $item->tautan_url }}" target="_blank" rel="noopener noreferrer" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                    <img 
                      src="{{ asset($item->media_path) }}" 
                      alt="{{ $item->judul ?: 'Pengumuman DPMPTSP' }}" 
                      style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; margin: auto; display: block;"
                    />
                  </a>
                @else
                  <img 
                    src="{{ asset($item->media_path) }}" 
                    alt="{{ $item->judul ?: 'Pengumuman DPMPTSP' }}" 
                    style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; margin: auto; display: block;"
                  />
                @endif
              @elseif($item->tipe_media === 'video_upload' && $item->media_path)
                <video 
                  controls 
                  playsinline 
                  preload="metadata" 
                  class="announcement-video"
                  style="max-width: 100%; max-height: 100%; width: 100%; height: 100%; object-fit: contain; background: #000; display: block;"
                >
                  <source src="{{ asset($item->media_path) }}" type="video/mp4">
                  Peramban Anda tidak mendukung pemutar video HTML5.
                </video>
              @elseif($item->tipe_media === 'youtube' && $item->youtube_embed_url)
                <div style="width: 100%; height: 100%; position: relative; display: flex; align-items: center; justify-content: center;">
                  <iframe 
                    class="announcement-youtube-iframe" 
                    src="{{ $item->youtube_embed_url }}" 
                    title="{{ $item->judul ?: 'Video Pengumuman' }}"
                    style="width: 100%; height: 100%; border: 0; display: block;"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                  ></iframe>
                </div>
              @endif
            </div>

            <!-- Optional Title & CTA Bar at Bottom of Slide -->
            @if(!empty($item->judul) || !empty($item->tautan_url))
              <div style="position: relative; z-index: 20; background-color: rgba(15, 23, 42, 0.95); border-top: 1px solid #1e293b; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-shrink: 0;">
                <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 70%;">
                  @if(!empty($item->judul))
                    <h3 style="font-size: 15px; font-weight: 800; color: #ffffff; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                      {{ $item->judul }}
                    </h3>
                  @endif
                </div>

                @if(!empty($item->tautan_url))
                  <div style="flex-shrink: 0;">
                    <a 
                      href="{{ $item->tautan_url }}" 
                      target="_blank" 
                      rel="noopener noreferrer" 
                      style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 18px; border-radius: 12px; background-color: #2563eb; color: #ffffff; font-weight: 700; font-size: 12px; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);"
                    >
                      <span>{{ $item->tautan_label ?: 'Lihat Selengkapnya' }}</span>
                      <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                  </div>
                @endif
              </div>
            @endif
          </div>
        @endforeach

        <!-- Navigation Arrows (If > 1 announcements) -->
        @if($activeAnnouncements->count() > 1)
          <button 
            type="button" 
            onclick="changeAnnouncementSlide(-1)" 
            style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); z-index: 30; width: 44px; height: 44px; border-radius: 9999px; background-color: rgba(2, 6, 23, 0.75); color: #ffffff; border: 1px solid #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);"
            onmouseover="this.style.backgroundColor='#020617'; this.style.borderColor='#94a3b8';"
            onmouseout="this.style.backgroundColor='rgba(2, 6, 23, 0.75)'; this.style.borderColor='#475569';"
            aria-label="Pengumuman Sebelumnya"
          >
            <svg style="width: 22px; height: 22px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
          </button>

          <button 
            type="button" 
            onclick="changeAnnouncementSlide(1)" 
            style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); z-index: 30; width: 44px; height: 44px; border-radius: 9999px; background-color: rgba(2, 6, 23, 0.75); color: #ffffff; border: 1px solid #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);"
            onmouseover="this.style.backgroundColor='#020617'; this.style.borderColor='#94a3b8';"
            onmouseout="this.style.backgroundColor='rgba(2, 6, 23, 0.75)'; this.style.borderColor='#475569';"
            aria-label="Pengumuman Berikutnya"
          >
            <svg style="width: 22px; height: 22px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
          </button>
        @endif
      </div>

      <!-- Bottom Bar: Indicators & "Jangan tampilkan lagi hari ini" checkbox -->
      <div style="background-color: #020617; padding: 12px 24px; border-top: 1px solid rgba(30, 41, 59, 0.8); display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-shrink: 0; user-select: none;">
        <!-- Slide Indicator Dots -->
        <div style="display: flex; align-items: center; gap: 6px;">
          @if($activeAnnouncements->count() > 1)
            @foreach($activeAnnouncements as $index => $item)
              <button 
                type="button" 
                onclick="goToAnnouncementSlide({{ $index }})" 
                class="announcement-dot"
                style="height: 10px; border-radius: 9999px; border: none; cursor: pointer; transition: all 0.2s; {{ $index === 0 ? 'background-color: #3b82f6; width: 24px;' : 'background-color: #334155; width: 10px;' }}"
                data-dot-index="{{ $index }}"
                aria-label="Slide {{ $index + 1 }}"
              ></button>
            @endforeach
            <span style="font-size: 11px; color: #94a3b8; margin-left: 8px; font-family: monospace;" id="announcementSlideNumber">
              1 / {{ $activeAnnouncements->count() }}
            </span>
          @else
            <span style="font-size: 11px; color: #94a3b8; font-weight: 500;">Pengumuman Resmi DPMPTSP Parepare</span>
          @endif
        </div>

        <!-- Opsi Jangan Tampilkan Lagi Hari Ini -->
        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: #94a3b8; font-size: 12px;">
          <input 
            type="checkbox" 
            id="dontShowAnnouncementToday" 
            style="width: 16px; height: 16px; cursor: pointer; accent-color: #2563eb;"
          >
          <span>Jangan tampilkan lagi hari ini</span>
        </label>
      </div>
    </div>
  </div>

  <script>
    (function() {
      let currentSlide = 0;
      const totalSlides = {{ $activeAnnouncements->count() }};
      const modal = document.getElementById('portalAnnouncementModal');
      const card = document.getElementById('modalCardContainer');
      const checkbox = document.getElementById('dontShowAnnouncementToday');

      function shouldShowModal() {
        try {
          if (window.location.search.includes('modal=1') || window.location.search.includes('preview=1')) {
            return true;
          }
          const today = new Date().toISOString().slice(0, 10);
          const hiddenDate = localStorage.getItem('dpmptsp_hide_announcement_date');
          return hiddenDate !== today;
        } catch (e) {
          return true;
        }
      }

      window.openAnnouncementModal = function() {
        const m = document.getElementById('portalAnnouncementModal');
        const c = document.getElementById('modalCardContainer');
        if (!m) return;
        m.style.display = 'flex';
        void m.offsetWidth;
        m.style.opacity = '1';
        if (c) {
          c.style.transform = 'scale(1)';
        }
      };

      window.closeAnnouncementModal = function() {
        const m = document.getElementById('portalAnnouncementModal');
        const c = document.getElementById('modalCardContainer');
        if (!m) return;

        if (checkbox && checkbox.checked) {
          try {
            const today = new Date().toISOString().slice(0, 10);
            localStorage.setItem('dpmptsp_hide_announcement_date', today);
          } catch (e) {}
        }

        pauseAllAnnouncementMedia();

        m.style.opacity = '0';
        if (c) {
          c.style.transform = 'scale(0.95)';
        }

        setTimeout(() => {
          m.style.display = 'none';
        }, 300);
      };

      window.changeAnnouncementSlide = function(direction) {
        goToAnnouncementSlide((currentSlide + direction + totalSlides) % totalSlides);
      };

      window.goToAnnouncementSlide = function(targetIndex) {
        if (targetIndex < 0 || targetIndex >= totalSlides || targetIndex === currentSlide) return;

        pauseAllAnnouncementMedia();

        const slides = document.querySelectorAll('.announcement-slide');
        const dots = document.querySelectorAll('.announcement-dot');
        const counter = document.getElementById('announcementSlideNumber');

        slides.forEach((slide, idx) => {
          if (idx === targetIndex) {
            slide.style.opacity = '1';
            slide.style.zIndex = '10';
            slide.style.pointerEvents = 'auto';
          } else {
            slide.style.opacity = '0';
            slide.style.zIndex = '0';
            slide.style.pointerEvents = 'none';
          }
        });

        dots.forEach((dot, idx) => {
          if (idx === targetIndex) {
            dot.style.backgroundColor = '#3b82f6';
            dot.style.width = '24px';
          } else {
            dot.style.backgroundColor = '#334155';
            dot.style.width = '10px';
          }
        });

        currentSlide = targetIndex;
        if (counter) {
          counter.textContent = (currentSlide + 1) + ' / ' + totalSlides;
        }
      };

      function pauseAllAnnouncementMedia() {
        const html5Videos = document.querySelectorAll('.announcement-video');
        html5Videos.forEach(v => {
          try { v.pause(); } catch(e) {}
        });

        const iframes = document.querySelectorAll('.announcement-youtube-iframe');
        iframes.forEach(f => {
          try {
            f.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
          } catch(e) {}
        });
      }

      if (modal) {
        modal.addEventListener('click', function(e) {
          if (e.target === modal) {
            closeAnnouncementModal();
          }
        });

        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape' && modal.style.display !== 'none') {
            closeAnnouncementModal();
          }
        });
      }

      function triggerAutoOpen() {
        if (shouldShowModal()) {
          setTimeout(openAnnouncementModal, 600);
        }
      }

      if (document.readyState === 'complete' || document.readyState === 'interactive') {
        triggerAutoOpen();
      } else {
        document.addEventListener('DOMContentLoaded', triggerAutoOpen);
      }

      window.addEventListener('load', function() {
        if (shouldShowModal() && (!modal || modal.style.display === 'none')) {
          setTimeout(openAnnouncementModal, 700);
        }
      });
    })();
  </script>
@endif
