@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')
@section('page-title', 'Ubah Modal Pengumuman')

@section('content')
<div class="max-w-3xl space-y-6">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar Pengumuman</span>
        </a>
    </div>

    <!-- Alert Error Validasi -->
    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs space-y-1">
            <div class="font-bold flex items-center gap-1.5 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Mohon periksa kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Edit -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        <div class="border-b border-slate-800 pb-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Ubah Data Pengumuman #{{ $announcement->id }}</span>
            </h3>
            <p class="text-xs text-slate-400 mt-1">Perbarui konten media, judul, atau status tayang pengumuman.</p>
        </div>

        <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Judul Pengumuman (Opsional) -->
            <div>
                <label for="judul" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                    Judul Pengumuman (Opsional)
                </label>
                <input 
                    type="text" 
                    id="judul" 
                    name="judul" 
                    value="{{ old('judul', $announcement->judul) }}" 
                    placeholder="Contoh: Jadwal Pelayanan Selama Hari Libur Nasional..." 
                    class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- 2. Pilihan Jenis Media -->
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-3">
                    Pilih Jenis Media Pengumuman <span class="text-rose-500">*</span>
                </label>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Opsi Gambar -->
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition select-none bg-slate-950 border-slate-800 hover:border-slate-700">
                        <input type="radio" name="tipe_media" value="gambar" {{ old('tipe_media', $announcement->tipe_media) === 'gambar' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500" onchange="switchMediaType('gambar')">
                        <div class="text-xs">
                            <span class="font-bold text-white block">Gambar Poster</span>
                            <span class="text-slate-400 text-[11px]">JPG, PNG, WEBP</span>
                        </div>
                    </label>

                    <!-- Opsi Video Upload MP4 -->
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition select-none bg-slate-950 border-slate-800 hover:border-slate-700">
                        <input type="radio" name="tipe_media" value="video_upload" {{ old('tipe_media', $announcement->tipe_media) === 'video_upload' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500" onchange="switchMediaType('video_upload')">
                        <div class="text-xs">
                            <span class="font-bold text-white block">Upload Video MP4</span>
                            <span class="text-slate-400 text-[11px]">File video lokal</span>
                        </div>
                    </label>

                    <!-- Opsi YouTube -->
                    <label class="flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition select-none bg-slate-950 border-slate-800 hover:border-slate-700">
                        <input type="radio" name="tipe_media" value="youtube" {{ old('tipe_media', $announcement->tipe_media) === 'youtube' ? 'checked' : '' }} class="text-blue-600 focus:ring-blue-500" onchange="switchMediaType('youtube')">
                        <div class="text-xs">
                            <span class="font-bold text-white block">Video YouTube</span>
                            <span class="text-slate-400 text-[11px]">Link / Embed YouTube</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 3. Dynamic Media Input Area -->
            <!-- Input File Gambar -->
            <div id="media-area-gambar" class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-3">
                <label for="media_file_gambar" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">
                    Unggah File Gambar Poster Baru (Opsional jika tidak diganti)
                </label>

                @if($announcement->tipe_media === 'gambar' && $announcement->media_path)
                    <div class="mb-3">
                        <span class="text-[11px] text-slate-400 block mb-1">Gambar saat ini:</span>
                        <div class="max-w-xs rounded-xl overflow-hidden border border-slate-800 bg-slate-900">
                            <img src="{{ asset($announcement->media_path) }}" alt="{{ $announcement->judul }}" class="w-full h-auto object-contain">
                        </div>
                    </div>
                @endif

                <input 
                    type="file" 
                    id="media_file_gambar" 
                    name="media_file" 
                    accept="image/*"
                    class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer"
                    onchange="previewImage(this)"
                >
                <p class="text-[11px] text-slate-500">Biarkan kosong jika tidak ingin mengubah file gambar yang sudah ada.</p>
                <div id="image-preview-container" class="hidden mt-3 max-w-xs rounded-xl overflow-hidden border border-slate-800 bg-slate-900">
                    <img id="image-preview" src="#" alt="Pratinjau Gambar Baru" class="w-full h-auto object-contain">
                </div>
            </div>

            <!-- Input File Video Upload MP4 -->
            <div id="media-area-video_upload" class="hidden p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-3">
                <label for="media_file_video" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">
                    Unggah File Video Baru (.mp4 / .webm)
                </label>

                @if($announcement->tipe_media === 'video_upload' && $announcement->media_path)
                    <div class="mb-3">
                        <span class="text-[11px] text-slate-400 block mb-1">Video saat ini:</span>
                        <video controls class="max-w-xs rounded-xl border border-slate-800 bg-slate-900">
                            <source src="{{ asset($announcement->media_path) }}" type="video/mp4">
                        </video>
                    </div>
                @endif

                <input 
                    type="file" 
                    id="media_file_video" 
                    name="media_file" 
                    accept="video/mp4,video/webm,video/ogg"
                    class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer"
                >
                <p class="text-[11px] text-slate-500">Biarkan kosong jika tidak ingin mengganti file video.</p>
            </div>

            <!-- Input Tautan YouTube -->
            <div id="media-area-youtube" class="hidden p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-3">
                <label for="youtube_url" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider">
                    Tautan Video YouTube
                </label>
                <input 
                    type="text" 
                    id="youtube_url" 
                    name="youtube_url" 
                    value="{{ old('youtube_url', $announcement->youtube_url) }}" 
                    placeholder="https://www.youtube.com/watch?v=kXh8a_4h5q0" 
                    class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white text-xs font-mono focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- 4. Tautan Tujuan / CTA (Opsional) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tautan_url" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                        Tautan Tujuan / Link Aksi (Opsional)
                    </label>
                    <input 
                        type="url" 
                        id="tautan_url" 
                        name="tautan_url" 
                        value="{{ old('tautan_url', $announcement->tautan_url) }}" 
                        placeholder="https://pareparekota.go.id/alur-perizinan" 
                        class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="tautan_label" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                        Label Teks Tombol
                    </label>
                    <input 
                        type="text" 
                        id="tautan_label" 
                        name="tautan_label" 
                        value="{{ old('tautan_label', $announcement->tautan_label ?: 'Lihat Selengkapnya') }}" 
                        placeholder="Lihat Selengkapnya" 
                        class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>
            </div>

            <!-- 5. Urutan Tampil & Status Tayang -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label for="urutan" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                        Nomor Urutan Tampil
                    </label>
                    <input 
                        type="number" 
                        id="urutan" 
                        name="urutan" 
                        value="{{ old('urutan', $announcement->urutan) }}" 
                        min="1" 
                        class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded text-blue-600 bg-slate-950 border-slate-800 focus:ring-blue-500">
                        <span class="text-sm font-semibold text-white">Status Aktif (Tayangkan di Beranda)</span>
                    </label>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.announcements.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-lg shadow-blue-600/30 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function switchMediaType(type) {
        const areaGambar = document.getElementById('media-area-gambar');
        const areaVideo = document.getElementById('media-area-video_upload');
        const areaYoutube = document.getElementById('media-area-youtube');

        const inputGambar = document.getElementById('media_file_gambar');
        const inputVideo = document.getElementById('media_file_video');

        areaGambar.classList.add('hidden');
        areaVideo.classList.add('hidden');
        areaYoutube.classList.add('hidden');

        if (inputGambar) inputGambar.disabled = true;
        if (inputVideo) inputVideo.disabled = true;

        if (type === 'gambar') {
            areaGambar.classList.remove('hidden');
            if (inputGambar) inputGambar.disabled = false;
        } else if (type === 'video_upload') {
            areaVideo.classList.remove('hidden');
            if (inputVideo) inputVideo.disabled = false;
        } else if (type === 'youtube') {
            areaYoutube.classList.remove('hidden');
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewImg = document.getElementById('image-preview');
                const container = document.getElementById('image-preview-container');
                previewImg.src = e.target.result;
                container.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const selectedType = document.querySelector('input[name="tipe_media"]:checked');
        if (selectedType) {
            switchMediaType(selectedType.value);
        } else {
            switchMediaType('{{ $announcement->tipe_media ?: "gambar" }}');
        }
    });
</script>
@endsection

