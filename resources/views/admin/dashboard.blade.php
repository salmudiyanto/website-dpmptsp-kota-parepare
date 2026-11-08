@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('page-title', 'Dashboard Ringkasan CMS')

@section('content')
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-900/60 via-slate-900 to-slate-900 border border-blue-500/20 p-6 sm:p-8">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-400/30 mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Sistem Aktif & Terhubung Database
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Selamat Datang di Panel CMS DPMPTSP Kota Parepare
            </h1>
            <p class="mt-2 text-sm text-slate-300">
                Kelola data perizinan, proyek investasi, direktori aplikasi, publikasi warta, dan pengaturan konten website secara terpusat dan real-time.
            </p>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Stat 1: Warta Berita -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Warta Berita</p>
                    <p class="mt-2 text-3xl font-bold text-white">{{ $stats['total_berita'] }}</p>
                    <p class="mt-1 text-xs text-slate-400">Artikel & Pengumuman</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stat 2: Dokumen Unduhan -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Berkas Unduhan</p>
                    <p class="mt-2 text-3xl font-bold text-white">{{ $stats['total_unduhan'] }}</p>
                    <p class="mt-1 text-xs text-emerald-400 font-medium">{{ number_format($stats['total_unduh_count']) }}x diunduh publik</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stat 3: Proyek Investasi -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Proyek Investasi</p>
                    <p class="mt-2 text-3xl font-bold text-white">{{ $stats['total_proyek'] }}</p>
                    <p class="mt-1 text-xs text-amber-400 font-medium">Titik Peta Geospasial</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Stat 4: Direktori Layanan -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-5 hover:border-slate-700 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Aplikasi & Izin</p>
                    <p class="mt-2 text-3xl font-bold text-white">{{ $stats['total_aplikasi'] }} <span class="text-base text-slate-400 font-normal">/ {{ $stats['total_izin'] }} Izin</span></p>
                    <p class="mt-1 text-xs text-purple-400 font-medium">Layanan Perizinan</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent News (Superadmin only or Read-only view) -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">Warta Berita Terbaru</h3>
                @if(Auth::user() && Auth::user()->role === 'superadmin')
                    <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300">Lihat Semua &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-slate-800/80">
                @forelse($recentNews as $news)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-800/40 transition">
                        <div class="min-w-0 pr-4">
                            <p class="text-sm font-semibold text-white truncate">{{ $news->judul }}</p>
                            <div class="flex items-center gap-2 mt-1 text-xs text-slate-400">
                                <span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400">{{ $news->kategori }}</span>
                                <span>{{ $news->published_at ? $news->published_at->format('d M Y') : 'Draft' }}</span>
                            </div>
                        </div>
                        @if(Auth::user() && Auth::user()->role === 'superadmin')
                            <a href="{{ route('admin.news.edit', $news->id) }}" class="text-xs font-medium text-slate-400 hover:text-white px-2 py-1 rounded bg-slate-800">
                                Edit
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400">Belum ada warta berita.</div>
                @endforelse
            </div>
        </div>

        <!-- Top Downloads -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white uppercase tracking-wider">Dokumen Paling Sering Diunduh</h3>
                @if(Auth::user() && in_array(Auth::user()->role, ['superadmin', 'perizinan']))
                    <a href="{{ route('admin.downloads.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300">Lihat Semua &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-slate-800/80">
                @forelse($topDownloads as $doc)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-800/40 transition">
                        <div class="min-w-0 pr-4">
                            <p class="text-sm font-semibold text-white truncate">{{ $doc->judul }}</p>
                            <div class="flex items-center gap-2 mt-1 text-xs text-slate-400">
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300">{{ $doc->tipe_file }} ({{ $doc->ukuran_file }})</span>
                                <span class="text-emerald-400 font-medium">{{ number_format($doc->unduh_count) }} kali diunduh</span>
                            </div>
                        </div>
                        @if(Auth::user() && in_array(Auth::user()->role, ['superadmin', 'perizinan']))
                            <a href="{{ route('admin.downloads.edit', $doc->id) }}" class="text-xs font-medium text-slate-400 hover:text-white px-2 py-1 rounded bg-slate-800">
                                Edit
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="p-6 text-center text-xs text-slate-400">Belum ada dokumen unduhan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

