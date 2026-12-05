@extends('layouts.admin')

@section('title', 'Galeri Dokumentasi')
@section('page-title', 'Galeri Dokumentasi Pelayanan & Kegiatan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Album dokumentasi kegiatan (foto dan video): tatap muka MPP, kunjungan lapangan tim teknis, dan forum konsultasi publik.</p>
        <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Album</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galleries as $g)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-lg group hover:border-slate-700 transition">
                <div class="aspect-video relative overflow-hidden bg-slate-950">
                    <img src="{{ $g->gambar_url }}" alt="{{ $g->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-900/80 backdrop-blur text-blue-400 border border-slate-700/50">
                        {{ $g->kategori }}
                    </span>
                    <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-900/80 backdrop-blur text-slate-200 border border-slate-700/50">
                        {{ max($g->foto_media_count, 1) }} foto @if($g->video_media_count > 0)&bull; {{ $g->video_media_count }} video @endif
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-white text-sm line-clamp-1">{{ $g->judul }}</h4>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $g->tanggal_kegiatan ? $g->tanggal_kegiatan->format('d M Y') : '-' }} &bull; Urutan #{{ $g->urutan }}
                    </p>
                    <div class="mt-4 pt-3 border-t border-slate-800 flex items-center justify-between">
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold {{ $g->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                            {{ $g->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.galleries.edit', $g->id) }}" class="px-2 py-1 rounded bg-slate-800 hover:bg-slate-700 text-xs text-white">Edit</a>
                            <form action="{{ route('admin.galleries.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Hapus album ini beserta semua foto dan videonya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2 py-1 rounded bg-rose-500/10 hover:bg-rose-500 text-xs text-rose-400 hover:text-white transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-xs text-slate-500 bg-slate-900/50 rounded-2xl border border-slate-800">
                Belum ada album dokumentasi kegiatan.
            </div>
        @endforelse
    </div>
</div>
@endsection

