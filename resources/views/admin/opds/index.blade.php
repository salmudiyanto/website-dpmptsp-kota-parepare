@extends('layouts.admin')

@section('title', 'OPD')
@section('page-title', 'Master OPD (Organisasi Perangkat Daerah)')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar dinas teknis penanggung jawab perizinan. Dipilih pada menu Master Izin & Syarat dan tampil sebagai kategori pada halaman Cek Persyaratan.</p>
        <a href="{{ route('admin.opds.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah OPD</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Nama Dinas</th>
                    <th class="py-3.5 px-4">Alamat Dinas</th>
                    <th class="py-3.5 px-4">Nama Operator</th>
                    <th class="py-3.5 px-4 text-center">Jumlah Izin</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($opds as $opd)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white">{{ $opd->nama_dinas }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-300 max-w-xs">
                            @if($opd->alamat_dinas)
                                {{ $opd->alamat_dinas }}
                            @else
                                <span class="text-amber-400">Belum diisi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300">
                            @if($opd->nama_operator)
                                {{ $opd->nama_operator }}
                            @else
                                <span class="text-amber-400">Belum diisi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-800 text-slate-300">
                                {{ $opd->permit_types_count }} Izin
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.opds.edit', $opd->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.opds.destroy', $opd->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus OPD ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-500">Belum ada data OPD.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
