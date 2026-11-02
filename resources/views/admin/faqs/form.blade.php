@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit Tanya Jawab' : 'Tambah Tanya Jawab')
@section('page-title', $faq->exists ? 'Edit Tanya Jawab FAQ' : 'Tambah Tanya Jawab Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $faq->exists ? route('admin.faqs.update', $faq->id) : route('admin.faqs.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($faq->exists)
                @method('PUT')
            @endif

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kalimat Pertanyaan</label>
                    <input type="text" name="pertanyaan" value="{{ old('pertanyaan', $faq->pertanyaan) }}" required placeholder="Contoh: Apa itu NIB dan bagaimana cara memperolehnya di DPMPTSP?"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Jawaban Resmi Kedinasan</label>
                    <textarea name="jawaban" rows="5" required placeholder="Tuliskan jawaban yang jelas, informatif, dan akurat..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('jawaban', $faq->jawaban) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                        <input type="number" name="urutan" value="{{ old('urutan', $faq->urutan ?? 0) }}"
                               class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                            <span class="text-xs text-slate-300 font-semibold">Tampilkan di FAQ</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $faq->exists ? 'Simpan Perubahan' : 'Tambah Tanya Jawab' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

