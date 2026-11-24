@extends('layouts.admin')

@section('title', 'Kelola Operator CMS')
@section('page-title', 'Manajemen Pengguna & Operator CMS')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar staf kedinasan yang memiliki akses ke panel administrasi CMS DPMPTSP.</p>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Operator</span>
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Nama Lengkap</th>
                    <th class="py-3.5 px-4">Alamat Email</th>
                    <th class="py-3.5 px-4 text-center">Hak Akses (Role)</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 font-bold text-white flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-bold text-white">
                                {{ substr($u->name, 0, 1) }}
                            </div>
                            <span>{{ $u->name }}</span>
                            @if($u->id === auth()->id())
                                <span class="px-2 py-0.5 rounded text-[10px] bg-blue-500/20 text-blue-400 border border-blue-500/30 font-semibold">Anda</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-slate-300">{{ $u->email }}</td>
                        <td class="py-3.5 px-4 text-center">
                            @php
                                $roleBadgeClasses = [
                                    'superadmin' => 'bg-amber-500/20 text-amber-400 border border-amber-500/30',
                                    'pengaduan' => 'bg-rose-500/20 text-rose-400 border border-rose-500/30',
                                    'perizinan' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
                                    'penanaman_modal' => 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30',
                                    'editor' => 'bg-violet-500/20 text-violet-400 border border-violet-500/30',
                                    'sekretariat' => 'bg-cyan-500/20 text-cyan-400 border border-cyan-500/30',
                                ];
                                $badgeClass = $roleBadgeClasses[$u->role] ?? 'bg-slate-500/20 text-slate-400 border border-slate-500/30';
                            @endphp
                            <span class="inline-block px-2.5 py-0.5 rounded text-xs font-bold {{ $badgeClass }}">
                                {{ $u->role_label }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold {{ $u->is_active ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus operator ini?')">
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
                        <td colspan="5" class="py-8 text-center text-xs text-slate-500">Belum ada akun operator.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection

