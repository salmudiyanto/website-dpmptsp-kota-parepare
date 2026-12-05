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
                    @php $kategoriSaatIni = old('kategori', $article->kategori); @endphp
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

                @if($article->exists)
                <div class="sm:col-span-2" id="pengelolaGambar"
                     data-url-simpan="{{ route('admin.news.images.store', $article->id) }}"
                     data-url-hapus="{{ route('admin.news.images.destroy', [$article->id, '__ID__']) }}"
                     data-url-pindah="{{ route('admin.news.images.pindah', [$article->id, '__ID__']) }}"
                     data-maks="{{ \App\Models\NewsArticle::MAKS_GAMBAR }}"
                     data-token="{{ csrf_token() }}">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Gambar Berita</label>
                        <span class="text-xs text-slate-400"><span id="jumlahGambar">{{ count($gambarBerita) }}</span> / {{ \App\Models\NewsArticle::MAKS_GAMBAR }} gambar</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-3">Gambar pertama menjadi <strong class="text-slate-300">sampul</strong> (tampil di beranda dan daftar berita). Gambar lain tampil di bawah isi berita. Format jpg, jpeg, png, atau webp, maksimal 2 MB per gambar. Gambar dikirim satu per satu.</p>

                    <div id="daftarGambar" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3"></div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" id="tombolTambahGambar" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-xl text-xs font-bold transition disabled:opacity-50 disabled:cursor-not-allowed">+ Tambah Gambar</button>
                        <input type="file" id="inputGambarBanyak" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
                        <span id="pesanGambar" class="text-xs text-slate-400" role="status"></span>
                    </div>
                    <ul id="statusAntrean" class="mt-3 space-y-1 text-xs"></ul>
                </div>
                @php
                    $dataGambarAwal = [];
                    foreach ($gambarBerita->values() as $i => $g) {
                        $dataGambarAwal[] = ['id' => $g->id, 'url' => $g->gambar_url, 'urutan' => $i + 1, 'sampul' => $i === 0];
                    }
                @endphp
                <script type="application/json" id="dataGambarAwal">{!! json_encode($dataGambarAwal, JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
                @else
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Gambar Sampul (Thumbnail) <span class="text-rose-400">*</span></label>
                    <img id="pratinjauSampul" src="" alt="Pratinjau sampul" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover hidden">
                    <input type="file" name="gambar" id="inputSampul" accept="image/jpeg,image/png,image/webp" required
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1.5 text-[11px] text-slate-500">Format jpg, jpeg, png, atau webp. Maksimal 2 MB. Gambar tambahan (sampai {{ \App\Models\NewsArticle::MAKS_GAMBAR }} gambar) dapat diunggah setelah berita disimpan, di halaman ubah berita.</p>
                    @error('gambar')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>
                @endif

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

                <div class="sm:col-span-2" id="bagianVideo">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Video Berita <span class="text-slate-500 normal-case font-normal">(opsional)</span></label>
                    @if($article->exists && $article->video_url)
                        <div id="videoSaatIni" class="mb-3">
                            <video src="{{ $article->video_url }}" controls preload="metadata" playsinline class="max-h-56 w-auto max-w-full rounded-xl border border-slate-800 bg-black"></video>
                            <label class="mt-2 flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="hapus_video" id="hapusVideo" value="1" {{ old('hapus_video') ? 'checked' : '' }}
                                       class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-rose-600 focus:ring-rose-500">
                                <span class="text-xs text-rose-300 font-semibold">Hapus video ini</span>
                            </label>
                            <p class="mt-1 text-[11px] text-slate-500">Untuk mengganti video, pilih file baru di bawah. Video lama otomatis dihapus.</p>
                        </div>
                    @endif
                    <input type="file" name="video" id="inputVideo" accept="video/mp4"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p id="infoVideo" class="mt-1.5 text-[11px] text-slate-500">Satu video, format MP4, maksimal 50 MB. Video tampil di halaman berita setelah isi berita. Mengunggah video bisa memakan waktu beberapa menit.</p>
                    <p id="galatVideo" class="mt-1.5 text-xs font-semibold text-rose-400 hidden" role="alert"></p>
                    @error('video')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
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
                <button type="submit" id="tombolSimpan" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-500 disabled:opacity-70 disabled:cursor-wait text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    <svg id="spinnerSimpan" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span id="teksSimpan" data-awal="{{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Berita' }}">{{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Berita' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Layar progres saat video diunggah --}}
<div id="overlayUnggah" class="hidden fixed inset-0 z-[200] bg-slate-950/85 backdrop-blur-sm items-center justify-center p-4" role="alertdialog" aria-modal="true" aria-labelledby="judulUnggah" aria-describedby="catatanUnggah">
    <div class="w-full max-w-md bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-2xl">
        <div class="flex items-center gap-3 mb-4">
            <svg id="ikonUnggah" class="w-7 h-7 text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
            <div>
                <h2 id="judulUnggah" class="text-sm font-bold text-white">Mengunggah video...</h2>
                <p id="rincianUnggah" class="text-xs text-slate-400">Menyiapkan...</p>
            </div>
            <span id="persenUnggah" class="ml-auto text-lg font-extrabold text-blue-400 tabular-nums">0%</span>
        </div>
        <div class="h-3 w-full rounded-full bg-slate-800 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="barUnggah">
            <div id="isiBarUnggah" class="h-full w-0 rounded-full bg-gradient-to-r from-blue-600 to-cyan-400 transition-[width] duration-200 ease-out"></div>
        </div>
        <p id="catatanUnggah" class="mt-4 text-[11px] leading-relaxed text-amber-300">Proses ini bisa memakan waktu beberapa menit tergantung ukuran video dan kecepatan internet. Jangan tutup atau muat ulang halaman ini.</p>
        <div id="galatUnggah" class="hidden mt-3 rounded-xl border border-rose-500/30 bg-rose-500/10 p-3 text-xs font-semibold text-rose-300" role="alert"></div>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" id="tombolBatalUnggah" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-300 hover:text-white bg-slate-800 hover:bg-slate-700 transition">Batalkan</button>
            <button type="button" id="tombolTutupGalat" class="hidden px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 transition">Kembali ke form</button>
        </div>
    </div>
</div>
@endsection


@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css">
<style>
  #editorKonten .ql-editor { min-height: 260px; line-height: 1.7; }
  #editorKonten .ql-editor h2 { font-size: 1.4em; font-weight: 700; }
  #editorKonten .ql-editor h3 { font-size: 1.2em; font-weight: 700; }
  @media (prefers-reduced-motion: reduce) { #overlayUnggah .animate-spin, #tombolSimpan .animate-spin { animation-duration: 3s; } }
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
    var awal = tersembunyi.value.trim().replace(/&nbsp;/g, ' ');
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
      tersembunyi.value = quill.getText().trim() === '' ? '' : quill.getSemanticHTML().replace(/&nbsp;/g, ' ');
    });
  })();
</script>
<script>
  // Pengelola gambar berita: pilih banyak file, dikirim satu per satu (antrean)
  (function () {
    var wadah = document.getElementById('pengelolaGambar');
    if (!wadah) { return; }

    var urlSimpan = wadah.getAttribute('data-url-simpan');
    var urlHapus = wadah.getAttribute('data-url-hapus');
    var urlPindah = wadah.getAttribute('data-url-pindah');
    var maks = parseInt(wadah.getAttribute('data-maks'), 10);
    var token = wadah.getAttribute('data-token');
    var daftar = document.getElementById('daftarGambar');
    var jumlahEl = document.getElementById('jumlahGambar');
    var tombol = document.getElementById('tombolTambahGambar');
    var input = document.getElementById('inputGambarBanyak');
    var pesan = document.getElementById('pesanGambar');
    var status = document.getElementById('statusAntrean');
    var gambar = JSON.parse(document.getElementById('dataGambarAwal').textContent || '[]');
    var sibuk = false;
    var tipeBoleh = ['image/jpeg', 'image/png', 'image/webp'];

    function el(tag, kelas, teks) {
      var e = document.createElement(tag);
      if (kelas) { e.className = kelas; }
      if (teks !== undefined) { e.textContent = teks; }
      return e;
    }

    function tombolAksi(teks, label, aktif, aksi) {
      var b = el('button', 'px-2 py-1 rounded-lg text-[11px] font-bold bg-slate-800 text-white hover:bg-slate-700 disabled:opacity-40 disabled:cursor-not-allowed', teks);
      b.type = 'button';
      b.title = label;
      b.disabled = !aktif || sibuk;
      b.addEventListener('click', aksi);
      return b;
    }

    function render() {
      daftar.innerHTML = '';
      jumlahEl.textContent = gambar.length;
      gambar.forEach(function (g, i) {
        var kartu = el('div', 'bg-slate-950 border border-slate-800 rounded-xl overflow-hidden');
        var img = el('img', 'w-full h-28 object-cover');
        img.src = g.url;
        img.alt = 'Gambar ' + (i + 1);
        kartu.appendChild(img);

        var bar = el('div', 'flex items-center justify-between gap-1 p-2');
        bar.appendChild(el('span', 'text-[10px] font-bold uppercase ' + (i === 0 ? 'text-emerald-400' : 'text-slate-500'), i === 0 ? 'Sampul' : 'Gambar ' + (i + 1)));
        var aksi = el('div', 'flex items-center gap-1');
        aksi.appendChild(tombolAksi('↑', 'Naikkan', i > 0, function () { pindah(g.id, 'naik'); }));
        aksi.appendChild(tombolAksi('↓', 'Turunkan', i < gambar.length - 1, function () { pindah(g.id, 'turun'); }));
        aksi.appendChild(tombolAksi('Hapus', 'Hapus gambar', gambar.length > 1, function () { hapus(g.id); }));
        bar.appendChild(aksi);
        kartu.appendChild(bar);
        daftar.appendChild(kartu);
      });
      tombol.disabled = sibuk || gambar.length >= maks;
    }

    function kirim(url, metode, isi) {
      return fetch(url, {
        method: metode,
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: isi || null
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (data) {
          if (!r.ok) {
            var teks = data.message;
            if (!teks && data.errors) {
              teks = Object.keys(data.errors).map(function (k) { return data.errors[k][0]; })[0];
            }
            throw new Error(teks || 'Permintaan gagal (' + r.status + ').');
          }
          return data;
        });
      });
    }

    function terapkan(data) {
      gambar = data.images || [];
      render();
    }

    function tampilPesan(teks, galat) {
      pesan.textContent = teks || '';
      pesan.className = 'text-xs ' + (galat ? 'text-rose-400' : 'text-slate-400');
    }

    function pindah(id, arah) {
      sibuk = true; render();
      var f = new FormData(); f.append('arah', arah);
      kirim(urlPindah.replace('__ID__', id), 'POST', f)
        .then(terapkan).catch(function (e) { tampilPesan(e.message, true); })
        .then(function () { sibuk = false; render(); });
    }

    function hapus(id) {
      if (!window.confirm('Hapus gambar ini?')) { return; }
      sibuk = true; render();
      kirim(urlHapus.replace('__ID__', id), 'DELETE')
        .then(terapkan).catch(function (e) { tampilPesan(e.message, true); })
        .then(function () { sibuk = false; render(); });
    }

    function unggahBergantian(files) {
      var antrean = files.map(function (file) {
        var li = el('li', 'text-slate-400', file.name + ' — menunggu');
        status.appendChild(li);
        return { file: file, li: li };
      });
      var berhasil = 0;

      function berikutnya() {
        var item = antrean.shift();
        if (!item) {
          sibuk = false; render();
          tampilPesan(berhasil + ' gambar berhasil diunggah.', berhasil === 0);
          return;
        }
        item.li.textContent = item.file.name + ' — mengunggah...';
        item.li.className = 'text-blue-400';
        var f = new FormData(); f.append('gambar', item.file);
        kirim(urlSimpan, 'POST', f).then(function (data) {
          berhasil++;
          item.li.textContent = item.file.name + ' — berhasil';
          item.li.className = 'text-emerald-400';
          terapkan(data);
        }).catch(function (e) {
          item.li.textContent = item.file.name + ' — gagal: ' + e.message;
          item.li.className = 'text-rose-400';
        }).then(berikutnya);
      }

      sibuk = true; render();
      berikutnya();
    }

    tombol.addEventListener('click', function () { input.click(); });

    input.addEventListener('change', function () {
      var dipilih = Array.prototype.slice.call(input.files || []);
      input.value = '';
      status.innerHTML = '';
      tampilPesan('');
      if (dipilih.length === 0) { return; }

      var sisa = maks - gambar.length;
      var valid = [];
      dipilih.forEach(function (file) {
        var galat = null;
        if (tipeBoleh.indexOf(file.type) === -1) { galat = 'format harus jpg, png, atau webp'; }
        else if (file.size > 2 * 1024 * 1024) { galat = 'ukuran lebih dari 2 MB'; }
        else if (valid.length >= sisa) { galat = 'melebihi batas ' + maks + ' gambar'; }

        if (galat) {
          status.appendChild(el('li', 'text-rose-400', file.name + ' — ditolak: ' + galat));
        } else {
          valid.push(file);
        }
      });

      if (valid.length > 0) { unggahBergantian(valid); }
    });

    window.addEventListener('beforeunload', function (e) {
      if (sibuk) { e.preventDefault(); e.returnValue = ''; }
    });

    render();
  })();
</script>
<script>
  // Simpan berita: tombol menampilkan loading; bila ada video, kirim lewat AJAX dengan progres upload
  (function () {
    var tombol = document.getElementById('tombolSimpan');
    var input = document.getElementById('inputVideo');
    if (!tombol || !input) { return; }
    var form = tombol.form;
    var MAKS = 50 * 1024 * 1024;

    var spinner = document.getElementById('spinnerSimpan');
    var teksTombol = document.getElementById('teksSimpan');
    var galatVideo = document.getElementById('galatVideo');
    var overlay = document.getElementById('overlayUnggah');
    var judul = document.getElementById('judulUnggah');
    var rincian = document.getElementById('rincianUnggah');
    var persenEl = document.getElementById('persenUnggah');
    var bar = document.getElementById('barUnggah');
    var isiBar = document.getElementById('isiBarUnggah');
    var ikon = document.getElementById('ikonUnggah');
    var catatan = document.getElementById('catatanUnggah');
    var galatBox = document.getElementById('galatUnggah');
    var tombolBatal = document.getElementById('tombolBatalUnggah');
    var tombolTutup = document.getElementById('tombolTutupGalat');
    var xhr = null;
    var mengunggah = false;

    function ukuran(b) { return (b / 1048576).toFixed(1) + ' MB'; }

    function tampilGalatVideo(teks) {
      galatVideo.textContent = teks || '';
      galatVideo.classList.toggle('hidden', !teks);
    }

    function setTombol(sibuk, teks) {
      tombol.disabled = sibuk;
      spinner.classList.toggle('hidden', !sibuk);
      teksTombol.textContent = sibuk ? teks : teksTombol.getAttribute('data-awal');
    }

    function setProgres(persen) {
      var p = Math.max(0, Math.min(100, Math.round(persen)));
      persenEl.textContent = p + '%';
      isiBar.style.width = p + '%';
      bar.setAttribute('aria-valuenow', p);
    }

    function bukaOverlay() {
      galatBox.classList.add('hidden');
      tombolTutup.classList.add('hidden');
      tombolBatal.classList.remove('hidden');
      ikon.classList.add('animate-spin');
      catatan.classList.remove('hidden');
      judul.textContent = 'Mengunggah video...';
      rincian.textContent = 'Menyiapkan...';
      setProgres(0);
      overlay.classList.remove('hidden');
      overlay.classList.add('flex');
    }

    function tutupOverlay() {
      overlay.classList.add('hidden');
      overlay.classList.remove('flex');
    }

    function gagal(teks) {
      mengunggah = false;
      xhr = null;
      judul.textContent = 'Unggahan gagal';
      rincian.textContent = 'Berita belum disimpan.';
      ikon.classList.remove('animate-spin');
      catatan.classList.add('hidden');
      galatBox.textContent = teks;
      galatBox.classList.remove('hidden');
      tombolBatal.classList.add('hidden');
      tombolTutup.classList.remove('hidden');
      setTombol(false);
    }

    input.addEventListener('change', function () {
      tampilGalatVideo('');
      var file = input.files && input.files[0];
      if (!file) { return; }
      if (file.type !== 'video/mp4' && !/\.mp4$/i.test(file.name)) {
        tampilGalatVideo('Format video harus MP4.');
        input.value = '';
      } else if (file.size > MAKS) {
        tampilGalatVideo('Ukuran video ' + ukuran(file.size) + ' melebihi batas 50 MB. Kompres video terlebih dahulu.');
        input.value = '';
      }
    });

    tombolTutup.addEventListener('click', tutupOverlay);
    tombolBatal.addEventListener('click', function () {
      if (xhr) { xhr.abort(); }
    });

    window.addEventListener('beforeunload', function (e) {
      if (mengunggah) { e.preventDefault(); e.returnValue = ''; }
    });

    form.addEventListener('submit', function (e) {
      if (tombol.disabled) { e.preventDefault(); return; }
      var file = input.files && input.files[0];

      // Tanpa video: kirim form biasa, tombol hanya menampilkan loading
      if (!file) {
        setTimeout(function () { setTombol(true, 'Menyimpan...'); }, 0);
        return;
      }

      e.preventDefault();
      setTombol(true, 'Mengunggah video...');
      bukaOverlay();
      mengunggah = true;
      var mulai = Date.now();

      xhr = new XMLHttpRequest();
      xhr.open('POST', form.action);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

      xhr.upload.addEventListener('progress', function (ev) {
        if (!ev.lengthComputable) { return; }
        setProgres(ev.loaded / ev.total * 100);
        var detik = Math.max(1, (Date.now() - mulai) / 1000);
        var kecepatan = ev.loaded / detik;
        var sisa = kecepatan > 0 ? Math.ceil((ev.total - ev.loaded) / kecepatan) : 0;
        rincian.textContent = ukuran(ev.loaded) + ' dari ' + ukuran(ev.total) + ' · ' + (kecepatan / 1048576).toFixed(1) + ' MB/dtk' +
          (sisa > 1 ? ' · sisa ±' + (sisa >= 60 ? Math.ceil(sisa / 60) + ' menit' : sisa + ' detik') : '');
      });

      // File sudah terkirim seluruhnya; tinggal menunggu server menyimpan
      xhr.upload.addEventListener('load', function () {
        setProgres(100);
        judul.textContent = 'Menyimpan berita...';
        rincian.textContent = 'Video terkirim. Menunggu server selesai memproses.';
        setTombol(true, 'Menyimpan...');
      });

      xhr.addEventListener('load', function () {
        var data = {};
        try { data = JSON.parse(xhr.responseText); } catch (err) { data = {}; }

        if (xhr.status >= 200 && xhr.status < 300 && data.redirect) {
          mengunggah = false;
          judul.textContent = 'Berhasil disimpan';
          rincian.textContent = 'Mengalihkan...';
          window.location.href = data.redirect;
          return;
        }

        var teks = data.message || 'Terjadi kesalahan (' + xhr.status + '). Coba lagi.';
        if (xhr.status === 422 && data.errors) {
          teks = Object.keys(data.errors).map(function (k) { return data.errors[k][0]; }).join(' ');
        } else if (xhr.status === 419) {
          teks = 'Sesi login berakhir. Muat ulang halaman dan login kembali.';
        }
        gagal(teks);
      });

      xhr.addEventListener('error', function () { gagal('Koneksi terputus saat mengunggah. Periksa internet Anda lalu coba lagi.'); });
      xhr.addEventListener('abort', function () {
        mengunggah = false;
        xhr = null;
        tutupOverlay();
        setTombol(false);
      });

      xhr.send(new FormData(form));
    });
  })();
</script>
@endpush
