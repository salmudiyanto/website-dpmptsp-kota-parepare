@extends('layouts.admin')

@section('title', 'Katalog Proyek Investasi')
@section('page-title', 'Katalog Proyek Investasi & Titik Peta')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar proyek prioritas, status kesiapan IPRO, dan koordinat penanda Leaflet peta geospasial.</p>
        <a href="{{ route('admin.investment-projects.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Proyek</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Nama Proyek</th>
                    <th class="py-3.5 px-4">Sektor / Lokasi</th>
                    <th class="py-3.5 px-4">Nilai Investasi</th>
                    <th class="py-3.5 px-4">Status IPRO</th>
                    <th class="py-3.5 px-4 text-center">Peta</th>
                    <th class="py-3.5 px-4 text-center">Featured</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($projects as $p)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white max-w-xs">
                            {{ $p->judul }}
                            <div class="text-xs font-normal text-slate-400 font-mono">{{ $p->slug }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <span class="text-blue-400 font-semibold block">{{ $p->sektor }}</span>
                            <span class="text-slate-400">{{ $p->lokasi }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-bold text-emerald-400">
                            {{ $p->nilai_investasi }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-500/10 text-amber-400 border border-amber-500/20">{{ $p->status }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($p->tampil_di_peta && $p->lat && $p->lng)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-bold bg-blue-500/10 text-blue-400" title="{{ $p->lat }}, {{ $p->lng }}">
                                    <span class="w-2 h-2 rounded-full" style="background-color: {{ $p->warna_marker }}"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="text-xs text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $p->is_featured ? 'bg-indigo-500/20 text-indigo-300' : 'bg-slate-800 text-slate-500' }}">
                                {{ $p->is_featured ? 'Beranda' : 'Detail' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.investment-projects.edit', $p->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.investment-projects.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek investasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-500">Belum ada proyek investasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

