@extends('layouts.admin')

@section('title', 'Aplikasi Layanan Resmi')
@section('page-title', 'Direktori Aplikasi Layanan Resmi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar portal dan aplikasi perizinan, investasi, dan pengaduan yang tampil di beranda dan halaman /layanan.</p>
        <a href="{{ route('admin.service-apps.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Aplikasi</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4 w-12 text-center">Urutan</th>
                    <th class="py-3.5 px-4 w-20 text-center">Logo</th>
                    <th class="py-3.5 px-4">Nama Aplikasi</th>
                    <th class="py-3.5 px-4">Pengelola</th>
                    <th class="py-3.5 px-4">Kategori / Badge</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($apps as $app)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 text-center text-xs font-mono text-slate-400">{{ $app->urutan }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="w-16 h-10 mx-auto rounded-lg overflow-hidden border border-slate-700 bg-slate-950 flex items-center justify-center p-1 shadow-inner">
                                <img src="{{ $app->gambar_url }}" alt="{{ $app->nama }}" class="max-w-full max-h-full object-contain" onerror="this.onerror=null; this.src='{{ asset('images/aplikasi/oss-rba.svg') }}';">
                            </div>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-white">
                            {{ $app->nama }}
                            <div class="text-xs font-normal text-slate-400 truncate max-w-xs">{{ $app->url }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300">{{ $app->pengelola }}</td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20 mr-1">{{ $app->kategori }}</span>
                            @if($app->badge)
                                <span class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">{{ $app->badge }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $app->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $app->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.service-apps.edit', $app->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.service-apps.destroy', $app->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aplikasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-xs text-slate-500">Belum ada data aplikasi layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

