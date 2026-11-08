@extends('layouts.admin')

@section('title', $app->exists ? 'Edit Aplikasi Layanan' : 'Tambah Aplikasi Layanan')
@section('page-title', $app->exists ? 'Edit Aplikasi Layanan' : 'Tambah Aplikasi Layanan Baru')

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $app->exists ? route('admin.service-apps.update', $app->id) : route('admin.service-apps.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if($app->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Aplikasi</label>
                    <input type="text" name="nama" value="{{ old('nama', $app->nama) }}" required placeholder="Contoh: OSS RBA"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nama')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Pengelola</label>
                    <input type="text" name="pengelola" value="{{ old('pengelola', $app->pengelola) }}" required placeholder="Kementerian Investasi / BKPM RI"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('pengelola')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori</label>
                    @php
                        $kategoriTerpilih = old('kategori', $app->kategori);
                        $kategoriOpsi = \App\Models\ServiceApp::KATEGORI;
                        // Pertahankan nilai lama yang tidak ada di daftar agar tidak hilang saat edit
                        if ($kategoriTerpilih && !in_array($kategoriTerpilih, $kategoriOpsi, true)) {
                            $kategoriOpsi[] = $kategoriTerpilih;
                        }
                    @endphp
                    <select name="kategori" required
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" disabled {{ $kategoriTerpilih ? '' : 'selected' }}>— Pilih kategori —</option>
                        @foreach($kategoriOpsi as $opsi)
                            <option value="{{ $opsi }}" {{ $kategoriTerpilih === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Lencana Badge</label>
                    @php
                        $badgeTerpilih = old('badge', $app->badge);
                        $badgeOpsi = \App\Models\ServiceApp::BADGE;
                        if ($badgeTerpilih && !in_array($badgeTerpilih, $badgeOpsi, true)) {
                            $badgeOpsi[] = $badgeTerpilih;
                        }
                    @endphp
                    <select name="badge"
                            class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" {{ $badgeTerpilih ? '' : 'selected' }}>— Tanpa lencana —</option>
                        @foreach($badgeOpsi as $opsi)
                            <option value="{{ $opsi }}" {{ $badgeTerpilih === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('badge')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tautan URL Aplikasi</label>
                    <input type="url" name="url" value="{{ old('url', $app->url) }}" required placeholder="https://oss.go.id"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('url')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Fungsi</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan peran dan peruntukan aplikasi..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $app->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bagian Logo / Gambar Aplikasi -->
                <div class="sm:col-span-2 p-5 bg-slate-950/70 border border-slate-800/80 rounded-2xl space-y-4">
                    <label class="block text-xs font-bold uppercase tracking-wider text-blue-400">
                        Logo / Gambar Banner Aplikasi
                    </label>
                    
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
                        <!-- Box Preview Gambar -->
                        <div class="w-36 h-24 rounded-xl border-2 border-dashed border-slate-700 bg-slate-900/90 flex items-center justify-center p-2 overflow-hidden shrink-0 shadow-inner">
                            <img id="imagePreview"
                                 @if($app->gambar) src="{{ $app->gambar_url }}" @endif
                                 alt="Pratinjau Logo"
                                 class="max-w-full max-h-full object-contain {{ $app->gambar ? '' : 'hidden' }}"
                                 onerror="this.classList.add('hidden'); document.getElementById('imagePlaceholder').classList.remove('hidden');"
                            >
                            <span id="imagePlaceholder" class="text-[11px] text-slate-500 text-center {{ $app->gambar ? 'hidden' : '' }}">Belum ada gambar</span>
                        </div>

                        <!-- Opsi Upload File & Path -->
                        <div class="flex-1 space-y-3 w-full">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Unggah Logo / Gambar Baru</label>
                                <input type="file" name="gambar_file" id="gambarFileInput" accept=".png,.jpg,.jpeg,.svg,.webp"
                                       class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer border border-slate-800 rounded-xl bg-slate-900 p-1 focus:outline-none">
                                <p class="text-[11px] text-slate-400 mt-1">Format: PNG, JPG, JPEG, SVG, atau WEBP (Maksimal 2 MB).</p>
                                @error('gambar_file')
                                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Path / URL Gambar (Opsional)</label>
                                <input type="text" name="gambar" id="gambarTextInput" value="{{ old('gambar', $app->gambar) }}" placeholder="images/aplikasi/oss-rba.svg atau https://..."
                                       class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-xl text-white text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                @error('gambar')
                                    <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $app->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $app->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Website (Aktif)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.service-apps.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $app->exists ? 'Simpan Perubahan' : 'Tambah Aplikasi' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var fileInput = document.getElementById('gambarFileInput');
        var preview = document.getElementById('imagePreview');
        var textInput = document.getElementById('gambarTextInput');
        var placeholder = document.getElementById('imagePlaceholder');

        function showPreview(src) {
            if (!preview) return;
            if (placeholder) placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
            preview.src = src;
        }

        if (fileInput && preview) {
            fileInput.addEventListener('change', function () {
                var file = fileInput.files && fileInput.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        showPreview(e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        if (textInput && preview) {
            textInput.addEventListener('input', function () {
                var val = textInput.value.trim();
                if (val && (!fileInput.files || fileInput.files.length === 0)) {
                    if (val.startsWith('http://') || val.startsWith('https://')) {
                        showPreview(val);
                    } else {
                        showPreview('{{ asset('') }}' + val.replace(/^\/+/, ''));
                    }
                }
            });
        }
    });
</script>
@endsection
