@php
  $persyaratan = isset($persyaratan) && is_countable($persyaratan) && count($persyaratan) > 0 ? $persyaratan : (class_exists(\App\Models\PermitType::class) ? \App\Models\PermitType::active()->with('requirements', 'opd')->get() : config('landing.persyaratan'));
@endphp

<!-- SECTION 4: CEK PERSYARATAN (Komponen Vue 2 Interaktif) -->
<section id="cek-persyaratan" class="py-16 sm:py-24 bg-white relative">
  <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
    
    <x-section-header 
      badge="Pengecek Berkas Mandiri" 
      badgeColor="blue"
      title="Cek Persyaratan Izin Spesifik"
      subtitle="Ketahui dokumen yang wajib dipersiapkan, estimasi durasi pelayanan, dan dasar hukum sebelum mengajukan permohonan."
    />

    <!-- Vue Component Mounting Container -->
    <div data-reveal="fade-up" data-reveal-delay="100" class="mt-10">
      <cek-persyaratan
        :items="{{ json_encode($persyaratan) }}"
        wa-url="{{ \App\Models\SiteSetting::whatsappLink('Halo Admin DPMPTSP, saya ingin tanya syarat izin') }}"
      ></cek-persyaratan>
    </div>

  </div>
</section>
