@extends('layouts.admin')

@section('title', $article->exists ? 'Edit Berita' : 'Tulis Berita Baru')
@section('page-title', $article->exists ? 'Edit Warta Berita' : 'Tulis Warta Berita Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $article->exists ? route('admin.news.update', $article->id) : route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($article->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Headline / Judul Berita</label>
                    <input type="text" name="judul" value="{{ old('judul', $article->judul) }}" required placeholder="Contoh: DPMPTSP Kota Parepare Luncurkan Program Jemput Bola NIB Gratis"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL</label>
                    <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" placeholder="dpmptsp-luncurkan-layanan-jemput-bola"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Berita</label>
                    @php($kategoriSaatIni = old('kategori', $article->kategori))
                    <select name="kategori" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih kategori --</option>
                        @foreach(array_unique(array_filter(array_merge(\App\Models\NewsArticle::KATEGORI, [$article->kategori]))) as $opsi)
                            <option value="{{ $opsi }}" {{ $kategoriSaatIni === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Penulis / Sumber</label>
                    <div class="w-full px-4 py-2.5 bg-slate-950/60 border border-slate-800 rounded-xl text-slate-300 text-sm">{{ $article->exists ? $article->penulis : (Auth::user()->name ?? 'Humas DPMPTSP') }}</div>
                    <p class="mt-1.5 text-[11px] text-slate-500">Terisi otomatis dari nama user yang login.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Waktu Publikasi</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at ? $article->published_at->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Gambar Sampul (Thumbnail) {!! $article->exists ? '' : '<span class="text-rose-400">*</span>' !!}</label>
                    @if($article->exists && $article->gambar_url)
                        <img id="pratinjauSampul" src="{{ $article->gambar_url }}" alt="Sampul saat ini" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover">
                    @else
                        <img id="pratinjauSampul" src="" alt="Pratinjau sampul" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover hidden">
                    @endif
                    <input type="file" name="gambar" id="inputSampul" accept="image/jpeg,image/png,image/webp" {{ $article->exists ? '' : 'required' }}
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1.5 text-[11px] text-slate-500">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.{{ $article->exists ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</p>
                    @error('gambar')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan Pengantar (Lead Paragraph)</label>
                    <textarea name="ringkasan" rows="2" required placeholder="Cuplikan ringkas naskah warta..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('ringkasan', $article->ringkasan) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Isi Konten Berita Lengkap</label>
                    <div class="bg-white rounded-xl overflow-hidden text-slate-900">
                        <div id="editorKonten" style="min-height: 280px; font-size: 15px;"></div>
                    </div>
                    <textarea name="konten" id="inputKonten" class="hidden">{{ old('konten', $article->konten) }}</textarea>
                    @error('konten')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi</label>
                    <select name="status" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="published" {{ old('status', $article->status) === 'published' ? 'selected' : '' }}>Published (Tayang Resmi)</option>
                        <option value="draft" {{ old('status', $article->status) === 'draft' ? 'selected' : '' }}>Draft (Konsep Internal)</option>
                    </select>
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-amber-300 font-semibold">Jadikan Berita Utama Pilihan (Featured Besar di Beranda)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Berita' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<style>
  #editorKonten .ql-editor { min-height: 260px; line-height: 1.7; }
  #editorKonten .ql-editor h2 { font-size: 1.4em; font-weight: 700; }
  #editorKonten .ql-editor h3 { font-size: 1.2em; font-weight: 700; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
  (function () {
    // Pratinjau gambar sampul
    var inputSampul = document.getElementById('inputSampul');
    var pratinjau = document.getElementById('pratinjauSampul');
    if (inputSampul && pratinjau) {
      inputSampul.addEventListener('change', function () {
        var file = inputSampul.files && inputSampul.files[0];
        if (!file) { return; }
        pratinjau.src = URL.createObjectURL(file);
        pratinjau.classList.remove('hidden');
      });
    }

    // Editor rich text: hanya format yang didukung tampilan publik
    var wadah = document.getElementById('editorKonten');
    var tersembunyi = document.getElementById('inputKonten');
    if (!wadah || !tersembunyi || typeof Quill === 'undefined') { return; }

    var quill = new Quill(wadah, {
      theme: 'snow',
      placeholder: 'Tuliskan naskah lengkap berita di sini...',
      modules: {
        toolbar: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['blockquote', 'link'],
          ['clean']
        ]
      },
      formats: ['header', 'bold', 'italic', 'underline', 'list', 'blockquote', 'link']
    });

    function escapeHtml(teks) {
      return teks.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    // Isi lama berupa teks biasa (tanpa tag) diubah menjadi paragraf
    var awal = tersembunyi.value.trim();
    if (awal !== '') {
      if (awal.indexOf('<') === -1) {
        awal = awal.split(/\n\s*\n/).map(function (p) {
          return '<p>' + escapeHtml(p.trim()).replace(/\n/g, '<br>') + '</p>';
        }).join('');
      }
      quill.setContents(quill.clipboard.convert({ html: awal }));
    }

    // Salin isi editor ke input yang dikirim ke server (getSemanticHTML menghasilkan ul/ol yang benar)
    var form = tersembunyi.form;
    form.addEventListener('submit', function () {
      tersembunyi.value = quill.getText().trim() === '' ? '' : quill.getSemanticHTML();
    });
  })();
</script>
@endpush
