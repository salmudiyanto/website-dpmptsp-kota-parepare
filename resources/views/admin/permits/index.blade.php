@extends('layouts.admin')

@section('title', 'Master Izin & Syarat')
@section('page-title', 'Master Jenis Izin & Checklist Persyaratan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Data master perizinan yang tampil pada filter interaktif Section Cek Persyaratan dan Halaman /cek-persyaratan.</p>
        <a href="{{ route('admin.permits.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Jenis Izin</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Nama Perizinan</th>
                    <th class="py-3.5 px-4">OPD</th>
                    <th class="py-3.5 px-4">Biaya & SLA</th>
                    <th class="py-3.5 px-4 text-center">Jumlah Syarat</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($permits as $p)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white">
                            {{ $p->nama }}
                            @if($p->singkatan)
                                <span class="ml-1 inline-block px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300 align-middle">{{ $p->singkatan }}</span>
                            @endif
                            <div class="text-xs font-normal text-slate-400 truncate max-w-sm">{{ $p->dasar_hukum }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">{{ $p->nama_opd ?: '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            <span class="text-emerald-400 font-semibold">{{ $p->biaya }}</span>
                            <span class="text-slate-400 block">{{ $p->durasi }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-800 text-slate-300">
                                {{ $p->requirements->count() }} Dokumen
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $p->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.permits.edit', $p->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.permits.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus master izin ini beserta seluruh persyaratannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-slate-500">Belum ada master izin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

