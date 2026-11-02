@extends('layouts.app')

@section('title', $artikel['judul'] . ' - DPMPTSP Parepare')
@section('meta_description', $artikel['ringkasan'] ?? substr($artikel['judul'], 0, 150))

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
        <span>•</span>
        <span>{{ $artikel['tanggal'] }}</span>
        <span>•</span>
        <span>Humas DPMPTSP</span>
      </div>

      <!-- Featured Image -->
      <div class="rounded-3xl overflow-hidden mb-8 border border-slate-200 shadow-md">
        <img 
          src="{{ $artikel['gambar'] }}" 
          alt="{{ $artikel['judul'] }}" 
          class="w-full h-80 sm:h-96 object-cover"
        />
      </div>

      <!-- Article Body -->
      <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-700 leading-relaxed space-y-4">
        <p class="text-base sm:text-lg font-semibold text-slate-900 leading-relaxed">
          {{ $artikel['ringkasan'] ?? 'Pemerintah Kota Parepare melalui Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu terus berkomitmen menghadirkan transformasi pelayanan publik yang inovatif dan terjangkau.' }}
        </p>
        <p>
          Pelayanan terpadu satu pintu di Mall Pelayanan Publik (MPP) Kota Parepare mengedepankan integrasi sistem digital melalui OSS Berbasis Risiko (OSS RBA) dan La-SIAP Online untuk mempermudah penerbitan izin berusaha serta izin non-berusaha. Hal ini dilakukan guna mendukung akselerasi pertumbuhan ekonomi masyarakat.
        </p>
        <p>
          Kepala dinas menyampaikan bahwa sinergi lintas perangkat daerah, instansi vertikal, dan kementerian menjadi kunci utama terwujudnya iklim investasi yang kondusif di Parepare, kota niaga di pesisir Selat Makassar.
        </p>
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

