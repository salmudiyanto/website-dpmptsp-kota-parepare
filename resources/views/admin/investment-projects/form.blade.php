@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Proyek Investasi' : 'Tambah Proyek Investasi')
@section('page-title', $project->exists ? 'Edit Proyek Investasi' : 'Tambah Proyek Investasi Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $project->exists ? route('admin.investment-projects.update', $project->id) : route('admin.investment-projects.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($project->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Proyek Investasi</label>
                    <input type="text" name="judul" value="{{ old('judul', $project->judul) }}" required placeholder="Contoh: Waterfront Tourism & Culinary Center Mattirotasi"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL</label>
                    <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" placeholder="revitalisasi-wisata-bahari"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Sektor Industri</label>
                    <input type="text" name="sektor" value="{{ old('sektor', $project->sektor) }}" required placeholder="Pariwisata & Jasa / Industri & Logistik"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Estimasi Nilai Investasi</label>
                    <input type="text" name="nilai_investasi" value="{{ old('nilai_investasi', $project->nilai_investasi) }}" required placeholder="Contoh: Rp 120 Miliar"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Kesiapan IPRO</label>
                    <select name="status" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Ready to Offer" {{ old('status', $project->status) === 'Ready to Offer' ? 'selected' : '' }}>Ready to Offer</option>
                        <option value="Feasibility Study Ready" {{ old('status', $project->status) === 'Feasibility Study Ready' ? 'selected' : '' }}>Feasibility Study Ready</option>
                        <option value="Project Planning" {{ old('status', $project->status) === 'Project Planning' ? 'selected' : '' }}>Project Planning</option>
                        <option value="Beroperasi Penuh" {{ old('status', $project->status) === 'Beroperasi Penuh' ? 'selected' : '' }}>Beroperasi Penuh</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Lokasi / Kecamatan</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $project->lokasi) }}" required placeholder="Kecamatan Ujung / Bacukiki"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Skema Kerjasama</label>
                    <input type="text" name="skema_kerjasama" value="{{ old('skema_kerjasama', $project->skema_kerjasama) }}" placeholder="KPBU / Investasi Langsung"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">URL / Path File Prospektus (PDF)</label>
                    <input type="text" name="file_prospektus" value="{{ old('file_prospektus', $project->file_prospektus) }}" placeholder="https://... atau uploads/prospektus/nama-file.pdf"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="mt-1.5 text-[11px] text-slate-500">Jika dikosongkan, tombol "Unduh Prospektus" tidak ditampilkan di halaman detail proyek.</p>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">URL Foto Utama Proyek</label>
                    <input type="text" name="gambar" value="{{ old('gambar', $project->gambar) }}" required placeholder="https://images.unsplash.com/... atau path lokal"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Ringkas (Tampil di Kartu)</label>
                    <textarea name="deskripsi_singkat" rows="2" required placeholder="Ringkasan 1-2 kalimat untuk kartu depan..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi_singkat', $project->deskripsi_singkat) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Komprehensif (Halaman Detail)</label>
                    <textarea name="deskripsi_lengkap" rows="4" placeholder="Uraian komprehensif studi kelayakan, potensi pasar, dll..."
                              class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi_lengkap', $project->deskripsi_lengkap) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Highlight Lokasi</label>
                    <input type="text" name="highlight" value="{{ old('highlight', $project->highlight) }}" placeholder="Contoh: Dekat akses pelabuhan dan jalan lingkar luar."
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Peta Geospasial Leaflet -->
                <div class="sm:col-span-2 pt-4 border-t border-slate-800">
                    <h4 class="text-xs font-bold text-blue-400 uppercase tracking-wider mb-4">Pengaturan Titik Peta Interaktif Leaflet</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Latitude</label>
                            <input type="text" name="lat" value="{{ old('lat', $project->lat) }}" placeholder="-4.0185"
                                   class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Longitude</label>
                            <input type="text" name="lng" value="{{ old('lng', $project->lng) }}" placeholder="119.6450"
                                   class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Warna Marker Pin</label>
                            <input type="text" name="warna_marker" value="{{ old('warna_marker', $project->warna_marker ?? '#0B57D0') }}" placeholder="#0B57D0"
                                   class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $project->urutan ?? 0) }}"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="space-y-3 pt-4">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="tampil_di_peta" value="1" {{ old('tampil_di_peta', $project->tampil_di_peta ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan Pin di Peta Geospasial</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Tampilkan di Kartu Utama Beranda</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Aktifkan Proyek</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.investment-projects.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $project->exists ? 'Simpan Perubahan' : 'Tambah Proyek' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

