@extends('layouts.admin')

@section('title', 'Modal Pengumuman')
@section('page-title', 'Kelola Modal Pengumuman Halaman Utama')

@section('content')
<div class="space-y-6">

    <!-- Header & Info Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-slate-400">
                Pengumuman aktif akan otomatis muncul sebagai modal besar (*pop-up*) saat pengunjung membuka Beranda website.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Pengumuman Baru</span>
            </a>
        </div>
    </div>

    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Kartu Statistik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Total Pengumuman</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-white">{{ $totalCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Sedang Aktif Tayang</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-emerald-400">{{ $activeCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Nonaktif (Disembunyikan)</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-slate-400">{{ $inactiveCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Pengumuman -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-4 w-14 text-center">Urutan</th>
                        <th class="py-3.5 px-4 w-28">Pratinjau</th>
                        <th class="py-3.5 px-4">Judul & Keterangan</th>
                        <th class="py-3.5 px-4 w-36">Jenis Media</th>
                        <th class="py-3.5 px-4 w-36 text-center">Status Tayang</th>
                        <th class="py-3.5 px-4 w-32 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($announcements as $item)
                        <tr class="hover:bg-slate-800/40 transition">
                            <!-- Urutan -->
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-400">
                                {{ $item->urutan }}
                            </td>

                            <!-- Pratinjau Media -->
                            <td class="py-3.5 px-4">
                                <div class="w-20 h-14 rounded-xl bg-slate-950 border border-slate-800 overflow-hidden flex items-center justify-center shrink-0">
                                    @if($item->tipe_media === 'gambar' && $item->media_path)
                                        <img src="{{ asset($item->media_path) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
                                    @elseif($item->tipe_media === 'video_upload')
                                        <div class="flex flex-col items-center justify-center text-blue-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-[9px] uppercase font-bold mt-0.5">MP4</span>
                                        </div>
                                    @elseif($item->tipe_media === 'youtube')
                                        <div class="flex flex-col items-center justify-center text-red-500">
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                            <span class="text-[9px] uppercase font-bold mt-0.5">YouTube</span>
                                        </div>
                                    @else
                                        <span class="text-[10px] text-slate-500">Kosong</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Judul & Tautan -->
                            <td class="py-3.5 px-4 max-w-xs md:max-w-md">
                                <h4 class="font-bold text-white text-xs leading-snug">
                                    {{ $item->judul ?: '(Tanpa Judul Teks)' }}
                                </h4>
                                @if($item->tautan_url)
                                    <div class="mt-1 flex items-center gap-1 text-[11px] text-blue-400">
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <a href="{{ $item->tautan_url }}" target="_blank" rel="noopener noreferrer" class="hover:underline truncate max-w-xs block">
                                            {{ $item->tautan_label ?: 'Lihat Selengkapnya' }} ({{ $item->tautan_url }})
                                        </a>
                                    </div>
                                @endif
                            </td>

                            <!-- Jenis Media -->
                            <td class="py-3.5 px-4 text-xs whitespace-nowrap">
                                @if($item->tipe_media === 'gambar')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Gambar Poster</span>
                                    </span>
                                @elseif($item->tipe_media === 'video_upload')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Video Lokal MP4</span>
                                    </span>
                                @elseif($item->tipe_media === 'youtube')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-400 border border-rose-500/20 font-medium">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        <span>Video YouTube</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Sakelar Status Aktif / Nonaktif -->
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <form action="{{ route('admin.announcements.toggle', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition shadow-sm {{ $item->is_active ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500 hover:text-white' : 'bg-slate-800 text-slate-400 border border-slate-700 hover:bg-slate-700 hover:text-white' }}"
                                        title="Klik untuk mengubah status aktif/nonaktif"
                                    >
                                        <span class="w-2 h-2 rounded-full {{ $item->is_active ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                                        <span>{{ $item->is_active ? 'Aktif (Tayang)' : 'Nonaktif' }}</span>
                                    </button>
                                </form>
                            </td>

                            <!-- Aksi (Edit & Hapus) -->
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a 
                                        href="{{ route('admin.announcements.edit', $item->id) }}" 
                                        class="p-2 text-xs rounded-xl bg-slate-800 hover:bg-slate-700 text-white transition"
                                        title="Ubah Pengumuman"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    <form action="{{ route('admin.announcements.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="p-2 text-xs rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition"
                                            title="Hapus Pengumuman"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-xs text-slate-500">
                                <div class="w-12 h-12 rounded-2xl bg-slate-800/60 text-slate-600 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-400">Belum ada pengumuman yang dibuat</p>
                                <p class="text-xs text-slate-600 mt-1">Klik tombol "Tambah Pengumuman Baru" di atas untuk membuat pop-up pengumuman.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($announcements->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

