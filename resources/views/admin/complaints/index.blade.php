@extends('layouts.admin')

@section('title', 'Kelola Pengaduan Masyarakat')
@section('page-title', 'Pengaduan & Aspirasi Layanan Masyarakat')

@section('content')
<div class="space-y-6">

    <!-- Header Deskripsi & Statistik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Total Pengaduan</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-white">{{ $totalCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Menunggu Jawaban</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-rose-400">{{ $menungguCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 sm:p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 block mb-1">Sudah Dijawab</span>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-extrabold text-emerald-400">{{ $dijawabCount }}</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar: Filter Tabs & Pencarian -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col md:flex-row items-center justify-between gap-4">
        <!-- Tabs Filter -->
        <div class="flex items-center gap-2 w-full md:w-auto overflow-x-auto">
            <a href="{{ route('admin.complaints.index') }}" 
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ empty($status) ? 'bg-blue-600 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                Semua ({{ $totalCount }})
            </a>
            <a href="{{ route('admin.complaints.index', ['status' => 'menunggu', 'search' => $search]) }}" 
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ $status === 'menunggu' ? 'bg-rose-600 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                Menunggu ({{ $menungguCount }})
            </a>
            <a href="{{ route('admin.complaints.index', ['status' => 'dijawab', 'search' => $search]) }}" 
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition whitespace-nowrap {{ $status === 'dijawab' ? 'bg-emerald-600 text-white' : 'bg-slate-800 text-slate-400 hover:text-white' }}">
                Sudah Dijawab ({{ $dijawabCount }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.complaints.index') }}" method="GET" class="w-full md:w-72">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $search }}" 
                    placeholder="Cari nama, kontak, atau kata..." 
                    class="w-full pl-9 pr-3 py-2 bg-slate-950 border border-slate-800 rounded-xl text-white text-xs placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Pengaduan -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 w-36">Waktu Masuk</th>
                        <th class="py-3.5 px-4 w-48">Nama Pelapor</th>
                        <th class="py-3.5 px-4 w-48">Kontak Balasan</th>
                        <th class="py-3.5 px-4">Uraian Pengaduan</th>
                        <th class="py-3.5 px-4 w-32 text-center">Status</th>
                        <th class="py-3.5 px-4 w-36 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($complaints as $idx => $item)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-500">
                                {{ $complaints->firstItem() + $idx }}
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-400 whitespace-nowrap">
                                <div>{{ $item->created_at->format('d M Y') }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $item->created_at->format('H:i') }} WITA</div>
                            </td>
                            <td class="py-3.5 px-4 font-bold text-white text-xs">
                                {{ $item->nama_lengkap }}
                            </td>
                            <td class="py-3.5 px-4 text-xs space-y-1">
                                @if($item->whatsapp)
                                    <div class="inline-flex items-center gap-1.5 text-emerald-400 font-mono">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/></svg>
                                        <span>{{ $item->whatsapp }}</span>
                                    </div>
                                @endif
                                @if($item->email)
                                    <div class="inline-flex items-center gap-1.5 text-blue-400 font-mono">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span class="truncate max-w-[150px]">{{ $item->email }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-300 max-w-xs md:max-w-md">
                                <p class="line-clamp-2 leading-relaxed">{{ $item->isi_aduan }}</p>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                @if($item->status === 'dijawab')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>Dijawab</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30 animate-pulse">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Menunggu</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a 
                                        href="{{ route('admin.complaints.show', $item->id) }}" 
                                        class="px-3 py-1.5 text-xs font-bold rounded-xl {{ $item->status === 'dijawab' ? 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white' : 'bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-600/30' }} transition flex items-center gap-1"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                        <span>{{ $item->status === 'dijawab' ? 'Lihat / Edit' : 'Jawab' }}</span>
                                    </a>

                                    <form action="{{ route('admin.complaints.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus aduan dari {{ addslashes($item->nama_lengkap) }}? Data yang dihapus tidak dapat dipulihkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-xs rounded-xl bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition" title="Hapus Pengaduan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-xs text-slate-500">
                                <div class="w-12 h-12 rounded-2xl bg-slate-800/60 text-slate-600 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-400">Tidak ada pengaduan masyarakat ditemukan</p>
                                <p class="text-xs text-slate-600 mt-1">Pengaduan baru dari formulir publik akan otomatis tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($complaints->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $complaints->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

