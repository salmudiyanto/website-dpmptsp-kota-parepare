@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('page-title', 'Pengaturan Konten Tunggal Website')

@section('content')
<div class="max-w-5xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Group 1: Identitas Instansi & Kontak -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>1. Identitas Instansi & Informasi Kontak</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Digunakan pada header, footer, meta tag SEO, dan halaman kontak.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Instansi</label>
                    <input type="text" name="instansi_nama" value="{{ optional($settings->get('instansi_nama'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pemerintah Daerah</label>
                    <input type="text" name="instansi_pemerintah" value="{{ optional($settings->get('instansi_pemerintah'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Lengkap Instansi</label>
                    <input type="text" name="instansi_nama_lengkap" value="{{ optional($settings->get('instansi_nama_lengkap'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Tagline Utama</label>
                    <input type="text" name="instansi_tagline" value="{{ optional($settings->get('instansi_tagline'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Kantor / MPP</label>
                    <textarea name="instansi_alamat" rows="2"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ optional($settings->get('instansi_alamat'))->value }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nomor Telepon Kantor</label>
                    <input type="text" name="instansi_telepon" value="{{ optional($settings->get('instansi_telepon'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Email Kedinasan</label>
                    <input type="email" name="instansi_email" value="{{ optional($settings->get('instansi_email'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nomor WhatsApp Pelayanan</label>
                    <input type="text" name="instansi_whatsapp" value="{{ optional($settings->get('instansi_whatsapp'))->value }}" placeholder="Contoh: 0812xxxxxxxx"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1.5 text-[11px] text-slate-500">Dipakai untuk semua tombol/tautan WhatsApp di portal. Jika dikosongkan, tombol WhatsApp tidak ditampilkan.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Moto Singkat (Layar Pembuka)</label>
                    <input type="text" name="instansi_moto_singkat" value="{{ old('instansi_moto_singkat', optional($settings->get('instansi_moto_singkat'))->value) }}" maxlength="100" placeholder="Contoh: Melayani • Transparan • Terintegrasi"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1.5 text-[11px] text-slate-500">Tampil di bawah nama instansi saat halaman dimuat. Kosongkan untuk menyembunyikan.</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi Singkat Instansi (Footer)</label>
                    <textarea name="instansi_deskripsi" rows="2"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('instansi_deskripsi', optional($settings->get('instansi_deskripsi'))->value) }}</textarea>
                </div>

                @php
                    $koordinatData = \App\Models\SiteSetting::getArray('instansi_koordinat');
                    $sosmedData = \App\Models\SiteSetting::getArray('instansi_sosmed');
                @endphp
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Koordinat Kantor: Latitude</label>
                    <input type="text" name="instansi_koordinat[lat]" value="{{ old('instansi_koordinat.lat', $koordinatData['lat'] ?? '') }}" placeholder="Contoh: -4.0104"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                    @error('instansi_koordinat.lat')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Koordinat Kantor: Longitude</label>
                    <input type="text" name="instansi_koordinat[lng]" value="{{ old('instansi_koordinat.lng', $koordinatData['lng'] ?? '') }}" placeholder="Contoh: 119.6251"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                    @error('instansi_koordinat.lng')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <p class="md:col-span-2 -mt-3 text-[11px] text-slate-500">Dipakai untuk peta lokasi kantor, tautan Google Maps, dan titik kantor di Peta Potensi. Jika kosong, peta kantor tidak ditampilkan.</p>

                @foreach(['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube'] as $kunciSosmed => $labelSosmed)
                <div class="{{ $kunciSosmed === 'youtube' ? 'md:col-span-2' : '' }}">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">URL {{ $labelSosmed }}</label>
                    <input type="url" name="instansi_sosmed[{{ $kunciSosmed }}]" value="{{ old('instansi_sosmed.' . $kunciSosmed, $sosmedData[$kunciSosmed] ?? '') }}" placeholder="https://..."
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('instansi_sosmed.' . $kunciSosmed)
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endforeach
                <p class="md:col-span-2 -mt-3 text-[11px] text-slate-500">Ikon media sosial di footer hanya tampil untuk akun yang diisi.</p>
            </div>
        </div>

        @php
            $jamLayanan = \App\Models\SiteSetting::getArray('instansi_jam_layanan');
        @endphp

        <!-- Group 2: Jam Operasional Pelayanan MPP -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>2. Jam Operasional Pelayanan MPP Parepare</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Mengatur jadwal operasional loket pelayanan tatap muka yang tampil di halaman beranda, halaman kontak, dan footer website.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pelayanan Senin – Kamis</label>
                    <input type="text" name="instansi_jam_layanan[senin_kamis]" 
                           value="{{ str_replace(['Senin – Kamis: ', 'Senin - Kamis: '], '', $jamLayanan['senin_kamis'] ?? '') }}" 
                           placeholder="08.00 – 15.30 WITA"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">Format: 08.00 – 15.30 WITA</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Pelayanan Hari Jumat</label>
                    <input type="text" name="instansi_jam_layanan[jumat]" 
                           value="{{ str_replace(['Jumat: ', 'Jum\'at: '], '', $jamLayanan['jumat'] ?? '') }}" 
                           placeholder="08.00 – 15.00 WITA"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">Format: 08.00 – 15.00 WITA</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Waktu Istirahat / Ishoma</label>
                    <input type="text" name="instansi_jam_layanan[istirahat]" 
                           value="{{ str_replace('Istirahat: ', '', $jamLayanan['istirahat'] ?? '') }}" 
                           placeholder="12.00 – 13.00 WITA (Khusus Jumat: 11.30 – 13.00 WITA)"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">Keterangan jam istirahat petugas loket.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Hari Sabtu & Minggu</label>
                    <input type="text" name="instansi_jam_layanan[sabtu_minggu]" 
                           value="{{ str_replace(['Sabtu & Minggu: ', 'Sabtu - Minggu: '], '', $jamLayanan['sabtu_minggu'] ?? '') }}" 
                           placeholder="Libur Pelayanan Tatap Muka"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium">
                    <p class="text-[11px] text-slate-400 mt-1">Keterangan status pelayanan di akhir pekan.</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Catatan Tambahan Jam Pelayanan (Opsional)</label>
                    <input type="text" name="instansi_jam_layanan[keterangan]" 
                           value="{{ $jamLayanan['keterangan'] ?? '' }}" 
                           placeholder="Pengambilan nomor antrean loket ditutup 30 menit sebelum jam layanan berakhir."
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Group 3: Hero Section -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    <span>3. Konten Hero Banner (Halaman Depan)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Mengubah teks pembuka utama saat portal pertama kali diakses masyarakat.</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Lencana Badge Hero</label>
                    <input type="text" name="hero_badge" value="{{ optional($settings->get('hero_badge'))->value }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Judul Utama (Headline)</label>
                    <textarea name="hero_headline" rows="3"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ optional($settings->get('hero_headline'))->value }}</textarea>
                    <p class="mt-1.5 text-[11px] text-slate-500">Satu baris per enter. Jika lebih dari satu baris, baris terakhir diberi warna biru dan ornamen kuning. Jika kosong, judul memakai Tagline Utama. Badge dan subheadline yang kosong tidak ditampilkan.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Uraian Ringkas (Subheadline)</label>
                    <textarea name="hero_subheadline" rows="3"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ optional($settings->get('hero_subheadline'))->value }}</textarea>
                </div>
            </div>
        </div>

        @php
            $videoData = \App\Models\SiteSetting::get('video_profil_data', []);
            $skmData = \App\Models\SiteSetting::getArray('skm_data');
        @endphp

        <!-- Group 4: Video Profil YouTube -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                    <span>4. Video Profil YouTube Resmi</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Mengatur video profil kedinasan pada Section 10 Video & Galeri.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">YouTube Video ID</label>
                    <input type="text" name="video_profil_data[youtube_id]" value="{{ $videoData['youtube_id'] ?? '' }}" placeholder="kXh8a_4h5q0"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Durasi Video</label>
                    <input type="text" name="video_profil_data[durasi]" value="{{ $videoData['durasi'] ?? '' }}" placeholder="04:15 Menit"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Judul Video Profil</label>
                    <input type="text" name="video_profil_data[judul]" value="{{ $videoData['judul'] ?? '' }}" placeholder="Video Profil Pelayanan & Investasi DPMPTSP"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi Video</label>
                    <textarea name="video_profil_data[deskripsi]" rows="2"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $videoData['deskripsi'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Group 5: Indeks Kepuasan Masyarakat (SKM) -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>5. Capaian Survei Kepuasan Masyarakat (SKM)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Mengubah nilai Indeks Kepuasan Masyarakat (IKM) pada Section SKM.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nilai IKM (Skala 100)</label>
                    <input type="text" name="skm_data[nilai_ikm]" value="{{ $skmData['nilai_ikm'] ?? '' }}" placeholder="88.65"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-bold text-emerald-400">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Predikat Mutu</label>
                    <input type="text" name="skm_data[predikat]" value="{{ $skmData['predikat'] ?? '' }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Periode Penilaian</label>
                    <input type="text" name="skm_data[periode]" value="{{ $skmData['periode'] ?? '' }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <p class="sm:col-span-3 -mt-3 text-[11px] text-slate-500">Label kategori di bawah nilai (mis. "Sangat Baik (Kategori A)") dihitung otomatis dari Nilai IKM sesuai PermenPAN-RB No. 14 Tahun 2017.</p>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Judul Section SKM</label>
                    <input type="text" name="skm_data[judul]" value="{{ $skmData['judul'] ?? '' }}" placeholder="Survei Kepuasan Masyarakat (SKM) Online"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-3">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi SKM</label>
                    <textarea name="skm_data[deskripsi]" rows="2"
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $skmData['deskripsi'] ?? '' }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">URL Tautan Form SKM</label>
                    <input type="url" name="skm_data[url]" value="{{ $skmData['url'] ?? '' }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Teks Tombol SKM</label>
                    <input type="text" name="skm_data[cta]" value="{{ $skmData['cta'] ?? '' }}" placeholder="Isi Survei Kepuasan Sekarang"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <p class="sm:col-span-3 -mt-3 text-[11px] text-slate-500">Section SKM disembunyikan jika judul dan nilai IKM sama-sama kosong. Tombol hanya tampil jika URL diisi.</p>
            </div>
        </div>

        @php
            $maklumatData = \App\Models\SiteSetting::get('maklumat_pelayanan_data', []);
            $maklumatData = is_array($maklumatData) ? $maklumatData : [];
        @endphp

        <!-- Group 6: Maklumat Pelayanan -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                    <span>6. Maklumat Pelayanan</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Banner Maklumat Pelayanan pada halaman /layanan. Jika judul dan deskripsi dikosongkan, banner tidak ditampilkan.</p>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Kutipan Judul Maklumat</label>
                    <input type="text" name="maklumat_pelayanan_data[judul]" value="{{ old('maklumat_pelayanan_data.judul', $maklumatData['judul'] ?? '') }}" maxlength="200"
                           placeholder="Contoh: &quot;Melayani dengan Hati, Cepat, Tepat, dan Berintegritas&quot;"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('maklumat_pelayanan_data.judul')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Deskripsi Maklumat</label>
                    <textarea name="maklumat_pelayanan_data[deskripsi]" rows="3" maxlength="1000"
                              placeholder="Pernyataan kesanggupan menyelenggarakan pelayanan sesuai standar..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('maklumat_pelayanan_data.deskripsi', $maklumatData['deskripsi'] ?? '') }}</textarea>
                    @error('maklumat_pelayanan_data.deskripsi')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">File PDF SK Standar Pelayanan</label>
                    @php
                        $maklumatFile = !empty($maklumatData['file']) ? $maklumatData['file'] : null;
                    @endphp
                    @if($maklumatFile)
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-3 px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl">
                            <a href="{{ asset($maklumatFile) }}" target="_blank" rel="noopener" class="text-xs font-semibold text-blue-400 hover:text-blue-300 break-all">
                                {{ basename($maklumatFile) }}
                            </a>
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="hapus_maklumat_file" value="1" class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-rose-600 focus:ring-rose-500">
                                <span class="text-xs text-rose-400 font-semibold">Hapus file ini</span>
                            </label>
                        </div>
                    @endif
                    <input type="file" name="maklumat_pelayanan_file" accept=".pdf,application/pdf"
                           class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer border border-slate-800 rounded-xl bg-slate-950 p-1 focus:outline-none">
                    <span class="text-[11px] text-slate-500 mt-1 block">Format PDF, maksimal 10 MB. {{ $maklumatFile ? 'Mengunggah file baru akan menggantikan file saat ini.' : '' }} Jika belum ada file, tombol "Unduh SK Standar Pelayanan" tidak ditampilkan.</span>
                    @error('maklumat_pelayanan_file')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        @php
            $kelasInput = 'w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500';
            $kelasLabel = 'block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2';
            $jalurForm = [
                'jalur_cepat_perizinan' => ['judul' => 'Kartu Jalur Perizinan', 'data' => \App\Models\SiteSetting::getArray('jalur_cepat_perizinan')],
                'jalur_cepat_investasi' => ['judul' => 'Kartu Jalur Investasi', 'data' => \App\Models\SiteSetting::getArray('jalur_cepat_investasi')],
            ];
            $pengaduanForm = \App\Models\SiteSetting::getArray('pengaduan_data');
            $konsultasiForm = \App\Models\SiteSetting::getArray('konsultasi_data');
            $halPengaduanForm = \App\Models\SiteSetting::getArray('pengaduan_halaman_data');
            $standarRisikoForm = \App\Models\SiteSetting::getArray('standar_risiko_data');
            $tipsBerkasForm = \App\Models\SiteSetting::getArray('tips_berkas_data');
            $newsletterForm = \App\Models\SiteSetting::getArray('newsletter_data');
        @endphp

        <!-- Group 7: Jalur Cepat -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>7. Jalur Cepat (Beranda)</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Dua kartu pilihan untuk pemohon izin dan calon investor. Kartu tanpa judul tidak ditampilkan. Tautan cepat yang label atau URL-nya kosong dilewati.</p>
            </div>

            @foreach($jalurForm as $kunciJalur => $jalur)
            <div class="space-y-4 {{ $loop->first ? '' : 'pt-6 border-t border-slate-800' }}">
                <h4 class="text-sm font-bold text-blue-300">{{ $jalur['judul'] }}</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="{{ $kelasLabel }}">Badge</label>
                        <input type="text" name="{{ $kunciJalur }}[badge]" value="{{ $jalur['data']['badge'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">Judul Kartu</label>
                        <input type="text" name="{{ $kunciJalur }}[judul]" value="{{ $jalur['data']['judul'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="{{ $kelasLabel }}">Deskripsi</label>
                        <textarea name="{{ $kunciJalur }}[deskripsi]" rows="2" class="{{ $kelasInput }}">{{ $jalur['data']['deskripsi'] ?? '' }}</textarea>
                    </div>
                    @for($i = 0; $i < 3; $i++)
                    <div>
                        <label class="{{ $kelasLabel }}">Tautan Cepat {{ $i + 1 }}: Label</label>
                        <input type="text" name="{{ $kunciJalur }}[tautan_cepat][{{ $i }}][label]" value="{{ $jalur['data']['tautan_cepat'][$i]['label'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">Tautan Cepat {{ $i + 1 }}: URL</label>
                        <input type="text" name="{{ $kunciJalur }}[tautan_cepat][{{ $i }}][url]" value="{{ $jalur['data']['tautan_cepat'][$i]['url'] ?? '' }}" placeholder="https://... atau #cek-persyaratan" class="{{ $kelasInput }}">
                    </div>
                    @endfor
                    <div>
                        <label class="{{ $kelasLabel }}">Teks Tombol</label>
                        <input type="text" name="{{ $kunciJalur }}[cta_label]" value="{{ $jalur['data']['cta_label'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">URL Tombol</label>
                        <input type="text" name="{{ $kunciJalur }}[cta_url]" value="{{ $jalur['data']['cta_url'] ?? '' }}" placeholder="#alur-perizinan" class="{{ $kelasInput }}">
                    </div>
                </div>
            </div>
            @endforeach
            <p class="text-[11px] text-slate-500">Tautan ke wa.me otomatis memakai Nomor WhatsApp Pelayanan di atas.</p>
        </div>

        <!-- Group 8: Pengaduan & Konsultasi -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    <span>8. Pengaduan & Konsultasi</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Kartu Pengaduan & Konsultasi di beranda dan kartu samping di halaman Pengaduan. Bagian kosong tidak ditampilkan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <h4 class="sm:col-span-2 text-sm font-bold text-rose-300">Kartu Saluran Pengaduan (SP4N-LAPOR!)</h4>
                <div>
                    <label class="{{ $kelasLabel }}">Judul</label>
                    <input type="text" name="pengaduan_data[judul]" value="{{ $pengaduanForm['judul'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div>
                    <label class="{{ $kelasLabel }}">Teks Tombol</label>
                    <input type="text" name="pengaduan_data[cta]" value="{{ $pengaduanForm['cta'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Deskripsi</label>
                    <textarea name="pengaduan_data[deskripsi]" rows="2" class="{{ $kelasInput }}">{{ $pengaduanForm['deskripsi'] ?? '' }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">URL Portal Pengaduan</label>
                    <input type="url" name="pengaduan_data[url]" value="{{ old('pengaduan_data.url', $pengaduanForm['url'] ?? '') }}" placeholder="https://www.lapor.go.id" class="{{ $kelasInput }}">
                    @error('pengaduan_data.url')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-[11px] text-slate-500">Juga dipakai untuk tautan SP4N-LAPOR! di halaman Pengaduan.</p>
                </div>

                <h4 class="sm:col-span-2 pt-4 border-t border-slate-800 text-sm font-bold text-emerald-300">Kartu Konsultasi WhatsApp</h4>
                <div>
                    <label class="{{ $kelasLabel }}">Judul</label>
                    <input type="text" name="konsultasi_data[judul]" value="{{ $konsultasiForm['judul'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div>
                    <label class="{{ $kelasLabel }}">Teks Tombol</label>
                    <input type="text" name="konsultasi_data[cta]" value="{{ $konsultasiForm['cta'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Deskripsi</label>
                    <textarea name="konsultasi_data[deskripsi]" rows="2" class="{{ $kelasInput }}">{{ $konsultasiForm['deskripsi'] ?? '' }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Teks Pesan Awal WhatsApp</label>
                    <input type="text" name="konsultasi_data[pesan]" value="{{ $konsultasiForm['pesan'] ?? '' }}" placeholder="Halo Admin DPMPTSP, saya ingin konsultasi layanan" class="{{ $kelasInput }}">
                    <p class="mt-1.5 text-[11px] text-slate-500">Nomor tujuan memakai Nomor WhatsApp Pelayanan. Tombol tersembunyi jika nomor belum diisi.</p>
                </div>

                <h4 class="sm:col-span-2 pt-4 border-t border-slate-800 text-sm font-bold text-blue-300">Halaman Pengaduan: Alur Tindak Lanjut</h4>
                @for($i = 0; $i < 3; $i++)
                <div>
                    <label class="{{ $kelasLabel }}">Langkah {{ $i + 1 }}: Judul</label>
                    <input type="text" name="pengaduan_halaman_data[alur][{{ $i }}][judul]" value="{{ $halPengaduanForm['alur'][$i]['judul'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div>
                    <label class="{{ $kelasLabel }}">Langkah {{ $i + 1 }}: Keterangan</label>
                    <input type="text" name="pengaduan_halaman_data[alur][{{ $i }}][deskripsi]" value="{{ $halPengaduanForm['alur'][$i]['deskripsi'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                @endfor
                <div>
                    <label class="{{ $kelasLabel }}">Standar Respons Pelayanan</label>
                    <input type="text" name="pengaduan_halaman_data[standar_respons]" value="{{ $halPengaduanForm['standar_respons'] ?? '' }}" placeholder="Maks. 1 x 24 Jam Kerja" class="{{ $kelasInput }}">
                </div>
                <div>
                    <label class="{{ $kelasLabel }}">Keterangan SP4N-LAPOR!</label>
                    <input type="text" name="pengaduan_halaman_data[lapor_deskripsi]" value="{{ $halPengaduanForm['lapor_deskripsi'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
            </div>
        </div>

        <!-- Group 9: Informasi Perizinan -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>9. Informasi Perizinan</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Standar waktu per tingkat risiko (halaman Alur Perizinan) dan tips berkas (halaman Cek Persyaratan). Baris tanpa judul tidak ditampilkan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <h4 class="sm:col-span-2 text-sm font-bold text-amber-300">Standar Pelayanan Sesuai Tingkat Risiko (OSS RBA)</h4>
                @for($i = 0; $i < 4; $i++)
                <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-4 gap-3 {{ $i > 0 ? 'pt-3 border-t border-slate-800/70' : '' }}">
                    <div>
                        <label class="{{ $kelasLabel }}">Tingkat Risiko {{ $i + 1 }}</label>
                        <input type="text" name="standar_risiko_data[{{ $i }}][tingkat]" value="{{ $standarRisikoForm[$i]['tingkat'] ?? '' }}" placeholder="Risiko Rendah (R)" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">Judul</label>
                        <input type="text" name="standar_risiko_data[{{ $i }}][judul]" value="{{ $standarRisikoForm[$i]['judul'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">Waktu</label>
                        <input type="text" name="standar_risiko_data[{{ $i }}][waktu]" value="{{ $standarRisikoForm[$i]['waktu'] ?? '' }}" placeholder="3 – 5 Hari Kerja" class="{{ $kelasInput }}">
                    </div>
                    <div>
                        <label class="{{ $kelasLabel }}">Keterangan</label>
                        <input type="text" name="standar_risiko_data[{{ $i }}][deskripsi]" value="{{ $standarRisikoForm[$i]['deskripsi'] ?? '' }}" class="{{ $kelasInput }}">
                    </div>
                </div>
                @endfor

                <h4 class="sm:col-span-2 pt-4 border-t border-slate-800 text-sm font-bold text-amber-300">Tips Sukses Validasi Berkas</h4>
                @for($i = 0; $i < 3; $i++)
                <div>
                    <label class="{{ $kelasLabel }}">Tips {{ $i + 1 }}: Judul</label>
                    <input type="text" name="tips_berkas_data[{{ $i }}][judul]" value="{{ $tipsBerkasForm[$i]['judul'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div>
                    <label class="{{ $kelasLabel }}">Tips {{ $i + 1 }}: Isi</label>
                    <input type="text" name="tips_berkas_data[{{ $i }}][isi]" value="{{ $tipsBerkasForm[$i]['isi'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                @endfor
            </div>
        </div>

        <!-- Group 10: Teks Tambahan Beranda -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="border-b border-slate-800 pb-4">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    <span>10. Teks Tambahan Beranda</span>
                </h3>
                <p class="text-xs text-slate-400 mt-1">Isian kosong tidak ditampilkan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Label Periode Angka Capaian</label>
                    <input type="text" name="angka_kunci_periode" value="{{ optional($settings->get('angka_kunci_periode'))->value }}" placeholder="Contoh: Data Tahun 2025" class="{{ $kelasInput }}">
                    <p class="mt-1.5 text-[11px] text-slate-500">Badge di atas section Capaian Kinerja.</p>
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Judul Ajakan Newsletter (Footer)</label>
                    <input type="text" name="newsletter_data[judul]" value="{{ $newsletterForm['judul'] ?? '' }}" class="{{ $kelasInput }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="{{ $kelasLabel }}">Deskripsi Ajakan Newsletter (Footer)</label>
                    <textarea name="newsletter_data[deskripsi]" rows="2" class="{{ $kelasInput }}">{{ $newsletterForm['deskripsi'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-4">
            <button type="submit"
                    class="px-6 py-3 rounded-xl font-bold text-sm text-white bg-blue-600 hover:bg-blue-500 shadow-lg shadow-blue-600/30 transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Simpan Semua Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection

