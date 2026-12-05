@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Album Galeri' : 'Tambah Album Galeri')
@section('page-title', $gallery->exists ? 'Edit Album Dokumentasi' : 'Tambah Album Dokumentasi Baru')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($gallery->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Album</label>
                    <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" required placeholder="Contoh: Pelayanan Tatap Muka di Mall Pelayanan Publik"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('judul')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori</label>
                    @php $kategoriSaatIni = old('kategori', $gallery->kategori); @endphp
                    <select name="kategori" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih kategori --</option>
                        @foreach(array_unique(array_filter(array_merge(\App\Models\Gallery::KATEGORI, [$gallery->kategori]))) as $opsi)
                            <option value="{{ $opsi }}" {{ $kategoriSaatIni === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $gallery->tanggal_kegiatan ? $gallery->tanggal_kegiatan->format('Y-m-d') : date('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL</label>
                    <input type="text" name="slug" value="{{ old('slug', $gallery->slug) }}" placeholder="{{ $gallery->exists ? '' : 'Kosongkan untuk dibuat otomatis dari judul' }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1.5 text-[11px] text-slate-500">Alamat halaman: {{ url('/galeri') }}/<span class="text-slate-300">slug-album</span>. Huruf kecil, angka, dan tanda hubung.</p>
                    @error('slug')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Caption Album <span class="text-slate-500 normal-case font-normal">(opsional)</span></label>
                    <textarea name="caption" rows="5" maxlength="{{ \App\Models\Gallery::MAKS_CAPTION }}" placeholder="Ceritakan kegiatan ini. Pisahkan paragraf dengan satu baris kosong."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('caption', $gallery->caption) }}</textarea>
                    <p class="mt-1.5 text-[11px] text-slate-500">Teks biasa, maksimal {{ number_format(\App\Models\Gallery::MAKS_CAPTION, 0, ',', '.') }} karakter. Tampil di halaman detail album.</p>
                    @error('caption')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>

                @unless($gallery->exists)
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Foto Sampul <span class="text-rose-400">*</span></label>
                    <img id="pratinjauFoto" src="" alt="Pratinjau foto" class="mb-3 h-40 w-auto rounded-xl border border-slate-800 object-cover hidden">
                    <input type="file" name="gambar" id="inputFoto" accept="image/jpeg,image/png,image/webp" required
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-300 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                    <p class="mt-1.5 text-[11px] text-slate-500">Format jpg, jpeg, png, atau webp. Maksimal 2 MB. Foto ini menjadi sampul album. Foto lain (sampai {{ \App\Models\Gallery::MAKS_FOTO }}) dan video (sampai {{ \App\Models\Gallery::MAKS_VIDEO }}) ditambahkan setelah album disimpan, di halaman ubah.</p>
                    @error('gambar')<p class="mt-1.5 text-xs font-semibold text-rose-400">{{ $message }}</p>@enderror
                </div>
                @endunless

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $gallery->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Galeri</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.galleries.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">{{ $gallery->exists ? 'Kembali' : 'Batal' }}</a>
                <button type="submit" id="tombolSimpan" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-500 disabled:opacity-70 disabled:cursor-wait text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    <svg id="spinnerSimpan" class="hidden w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    <span id="teksSimpan" data-awal="{{ $gallery->exists ? 'Simpan Perubahan' : 'Buat Album' }}">{{ $gallery->exists ? 'Simpan Perubahan' : 'Buat Album' }}</span>
                </button>
            </div>
        </form>
    </div>

    @if($gallery->exists)
    {{-- ISI ALBUM: foto dan video dikelola lewat AJAX, perubahan langsung tersimpan --}}
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-8" id="isiAlbum"
         data-url-foto="{{ route('admin.galleries.foto.store', $gallery->id) }}"
         data-url-video="{{ route('admin.galleries.video.store', $gallery->id) }}"
         data-url-hapus="{{ route('admin.galleries.media.destroy', [$gallery->id, '__ID__']) }}"
         data-url-pindah="{{ route('admin.galleries.media.pindah', [$gallery->id, '__ID__']) }}"
         data-maks-foto="{{ \App\Models\Gallery::MAKS_FOTO }}"
         data-maks-video="{{ \App\Models\Gallery::MAKS_VIDEO }}"
         data-token="{{ csrf_token() }}">
        <div>
            <h2 class="text-sm font-bold text-white">Isi Album</h2>
            <p class="text-[11px] text-slate-500 mt-1">Perubahan foto dan video di bawah ini langsung tersimpan (tidak perlu menekan "Simpan Perubahan").</p>
        </div>

        {{-- Foto --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Foto</label>
                <span class="text-xs text-slate-400"><span id="jumlahFoto">{{ count($fotoAlbum) }}</span> / {{ \App\Models\Gallery::MAKS_FOTO }} foto</span>
            </div>
            <p class="text-[11px] text-slate-500 mb-3">Foto pertama menjadi <strong class="text-slate-300">sampul</strong> album. Format jpg, jpeg, png, atau webp, maksimal 2 MB per foto. Bisa memilih beberapa foto sekaligus.</p>
            <div id="daftarFoto" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3"></div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" id="tombolTambahFoto" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-xl text-xs font-bold transition">+ Tambah Foto</button>
                <input type="file" id="inputFotoBanyak" accept="image/jpeg,image/png,image/webp" multiple class="hidden">
                <span id="pesanFoto" class="text-xs text-slate-400" role="status"></span>
            </div>
            <ul id="statusAntreanFoto" class="mt-3 space-y-1 text-xs"></ul>
        </div>

        {{-- Video --}}
        <div class="pt-6 border-t border-slate-800">
            <div class="flex items-center justify-between mb-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">Video</label>
                <span class="text-xs text-slate-400"><span id="jumlahVideo">{{ count($videoAlbum) }}</span> / {{ \App\Models\Gallery::MAKS_VIDEO }} video</span>
            </div>
            <p class="text-[11px] text-slate-500 mb-3">Format MP4, maksimal 50 MB per video. Video diunggah satu per satu dan bisa memakan waktu beberapa menit.</p>
            <div id="daftarVideo" class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3"></div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" id="tombolTambahVideo" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 disabled:opacity-40 disabled:cursor-not-allowed text-white rounded-xl text-xs font-bold transition">+ Tambah Video</button>
                <input type="file" id="inputVideoAlbum" accept="video/mp4" class="hidden">
                <span id="pesanVideo" class="text-xs text-slate-400" role="status"></span>
            </div>
        </div>
    </div>
    @php
        $dataAwal = [
            'foto' => $fotoAlbum->values()->map(function ($f, $i) { return ['id' => $f->id, 'url' => $f->url, 'urutan' => $i + 1, 'sampul' => $i === 0]; })->all(),
            'video' => $videoAlbum->values()->map(function ($v, $i) { return ['id' => $v->id, 'url' => $v->url, 'urutan' => $i + 1]; })->all(),
        ];
    @endphp
    <script type="application/json" id="dataAlbumAwal">{!! json_encode($dataAwal, JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>

    {{-- Layar progres upload video --}}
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
                <button type="button" id="tombolTutupGalat" class="hidden px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 transition">Tutup</button>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection


@push('styles')
<style>
  @media (prefers-reduced-motion: reduce) { #overlayUnggah .animate-spin, #tombolSimpan .animate-spin { animation-duration: 3s; } }
</style>
@endpush

@push('scripts')
<script>
  // Tombol simpan: tampilkan loading agar tidak diklik dua kali; pratinjau foto sampul (form tambah)
  (function () {
    var tombol = document.getElementById('tombolSimpan');
    if (tombol) {
      tombol.form.addEventListener('submit', function () {
        setTimeout(function () {
          tombol.disabled = true;
          document.getElementById('spinnerSimpan').classList.remove('hidden');
          document.getElementById('teksSimpan').textContent = 'Menyimpan...';
        }, 0);
      });
    }

    var input = document.getElementById('inputFoto');
    var gambar = document.getElementById('pratinjauFoto');
    if (input && gambar) {
      input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) { return; }
        gambar.src = URL.createObjectURL(file);
        gambar.classList.remove('hidden');
      });
    }
  })();
</script>
<script>
  // Pengelola isi album: foto (antrean satu per satu) dan video (dengan layar progres)
  (function () {
    var wadah = document.getElementById('isiAlbum');
    if (!wadah) { return; }

    var url = {
      foto: wadah.getAttribute('data-url-foto'),
      video: wadah.getAttribute('data-url-video'),
      hapus: wadah.getAttribute('data-url-hapus'),
      pindah: wadah.getAttribute('data-url-pindah')
    };
    var maksFoto = parseInt(wadah.getAttribute('data-maks-foto'), 10);
    var maksVideo = parseInt(wadah.getAttribute('data-maks-video'), 10);
    var token = wadah.getAttribute('data-token');
    var data = JSON.parse(document.getElementById('dataAlbumAwal').textContent || '{}');
    var foto = data.foto || [];
    var video = data.video || [];
    var sibuk = false;

    var daftarFoto = document.getElementById('daftarFoto');
    var daftarVideo = document.getElementById('daftarVideo');
    var jumlahFoto = document.getElementById('jumlahFoto');
    var jumlahVideo = document.getElementById('jumlahVideo');
    var tombolFoto = document.getElementById('tombolTambahFoto');
    var tombolVideo = document.getElementById('tombolTambahVideo');
    var inputFoto = document.getElementById('inputFotoBanyak');
    var inputVideo = document.getElementById('inputVideoAlbum');
    var pesanFoto = document.getElementById('pesanFoto');
    var pesanVideo = document.getElementById('pesanVideo');
    var statusFoto = document.getElementById('statusAntreanFoto');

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

    function ukuran(b) { return (b / 1048576).toFixed(1) + ' MB'; }

    function render() {
      jumlahFoto.textContent = foto.length;
      jumlahVideo.textContent = video.length;

      daftarFoto.innerHTML = '';
      foto.forEach(function (f, i) {
        var kartu = el('div', 'bg-slate-950 border border-slate-800 rounded-xl overflow-hidden');
        var img = el('img', 'w-full h-28 object-cover');
        img.src = f.url;
        img.alt = 'Foto ' + (i + 1);
        kartu.appendChild(img);
        var bar2 = el('div', 'flex items-center justify-between gap-1 p-2');
        bar2.appendChild(el('span', 'text-[10px] font-bold uppercase ' + (i === 0 ? 'text-emerald-400' : 'text-slate-500'), i === 0 ? 'Sampul' : 'Foto ' + (i + 1)));
        var aksi = el('div', 'flex items-center gap-1');
        aksi.appendChild(tombolAksi('↑', 'Naikkan', i > 0, function () { pindah(f.id, 'naik'); }));
        aksi.appendChild(tombolAksi('↓', 'Turunkan', i < foto.length - 1, function () { pindah(f.id, 'turun'); }));
        aksi.appendChild(tombolAksi('Hapus', 'Hapus foto', foto.length > 1, function () { hapus(f.id, 'foto ini'); }));
        bar2.appendChild(aksi);
        kartu.appendChild(bar2);
        daftarFoto.appendChild(kartu);
      });

      daftarVideo.innerHTML = '';
      video.forEach(function (v, i) {
        var kartu = el('div', 'bg-slate-950 border border-slate-800 rounded-xl overflow-hidden');
        var pemutar = el('video', 'w-full max-h-44 bg-black');
        pemutar.src = v.url;
        pemutar.controls = true;
        pemutar.preload = 'metadata';
        kartu.appendChild(pemutar);
        var bar2 = el('div', 'flex items-center justify-between gap-1 p-2');
        bar2.appendChild(el('span', 'text-[10px] font-bold uppercase text-slate-500', 'Video ' + (i + 1)));
        bar2.appendChild(tombolAksi('Hapus', 'Hapus video', true, function () { hapus(v.id, 'video ini'); }));
        kartu.appendChild(bar2);
        daftarVideo.appendChild(kartu);
      });

      tombolFoto.disabled = sibuk || foto.length >= maksFoto;
      tombolVideo.disabled = sibuk || video.length >= maksVideo;
    }

    function terapkan(hasil) {
      foto = hasil.foto || [];
      video = hasil.video || [];
      render();
    }

    function bacaGalat(r, isi) {
      var teks = isi && isi.message;
      if (!teks && isi && isi.errors) {
        teks = Object.keys(isi.errors).map(function (k) { return isi.errors[k][0]; })[0];
      }
      return teks || ('Permintaan gagal (' + r.status + ').');
    }

    function kirim(alamat, metode, isi) {
      return fetch(alamat, {
        method: metode,
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: isi || null
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (isiJson) {
          if (!r.ok) { throw new Error(bacaGalat(r, isiJson)); }
          return isiJson;
        });
      });
    }

    function tampilPesan(elemen, teks, galat) {
      elemen.textContent = teks || '';
      elemen.className = 'text-xs ' + (galat ? 'text-rose-400' : 'text-slate-400');
    }

    function pindah(id, arah) {
      sibuk = true; render();
      var f = new FormData(); f.append('arah', arah);
      kirim(url.pindah.replace('__ID__', id), 'POST', f)
        .then(terapkan).catch(function (e) { tampilPesan(pesanFoto, e.message, true); })
        .then(function () { sibuk = false; render(); });
    }

    function hapus(id, nama) {
      if (!window.confirm('Hapus ' + nama + '?')) { return; }
      sibuk = true; render();
      kirim(url.hapus.replace('__ID__', id), 'DELETE')
        .then(terapkan).catch(function (e) { tampilPesan(pesanFoto, e.message, true); })
        .then(function () { sibuk = false; render(); });
    }

    // ----- Foto: banyak file, dikirim bergantian -----
    function unggahFotoBergantian(files) {
      var antrean = files.map(function (file) {
        var li = el('li', 'text-slate-400', file.name + ' — menunggu');
        statusFoto.appendChild(li);
        return { file: file, li: li };
      });
      var berhasil = 0;

      function berikutnya() {
        var item = antrean.shift();
        if (!item) {
          sibuk = false; render();
          tampilPesan(pesanFoto, berhasil + ' foto berhasil diunggah.', berhasil === 0);
          return;
        }
        item.li.textContent = item.file.name + ' — mengunggah...';
        item.li.className = 'text-blue-400';
        var f = new FormData(); f.append('gambar', item.file);
        kirim(url.foto, 'POST', f).then(function (hasil) {
          berhasil++;
          item.li.textContent = item.file.name + ' — berhasil';
          item.li.className = 'text-emerald-400';
          terapkan(hasil);
        }).catch(function (e) {
          item.li.textContent = item.file.name + ' — gagal: ' + e.message;
          item.li.className = 'text-rose-400';
        }).then(berikutnya);
      }

      sibuk = true; render();
      berikutnya();
    }

    tombolFoto.addEventListener('click', function () { inputFoto.click(); });
    inputFoto.addEventListener('change', function () {
      var dipilih = Array.prototype.slice.call(inputFoto.files || []);
      inputFoto.value = '';
      statusFoto.innerHTML = '';
      tampilPesan(pesanFoto, '');
      if (dipilih.length === 0) { return; }

      var sisa = maksFoto - foto.length;
      var valid = [];
      dipilih.forEach(function (file) {
        var galat = null;
        if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) { galat = 'format harus jpg, png, atau webp'; }
        else if (file.size > 2 * 1024 * 1024) { galat = 'ukuran lebih dari 2 MB'; }
        else if (valid.length >= sisa) { galat = 'melebihi batas ' + maksFoto + ' foto'; }

        if (galat) { statusFoto.appendChild(el('li', 'text-rose-400', file.name + ' — ditolak: ' + galat)); }
        else { valid.push(file); }
      });

      if (valid.length > 0) { unggahFotoBergantian(valid); }
    });

    // ----- Video: satu file, dengan layar progres -----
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

    function selesaiVideo() {
      mengunggah = false;
      xhr = null;
      sibuk = false;
      render();
    }

    function gagalVideo(teks) {
      judul.textContent = 'Unggahan gagal';
      rincian.textContent = 'Video belum disimpan.';
      ikon.classList.remove('animate-spin');
      catatan.classList.add('hidden');
      galatBox.textContent = teks;
      galatBox.classList.remove('hidden');
      tombolBatal.classList.add('hidden');
      tombolTutup.classList.remove('hidden');
      selesaiVideo();
    }

    function unggahVideo(file) {
      sibuk = true; render();
      mengunggah = true;
      bukaOverlay();
      var mulai = Date.now();
      var f = new FormData(); f.append('video', file);

      xhr = new XMLHttpRequest();
      xhr.open('POST', url.video);
      xhr.setRequestHeader('Accept', 'application/json');
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      xhr.setRequestHeader('X-CSRF-TOKEN', token);

      xhr.upload.addEventListener('progress', function (ev) {
        if (!ev.lengthComputable) { return; }
        setProgres(ev.loaded / ev.total * 100);
        var detik = Math.max(1, (Date.now() - mulai) / 1000);
        var kecepatan = ev.loaded / detik;
        var sisaDetik = kecepatan > 0 ? Math.ceil((ev.total - ev.loaded) / kecepatan) : 0;
        rincian.textContent = ukuran(ev.loaded) + ' dari ' + ukuran(ev.total) + ' · ' + (kecepatan / 1048576).toFixed(1) + ' MB/dtk' +
          (sisaDetik > 1 ? ' · sisa ±' + (sisaDetik >= 60 ? Math.ceil(sisaDetik / 60) + ' menit' : sisaDetik + ' detik') : '');
      });
      xhr.upload.addEventListener('load', function () {
        setProgres(100);
        judul.textContent = 'Menyimpan video...';
        rincian.textContent = 'Video terkirim. Menunggu server selesai memproses.';
      });
      xhr.addEventListener('load', function () {
        var isiJson = {};
        try { isiJson = JSON.parse(xhr.responseText); } catch (err) { isiJson = {}; }

        if (xhr.status >= 200 && xhr.status < 300 && isiJson.video) {
          terapkan(isiJson);
          tutupOverlay();
          selesaiVideo();
          tampilPesan(pesanVideo, 'Video berhasil diunggah.', false);
          return;
        }
        var teks = isiJson.message || 'Terjadi kesalahan (' + xhr.status + '). Coba lagi.';
        if (xhr.status === 422 && isiJson.errors) {
          teks = Object.keys(isiJson.errors).map(function (k) { return isiJson.errors[k][0]; }).join(' ');
        } else if (xhr.status === 419) {
          teks = 'Sesi login berakhir. Muat ulang halaman dan login kembali.';
        }
        gagalVideo(teks);
      });
      xhr.addEventListener('error', function () { gagalVideo('Koneksi terputus saat mengunggah. Periksa internet Anda lalu coba lagi.'); });
      xhr.addEventListener('abort', function () { tutupOverlay(); selesaiVideo(); });
      xhr.send(f);
    }

    tombolVideo.addEventListener('click', function () { inputVideo.click(); });
    inputVideo.addEventListener('change', function () {
      var file = inputVideo.files && inputVideo.files[0];
      inputVideo.value = '';
      tampilPesan(pesanVideo, '');
      if (!file) { return; }
      if (file.type !== 'video/mp4' && !/\.mp4$/i.test(file.name)) {
        tampilPesan(pesanVideo, 'Format video harus MP4.', true);
      } else if (file.size > 50 * 1024 * 1024) {
        tampilPesan(pesanVideo, 'Ukuran video ' + ukuran(file.size) + ' melebihi batas 50 MB. Kompres video terlebih dahulu.', true);
      } else if (video.length >= maksVideo) {
        tampilPesan(pesanVideo, 'Maksimal ' + maksVideo + ' video per album.', true);
      } else {
        unggahVideo(file);
      }
    });

    tombolBatal.addEventListener('click', function () { if (xhr) { xhr.abort(); } });
    tombolTutup.addEventListener('click', tutupOverlay);

    window.addEventListener('beforeunload', function (e) {
      if (sibuk || mengunggah) { e.preventDefault(); e.returnValue = ''; }
    });

    render();
  })();
</script>
@endpush
