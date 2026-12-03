@extends('layouts.admin')

@section('title', 'Pusat Unduhan')
@section('page-title', Auth::user() && Auth::user()->role === 'sekretariat' ? 'Dokumen Perencanaan & Pelaporan' : 'Pusat Unduhan Formulir & Standar Pelayanan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar dokumen formulir perizinan, SOP, dan regulasi daerah yang dapat diunduh oleh publik.</p>
        <a href="{{ route('admin.downloads.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Dokumen</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Judul Dokumen</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4">Format / Ukuran</th>
                    <th class="py-3.5 px-4 text-center">Diunduh</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($downloads as $doc)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white">
                            {{ $doc->judul }}
                            @if($doc->otomatisDariIzin())
                                <div class="text-[11px] font-semibold text-blue-400">Otomatis dari izin:
                                    @if($doc->izin)<a href="{{ route('admin.permits.edit', $doc->izin->id) }}" class="underline">{{ $doc->izin->nama }}</a>@else - @endif
                                </div>
                            @endif
                            <div class="text-xs font-normal text-slate-400">
                                Terbit: {{ $doc->tanggal_publikasi ? $doc->tanggal_publikasi->format('d M Y') : '-' }}
                                @if($doc->nomor_regulasi) &bull; {{ $doc->nomor_regulasi }} @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">{{ $doc->kategori }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-slate-300">
                            {{ $doc->tipe_file }} ({{ $doc->ukuran_file }})
                        </td>
                        <td class="py-3.5 px-4 text-center text-xs font-medium text-emerald-400">
                            {{ number_format($doc->unduh_count) }}x
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $doc->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $doc->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.downloads.edit', $doc->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                @if($doc->otomatisDariIzin())
                                    <span class="text-[11px] text-slate-500" title="Hapus lewat Master Izin &amp; Syarat">Hapus lewat Master Izin</span>
                                @else
                                <form action="{{ route('admin.downloads.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-slate-500">Belum ada dokumen unduhan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

