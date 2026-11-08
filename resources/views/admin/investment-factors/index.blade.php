@extends('layouts.admin')

@section('title', 'Faktor Keunggulan Investasi')
@section('page-title', '5 Faktor Keunggulan Investasi Parepare')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Konten Bento Grid Section "Mengapa Memilih Berinvestasi di Parepare".</p>
        <a href="{{ route('admin.investment-factors.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Faktor</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Nomor & Judul</th>
                    <th class="py-3.5 px-4">Icon SVG</th>
                    <th class="py-3.5 px-4">Badges Kunci</th>
                    <th class="py-3.5 px-4 text-center">Tipe Grid</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($factors as $f)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white max-w-md">
                            <span class="text-xs text-blue-400 block font-normal">{{ $f->nomor_label }}</span>
                            {{ $f->judul }}
                            <p class="text-xs font-normal text-slate-400 line-clamp-1 mt-0.5">{{ $f->deskripsi }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-amber-400">{{ $f->icon }}</td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap gap-1 max-w-xs">
                                @if(is_array($f->badges))
                                    @foreach(array_slice($f->badges, 0, 3) as $b)
                                        <span class="px-2 py-0.5 rounded text-[11px] bg-slate-800 text-slate-300">{{ $b }}</span>
                                    @endforeach
                                    @if(count($f->badges) > 3)
                                        <span class="text-[11px] text-slate-500">+{{ count($f->badges) - 3 }}</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-center text-xs">
                            <span class="px-2 py-0.5 rounded font-semibold {{ $f->is_highlight_full ? 'bg-amber-500/20 text-amber-400' : 'bg-slate-800 text-slate-400' }}">
                                {{ $f->is_highlight_full ? 'Full Width (12 Kolom)' : 'Bento Box' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $f->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $f->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.investment-factors.edit', $f->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.investment-factors.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus faktor keunggulan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-slate-500">Belum ada faktor keunggulan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

