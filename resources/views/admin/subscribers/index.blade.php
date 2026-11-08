@extends('layouts.admin')

@section('title', 'Langganan Warta')
@section('page-title', 'Daftar Email Pelanggan Buletin Warta')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Daftar alamat email masyarakat atau pelaku usaha yang mendaftar langganan buletin warta di footer portal.</p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl max-w-3xl">
        <div class="overflow-x-auto"><table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-800 bg-slate-900/60 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    <th class="py-3.5 px-4 w-12 text-center">No</th>
                    <th class="py-3.5 px-4">Alamat Email</th>
                    <th class="py-3.5 px-4">Waktu Berlangganan</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($subscribers as $idx => $s)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="py-3.5 px-4 text-center font-mono text-xs text-slate-400">{{ $idx + 1 }}</td>
                        <td class="py-3.5 px-4 font-mono font-semibold text-white">{{ $s->email }}</td>
                        <td class="py-3.5 px-4 text-xs text-slate-400">{{ $s->subscribed_at ? $s->subscribed_at->format('d M Y H:i') : $s->created_at->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 text-right">
                            <form action="{{ route('admin.subscribers.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus email ini dari daftar langganan?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 text-xs font-medium rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-xs text-slate-500">Belum ada email pendaftar buletin warta.</td>
                    </tr>
                @endforelse
            </tbody>
        </table></div>

        @if($subscribers->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $subscribers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

