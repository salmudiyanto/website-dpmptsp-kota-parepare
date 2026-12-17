@extends('layouts.admin')

@section('title', 'Tindak Lanjut Pengaduan')
@section('page-title', 'Tindak Lanjut Pengaduan (Semua Kanal)')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs text-slate-400">Data ini tampil di halaman publik Pengaduan. Isi dari semua kanal, online maupun offline. Terpisah dari menu Pengaduan (aduan dari form website).</p>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.follow-ups.import') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <span>Impor CSV</span>
            </a>
            <a href="{{ route('admin.follow-ups.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.follow-ups.index') }}" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 grid grid-cols-1 md:grid-cols-12 gap-3">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama, isi pengaduan, jenis izin..." aria-label="Cari"
               class="md:col-span-5 px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select name="status" aria-label="Filter status" class="md:col-span-3 px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua status ({{ $totalSemua }})</option>
            @foreach(\App\Models\ComplaintFollowUp::STATUS as $kode => $label)
                <option value="{{ $kode }}" {{ $status === $kode ? 'selected' : '' }}>{{ $label }} ({{ $hitung[$kode] ?? 0 }})</option>
            @endforeach
        </select>
        <select name="tahun" aria-label="Filter tahun" class="md:col-span-2 px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua tahun</option>
            @foreach($daftarTahun as $th)
                <option value="{{ $th }}" {{ (string) $tahun === (string) $th ? 'selected' : '' }}>{{ $th }}</option>
            @endforeach
        </select>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition">Terapkan</button>
            @if($cari || $status || $tahun)
                <a href="{{ route('admin.follow-ups.index') }}" class="px-3 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-semibold transition">Reset</a>
            @endif
        </div>
    </form>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4">Tgl Masuk</th>
                    <th class="py-3.5 px-4">Nama</th>
                    <th class="py-3.5 px-4">Jenis Izin / Pengaduan</th>
                    <th class="py-3.5 px-4">Kanal</th>
                    <th class="py-3.5 px-4 text-center">Progres</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($items as $item)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 text-xs text-slate-300 whitespace-nowrap">{{ $item->tanggal_masuk->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 font-bold text-white">
                            {{ $item->nama }}
                            <div class="text-xs font-normal text-slate-400 max-w-xs truncate" title="{{ $item->isi_pengaduan }}">{{ $item->isi_pengaduan }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300">
                            {{ $item->jenis_izin }}
                            <div class="text-slate-500">{{ $item->jenis_pengaduan }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-300">{{ $item->kanal }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold border {{ $item->status_warna }}">{{ $item->status_label }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.follow-ups.edit', $item->id) }}" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">Edit</a>
                                <form action="{{ route('admin.follow-ups.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-slate-500">Belum ada data tindak lanjut pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>
    </div>

    @if($items->hasPages())
        <div>{{ $items->links() }}</div>
    @endif
</div>
@endsection
