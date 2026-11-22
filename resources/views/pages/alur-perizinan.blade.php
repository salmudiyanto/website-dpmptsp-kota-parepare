@extends('layouts.app')

@section('title', 'Alur Pelayanan & Standar Waktu - DPMPTSP Kota Parepare')
@section('meta_description', 'Panduan langkah demi langkah pengajuan perizinan berusaha dan non-berusaha di DPMPTSP Kota Parepare beserta SLA estimasi durasi pelayanan.')

@section('content')

  <x-page-header 
    title="Alur Pelayanan & Standar Waktu" 
    subtitle="Pahami tahapan lengkap dari persiapan akun hingga penyerahan izin resmi secara elektronik dengan standar waktu terukur."
    :breadcrumb="['Alur Pelayanan' => '']"
  />

  <div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12">
      
      <!-- Stepper Section Reused -->
      @include('sections.alur-perizinan')

      @php
        // Standar pelayanan per tingkat risiko diatur dari Settings admin; kartu tanpa judul tidak ditampilkan
        $standarRisiko = array_values(array_filter(\App\Models\SiteSetting::getArray('standar_risiko_data'), function ($item) {
            return is_array($item) && trim((string) ($item['judul'] ?? '')) !== '';
        }));
        // Warna kartu mengikuti urutan (desain), bukan data
        $temaRisiko = [
            ['kartu' => 'bg-emerald-50 border-emerald-200', 'badge' => 'bg-emerald-600', 'garis' => 'border-emerald-200/60 text-emerald-800'],
            ['kartu' => 'bg-blue-50 border-blue-200', 'badge' => 'bg-blue-600', 'garis' => 'border-blue-200/60 text-blue-800'],
            ['kartu' => 'bg-amber-50 border-amber-200', 'badge' => 'bg-amber-600', 'garis' => 'border-amber-200/60 text-amber-800'],
            ['kartu' => 'bg-rose-50 border-rose-200', 'badge' => 'bg-rose-600', 'garis' => 'border-rose-200/60 text-rose-800'],
        ];
      @endphp

      @if(count($standarRisiko) > 0)
      <!-- Penjelasan Klasifikasi Risiko OSS RBA -->
      <div data-reveal="fade-up" class="mt-16">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-6">
          Standar Pelayanan Sesuai Tingkat Risiko Usaha (OSS RBA)
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          @foreach($standarRisiko as $idx => $risiko)
            @php $tema = $temaRisiko[$idx % count($temaRisiko)]; @endphp
          <div data-reveal="fade-up" data-reveal-delay="{{ ($idx % 4) * 100 }}" class="spotlight-card p-6 rounded-2xl border {{ $tema['kartu'] }}">
            @if(!empty($risiko['tingkat']))
            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider text-white mb-2 {{ $tema['badge'] }}">
              {{ $risiko['tingkat'] }}
            </span>
            @endif
            <h4 class="font-bold text-slate-900">{{ $risiko['judul'] }}</h4>
            @if(!empty($risiko['deskripsi']))
            <p class="mt-2 text-xs text-slate-600 leading-relaxed">
              {{ $risiko['deskripsi'] }}
            </p>
            @endif
            @if(!empty($risiko['waktu']))
            <div class="mt-4 pt-3 border-t text-xs font-bold {{ $tema['garis'] }}">
              Waktu: {{ $risiko['waktu'] }}
            </div>
            @endif
          </div>
          @endforeach
        </div>
      </div>
      @endif


    </div>
  </div>

@endsection

