@extends('layouts.admin')

@section('title', 'Warta Berita & Pengumuman')
@section('page-title', 'Manajemen Warta Berita & Pengumuman')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Publikasi warta kegiatan kedinasan, sosialisasi regulasi, dan pengumuman resmi pelayanan.</p>
        <a href="{{ route('admin.news.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tulis Berita Baru</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Headline Berita</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Penulis</th>
                    <th class="py-3.5 px-4">Tanggal Rilis</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-center">Featured</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($articles as $art)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white max-w-md">
                            {{ $art->judul }}
                            @if($art->video)<span class="ml-1 inline-block align-middle px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20" title="Berita ini punya video">▶ Video</span>@endif
                            <div class="text-xs font-normal text-slate-400 font-mono truncate">{{ $art->slug }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">{{ $art->kategori }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300">{{ $art->penulis }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-400">{{ $art->published_at ? $art->published_at->format('d M Y H:i') : '-' }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $art->status === 'published' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ ucfirst($art->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($art->is_featured)
                                <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                    Berita Utama
                                </span>
                            @else
                                <span class="text-xs text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.news.edit', $art->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.news.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-500">Belum ada warta berita.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>

        @if($articles->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

