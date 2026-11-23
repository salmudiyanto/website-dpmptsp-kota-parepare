@extends('layouts.app')

@section('title', 'Pusat Unduhan Formulir & SOP - DPMPTSP Kota Parepare')
@section('meta_description', 'Pusat unduhan formulir permohonan perizinan resmi, Standar Pelayanan, SOP, dan regulasi daerah penanaman modal Kota Parepare.')

@section('content')

  <x-page-header 
    title="Pusat Unduhan Formulir, SOP & Regulasi" 
    subtitle="Unduh dokumen resmi, formulir cetak permohonan, Standar Operasional Prosedur, dan buku panduan pelaku usaha secara gratis."
    :breadcrumb="['Unduhan' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- List Unduhan Lengkap -->
      @include('sections.unduhan')

      @php
        $regulasi = isset($regulasi) && is_countable($regulasi) ? $regulasi : collect();
      @endphp

      <!-- Regulasi & Produk Hukum Daerah (dari menu Unduhan Formulir, kategori Regulasi Daerah) -->
      <div data-reveal="fade-up" class="mt-16 bg-slate-50 rounded-3xl p-8 border border-slate-200">
        <h3 class="text-xl font-bold text-slate-900 mb-6">
          Regulasi & Produk Hukum Daerah Terkait Penanaman Modal
        </h3>

        <div class="space-y-3">
          @forelse($regulasi as $reg)
            <div class="p-4 bg-white rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">{{ $reg->tipe_file ?: 'PDF' }}</span>
                <div>
                  <h4 class="text-xs sm:text-sm font-bold text-slate-900">{{ $reg->judul }}</h4>
                  @php
                    $metaReg = array_filter([$reg->nomor_regulasi, $reg->ukuran_file]);
                  @endphp
                  @if(count($metaReg) > 0)
                    <span class="text-[11px] text-slate-400">{{ implode(' • ', $metaReg) }}</span>
                  @endif
                </div>
              </div>
              <a href="{{ $reg->file_url }}" download class="px-4 py-2 bg-slate-100 hover:bg-blue-50 text-blue-700 rounded-xl text-xs font-bold transition shrink-0">Unduh</a>
            </div>
          @empty
            <div class="py-10 text-center bg-white rounded-2xl border border-dashed border-slate-200">
              <p class="text-sm font-semibold text-slate-600">Belum ada data regulasi.</p>
            </div>
          @endforelse
        </div>
      </div>

      @php
        $perencanaan = isset($perencanaan) && is_countable($perencanaan) ? $perencanaan : collect();
      @endphp

      @if(count($perencanaan) > 0)
      <!-- Dokumen Perencanaan & Pelaporan (diunggah role Sekretariat) -->
      <div data-reveal="fade-up" class="mt-10 bg-slate-50 rounded-3xl p-8 border border-slate-200">
        <h3 class="text-xl font-bold text-slate-900 mb-6">
          Dokumen Perencanaan & Pelaporan
        </h3>

        <div class="space-y-3">
          @foreach($perencanaan as $doc)
            <div class="p-4 bg-white rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">{{ $doc->tipe_file ?: 'PDF' }}</span>
                <div>
                  <span class="inline-block px-2 py-0.5 mb-1 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">{{ $doc->kategori }}</span>
                  <h4 class="text-xs sm:text-sm font-bold text-slate-900">{{ $doc->judul }}</h4>
                  @php
                    $metaDoc = array_filter([$doc->tanggal_publikasi ? $doc->tanggal_publikasi->format('d M Y') : null, $doc->ukuran_file]);
                  @endphp
                  @if(count($metaDoc) > 0)
                    <span class="text-[11px] text-slate-400">{{ implode(' • ', $metaDoc) }}</span>
                  @endif
                </div>
              </div>
              <a href="{{ route('unduhan.download', $doc->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-blue-50 text-blue-700 rounded-xl text-xs font-bold transition shrink-0">Unduh</a>
            </div>
          @endforeach
        </div>
      </div>
      @endif

    </div>
  </div>

@endsection

