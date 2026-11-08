@extends('layouts.admin')

@section('title', 'Mitra & Instansi')
@section('page-title', 'Mitra Strategis & Instansi Terkait')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Instansi kementerian, lembaga, dan pemerintah daerah mitra pelayanan DPMPTSP.</p>
        <a href="{{ route('admin.partners.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Mitra</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4 w-12 text-center">Urutan</th>
                    <th class="py-3.5 px-4">Nama Lembaga / Instansi</th>
                    <th class="py-3.5 px-4">Deskripsi Sinergi</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($partners as $p)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-400">{{ $p->urutan }}</td>
                        <td class="py-3.5 px-4 font-bold text-white flex items-center gap-3">
                            <span class="w-12 h-10 rounded-lg bg-slate-950 border border-slate-700 flex items-center justify-center p-1 overflow-hidden shrink-0">
                                @if($p->logo)
                                    <img src="{{ asset($p->logo) }}" alt="Logo {{ $p->nama }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <span class="text-blue-400 font-bold text-xs">{{ $p->singkatan ?: substr($p->nama, 0, 2) }}</span>
                                @endif
                            </span>
                            <div>
                                {{ $p->nama }}
                                <a href="{{ $p->url }}" target="_blank" class="text-xs font-normal text-blue-400 block hover:underline">{{ $p->url }}</a>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300 max-w-sm">{{ $p->deskripsi }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $p->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.partners.edit', $p->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.partners.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mitra ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-500">Belum ada data mitra instansi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

