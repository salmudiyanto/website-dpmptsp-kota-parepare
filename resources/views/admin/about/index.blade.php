@extends('layouts.admin')

@section('title', 'Kelola Tentang Kami — Profil DPMPTSP Kota Parepare')
@section('page-title', 'Kelola Profil & Tentang Kami')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs text-slate-400">Kelola 7 bagian profil instansi, dasar hukum, visi misi, tupoksi, bagan struktur, profil pejabat/staf, fasilitas layanan, dan komitmen integritas yang tampil di halaman publik <a href="{{ url('/tentang-kami') }}" target="_blank" class="text-blue-400 underline font-semibold">/tentang-kami</a>.</p>
        </div>
        <a href="{{ url('/tentang-kami') }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-xs font-semibold transition border border-slate-700 shrink-0">
            <span>Lihat Halaman Publik</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    @php
        $activeTab = request('tab', 'latar_belakang');
    @endphp

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto border-b border-slate-800 pb-2 text-xs font-bold scrollbar-none">
        <button type="button" onclick="switchAboutTab('latar_belakang')" id="tab-btn-latar_belakang" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'latar_belakang' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>1. Latar Belakang</span>
        </button>
        <button type="button" onclick="switchAboutTab('dasar_hukum')" id="tab-btn-dasar_hukum" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'dasar_hukum' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>2. Dasar Hukum</span>
        </button>
        <button type="button" onclick="switchAboutTab('visi_misi')" id="tab-btn-visi_misi" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'visi_misi' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>3. Visi & Misi</span>
        </button>
        <button type="button" onclick="switchAboutTab('tupoksi')" id="tab-btn-tupoksi" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'tupoksi' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>4. Tupoksi</span>
        </button>
        <button type="button" onclick="switchAboutTab('struktur')" id="tab-btn-struktur" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'struktur' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>5. Bagan & Pejabat</span>
        </button>
        <button type="button" onclick="switchAboutTab('fasilitas')" id="tab-btn-fasilitas" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'fasilitas' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>6. Fasilitas Layanan</span>
        </button>
        <button type="button" onclick="switchAboutTab('integritas')" id="tab-btn-integritas" class="about-tab-btn px-4 py-2.5 rounded-xl transition flex items-center gap-2 {{ $activeTab === 'integritas' ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
            <span>7. Integritas & Prestasi</span>
        </button>
    </div>

    <!-- MAIN FORM -->
    <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" id="aboutForm">
        @csrf
        @method('PUT')
        <input type="hidden" name="section" id="formSection" value="{{ $activeTab }}">
        <input type="hidden" name="active_tab" id="formActiveTab" value="{{ $activeTab }}">

        <!-- ========================================== -->
        <!-- TAB 1: LATAR BELAKANG                      -->
        <!-- ========================================== -->
        <div id="tab-content-latar_belakang" class="about-tab-pane space-y-6 {{ $activeTab === 'latar_belakang' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 1: Latar Belakang & Sejarah Pelayanan</h3>
                    <p class="text-xs text-slate-400 mt-1">Informasi sejarah berdirinya DPMPTSP Kota Parepare dan penyelenggaraan Mal Pelayanan Publik (MPP).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Utama</label>
                        <input type="text" name="latar_belakang_judul" value="{{ old('latar_belakang_judul', $about['latar_belakang']['judul'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Subjudul / Slogan</label>
                        <input type="text" name="latar_belakang_subjudul" value="{{ old('latar_belakang_subjudul', $about['latar_belakang']['subjudul'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Narasi Sejarah & Transformasi</label>
                        <textarea name="latar_belakang_teks" rows="6" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('latar_belakang_teks', $about['latar_belakang']['teks'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tahun Berdiri / Pelayanan</label>
                        <input type="text" name="latar_belakang_tahun" value="{{ old('latar_belakang_tahun', $about['latar_belakang']['tahun_berdiri'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Total Layanan / Izin</label>
                        <input type="text" name="latar_belakang_layanan" value="{{ old('latar_belakang_layanan', $about['latar_belakang']['total_layanan'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Jumlah Instansi di MPP</label>
                        <input type="text" name="latar_belakang_instansi" value="{{ old('latar_belakang_instansi', $about['latar_belakang']['instansi_bergabung'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-2 p-5 bg-slate-950 border border-slate-800 rounded-xl space-y-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-blue-400">Foto Gedung MPP / Kantor</label>
                        <div class="flex flex-col sm:flex-row items-center gap-4">
                            <div class="w-32 h-20 bg-slate-900 border border-slate-800 rounded-lg overflow-hidden flex items-center justify-center p-1">
                                <img id="previewGedung" src="{{ asset($about['latar_belakang']['gambar'] ?? 'images/bg.webp') }}" class="max-w-full max-h-full object-cover rounded" onerror="this.src='{{ asset('images/bg.webp') }}'">
                            </div>
                            <div class="flex-1 space-y-2">
                                <input type="file" name="latar_belakang_gambar_file" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer border border-slate-800 rounded-lg bg-slate-900 p-1">
                                <input type="text" name="latar_belakang_gambar" value="{{ $about['latar_belakang']['gambar'] ?? 'images/bg.webp' }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 2: DASAR HUKUM                         -->
        <!-- ========================================== -->
        <div id="tab-content-dasar_hukum" class="about-tab-pane space-y-6 {{ $activeTab === 'dasar_hukum' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-white">Bagian 2: Dasar Hukum & Regulasi Pelayanan</h3>
                        <p class="text-xs text-slate-400 mt-1">Daftar perundang-undangan dan peraturan daerah yang menjadi landasan operasional DPMPTSP.</p>
                    </div>
                    <button type="button" onclick="addDasarHukumRow()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Regulasi</span>
                    </button>
                </div>

                <div id="hukumListContainer" class="space-y-4">
                    @forelse($about['dasar_hukum'] as $idx => $hukum)
                        <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 hukum-row relative group">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-blue-400">Regulasi #<span class="row-index">{{ $idx + 1 }}</span></span>
                                <button type="button" onclick="this.closest('.hukum-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tingkat / Kategori</label>
                                    <input type="text" name="hukum_kategori[]" value="{{ $hukum['kategori'] ?? 'Undang-Undang' }}" placeholder="Contoh: Peraturan Walikota" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nomor & Tahun Peraturan</label>
                                    <input type="text" name="hukum_nomor[]" value="{{ $hukum['nomor'] ?? '' }}" placeholder="Contoh: Peraturan Walikota Parepare No. 24 Tahun 2021" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Perihal / Tentang</label>
                                    <input type="text" name="hukum_tentang[]" value="{{ $hukum['tentang'] ?? '' }}" placeholder="Kedudukan, Susunan Organisasi, Tugas Pokok dan Fungsi DPMPTSP..." class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 py-4 text-center">Belum ada daftar dasar hukum.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 3: VISI, MISI & MOTO                   -->
        <!-- ========================================== -->
        <div id="tab-content-visi_misi" class="about-tab-pane space-y-6 {{ $activeTab === 'visi_misi' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 3: Visi, Misi, Moto & Maklumat Pelayanan</h3>
                    <p class="text-xs text-slate-400 mt-1">Arah kebijakan, komitmen, dan janji pelayanan dinas kepada masyarakat.</p>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Visi Instansi</label>
                        <textarea name="visi_misi_visi" rows="3" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('visi_misi_visi', $about['visi_misi']['visi'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Misi Instansi (Tuliskan satu poin per baris)</label>
                        <textarea name="visi_misi_misi" rows="5" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">@if(isset($about['visi_misi']['misi']) && is_array($about['visi_misi']['misi'])){{ implode("\n", $about['visi_misi']['misi']) }}@endif</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Moto Pelayanan</label>
                            <input type="text" name="visi_misi_moto" value="{{ old('visi_misi_moto', $about['visi_misi']['moto'] ?? '') }}" placeholder="MELAYANI DENGAN HATI, CEPAT, TEPAT, DAN BERINTEGRITAS" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Janji / Maklumat Pelayanan</label>
                            <textarea name="visi_misi_maklumat" rows="3" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('visi_misi_maklumat', $about['visi_misi']['maklumat'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 4: TUPOKSI                             -->
        <!-- ========================================== -->
        <div id="tab-content-tupoksi" class="about-tab-pane space-y-6 {{ $activeTab === 'tupoksi' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 4: Tugas Pokok dan Fungsi (Tupoksi)</h3>
                    <p class="text-xs text-slate-400 mt-1">Uraian tugas pokok dan fungsi penyelenggaraan pelayanan terpadu satu pintu serta penanaman modal.</p>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tugas Pokok Dinas</label>
                        <textarea name="tugas_pokok" rows="4" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('tugas_pokok', $about['tupoksi']['tugas_pokok'] ?? '') }}</textarea>
                    </div>

                    <div class="border-t border-slate-800 pt-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-bold text-white uppercase tracking-wider">Fungsi-Fungsi Utama Dinas</h4>
                            <button type="button" onclick="addFungsiRow()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Tambah Fungsi</span>
                            </button>
                        </div>

                        <div id="fungsiListContainer" class="space-y-4">
                            @forelse(($about['tupoksi']['fungsi'] ?? []) as $idx => $f)
                                <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 fungsi-row">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-blue-400">Fungsi #<span class="fungsi-index">{{ $idx + 1 }}</span></span>
                                        <button type="button" onclick="this.closest('.fungsi-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
                                    </div>
                                    <div class="space-y-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Fungsi</label>
                                            <input type="text" name="fungsi_judul[]" value="{{ $f['judul'] ?? '' }}" placeholder="Contoh: Perumusan Kebijakan Teknis" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Uraian / Deskripsi Fungsi</label>
                                            <textarea name="fungsi_deskripsi[]" rows="2" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">{{ $f['deskripsi'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 py-4 text-center">Belum ada fungsi yang ditambahkan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 5: STRUKTUR & PROFIL PEJABAT           -->
        <!-- ========================================== -->
        <div id="tab-content-struktur" class="about-tab-pane space-y-6 {{ $activeTab === 'struktur' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-8">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 5: Bagan Struktur Organisasi & Profil Aparatur</h3>
                    <p class="text-xs text-slate-400 mt-1">Upload gambar bagan struktur, kelola kartu profil pejabat (Kadis s/d Kasi dengan foto), dan daftar staf pelaksana (nama & jabatan tanpa foto).</p>
                </div>

                <!-- 1. Bagan Struktur -->
                <div class="p-5 bg-slate-950 border border-slate-800 rounded-xl space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-400">1. Bagan Struktur Organisasi</h4>
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div class="w-48 h-32 bg-slate-900 border border-slate-800 rounded-xl overflow-hidden flex items-center justify-center p-2 shadow-inner">
                            <img id="previewBagan" src="{{ asset($about['struktur']['bagan_gambar'] ?? 'images/tentang/bagan-struktur.svg') }}" class="max-w-full max-h-full object-contain" onerror="this.src='{{ asset('images/tentang/bagan-struktur.svg') }}'">
                        </div>
                        <div class="flex-1 space-y-3 w-full">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Unggah File Bagan Baru (SVG / PNG / JPG)</label>
                                <input type="file" name="bagan_gambar_file" accept=".svg,.png,.jpg,.jpeg,.webp" class="block w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer border border-slate-800 rounded-lg bg-slate-900 p-1">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1">Keterangan / Dasar Regulasi Bagan</label>
                                <input type="text" name="bagan_keterangan" value="{{ $about['struktur']['bagan_keterangan'] ?? '' }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Profil Pejabat (Level Kadis s/d Kasi - DENGAN FOTO) -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <div>
                            <h4 class="text-sm font-bold text-white uppercase tracking-wider">2. Pejabat Struktural (Kadis s/d Kasi) — Dengan Foto</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Tampil sebagai grid kartu profil foto di website.</p>
                        </div>
                        <button type="button" onclick="addPejabatRow()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Pejabat</span>
                        </button>
                    </div>

                    <div id="pejabatListContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse(($about['struktur']['pejabat'] ?? []) as $idx => $p)
                            <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 pejabat-row relative">
                                <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                                    <span class="text-xs font-bold text-amber-400">Pejabat #<span class="pejabat-index">{{ $idx + 1 }}</span></span>
                                    <button type="button" onclick="this.closest('.pejabat-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="w-16 h-20 rounded-lg bg-slate-900 border border-slate-800 overflow-hidden flex items-center justify-center shrink-0">
                                        <img src="{{ asset($p['foto'] ?? 'images/pejabat/avatar-pejabat.svg') }}" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/pejabat/avatar-pejabat.svg') }}'">
                                    </div>
                                    <div class="flex-1 space-y-2 text-xs">
                                        <input type="hidden" name="pejabat_foto_old[]" value="{{ $p['foto'] ?? 'images/pejabat/avatar-pejabat.svg' }}">
                                        <div>
                                            <label class="block text-[10px] uppercase font-bold text-slate-400">Nama Lengkap & Gelar</label>
                                            <input type="text" name="pejabat_nama[]" value="{{ $p['nama'] ?? '' }}" placeholder="Nama Lengkap" class="w-full px-2.5 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white font-semibold text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] uppercase font-bold text-slate-400">Jabatan Struktural</label>
                                            <input type="text" name="pejabat_jabatan[]" value="{{ $p['jabatan'] ?? '' }}" placeholder="Kepala Dinas / Kabid..." class="w-full px-2.5 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                                        </div>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-slate-400">NIP (Opsional)</label>
                                                <input type="text" name="pejabat_nip[]" value="{{ $p['nip'] ?? '' }}" placeholder="19780512..." class="w-full px-2 py-1 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-[11px]">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-slate-400">Pangkat/Golongan</label>
                                                <input type="text" name="pejabat_pangkat[]" value="{{ $p['pangkat'] ?? '' }}" placeholder="Pembina (IV/a)" class="w-full px-2 py-1 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-[11px]">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[10px] uppercase font-bold text-slate-400">Ganti Foto Pejabat</label>
                                            <input type="file" name="pejabat_foto_file_{{ $idx }}" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full text-[10px] text-slate-400 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 py-4 text-center">Belum ada pejabat yang didaftarkan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- 3. Staf / Pelaksana di Bawah Kasi (HANYA NAMA & JABATAN TANPA FOTO) -->
                <div class="space-y-4 border-t border-slate-800 pt-6">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <div>
                            <h4 class="text-sm font-bold text-white uppercase tracking-wider">3. Staf & Pelaksana (Di Bawah Kasi) — Tanpa Foto</h4>
                            <p class="text-xs text-slate-400 mt-0.5">Tampil sebagai tabel/daftar ringkas (nama dan jabatan saja tanpa foto) pada halaman publik.</p>
                        </div>
                        <button type="button" onclick="addStafRow()" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-1.5 shadow-md shadow-blue-600/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Staf</span>
                        </button>
                    </div>

                    <div id="stafListContainer" class="space-y-3">
                        @forelse(($about['struktur']['staf'] ?? []) as $idx => $s)
                            <div class="p-4 bg-slate-950 border border-slate-800 hover:border-slate-700 rounded-xl space-y-3 staf-row relative group transition">
                                <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                                    <span class="text-xs font-bold text-blue-400 flex items-center gap-2">
                                        <span class="w-5 h-5 rounded-md bg-blue-600/20 text-blue-400 font-mono text-[11px] flex items-center justify-center">{{ $idx + 1 }}</span>
                                        <span>Staf Pelaksana #{{ $idx + 1 }}</span>
                                    </span>
                                    <button type="button" onclick="this.closest('.staf-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Nama Lengkap & Gelar</label>
                                        <input type="text" name="staf_nama[]" value="{{ $s['nama'] ?? '' }}" placeholder="Contoh: Nurul Fadillah, S.E." class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-white font-medium text-xs shadow-inner">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Jabatan / Peran Staf</label>
                                        <input type="text" name="staf_jabatan[]" value="{{ $s['jabatan'] ?? '' }}" placeholder="Contoh: Pranata Komputer / Operator OSS" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-white text-xs shadow-inner">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Unit / Bidang Kerja</label>
                                        <input type="text" name="staf_unit[]" value="{{ $s['unit'] ?? '' }}" placeholder="Contoh: Bidang Pelayanan Perizinan" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-slate-200 text-xs shadow-inner">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 py-4 text-center">Belum ada data staf.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 6: FASILITAS LAYANAN                   -->
        <!-- ========================================== -->
        <div id="tab-content-fasilitas" class="about-tab-pane space-y-6 {{ $activeTab === 'fasilitas' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 6: Sumber Daya & Fasilitas Layanan MPP</h3>
                    <p class="text-xs text-slate-400 mt-1">Daftar sarana, prasarana, dan fasilitas penunjang pelayanan publik di DPMPTSP / Mal Pelayanan Publik.</p>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Gambaran Sumber Daya Manusia (SDM)</label>
                        <textarea name="sdm_info" rows="3" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed">{{ old('sdm_info', $about['fasilitas']['sdm_info'] ?? '') }}</textarea>
                    </div>

                    <div class="border-t border-slate-800 pt-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-bold text-white uppercase tracking-wider">Daftar Fasilitas Pelayanan</h4>
                            <button type="button" onclick="addFasilitasRow()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Tambah Fasilitas</span>
                            </button>
                        </div>

                        <div id="fasilitasListContainer" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse(($about['fasilitas']['daftar'] ?? []) as $idx => $fas)
                                <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 fasilitas-row">
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-bold text-emerald-400">Fasilitas #<span class="fasilitas-index">{{ $idx + 1 }}</span></span>
                                        <button type="button" onclick="this.closest('.fasilitas-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
                                    </div>
                                    <div class="space-y-2">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Fasilitas</label>
                                            <input type="text" name="fasilitas_nama[]" value="{{ $fas['nama'] ?? '' }}" placeholder="Contoh: Pojok Baca Digital" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white font-semibold text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Uraian / Manfaat Fasilitas</label>
                                            <textarea name="fasilitas_deskripsi[]" rows="2" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">{{ $fas['deskripsi'] ?? '' }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-400 mb-1">Ikon Tampilan</label>
                                            <select name="fasilitas_ikon[]" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                                                <option value="desktop" {{ ($fas['ikon'] ?? '') === 'desktop' ? 'selected' : '' }}>Komputer / Digital</option>
                                                <option value="office" {{ ($fas['ikon'] ?? '') === 'office' ? 'selected' : '' }}>Gedung / Loket Terpadu</option>
                                                <option value="chat" {{ ($fas['ikon'] ?? '') === 'chat' ? 'selected' : '' }}>Konsultasi & Mediasi</option>
                                                <option value="heart" {{ ($fas['ikon'] ?? '') === 'heart' ? 'selected' : '' }}>Disabilitas & Kelompok Rentan</option>
                                                <option value="smile" {{ ($fas['ikon'] ?? '') === 'smile' ? 'selected' : '' }}>Laktasi & Anak</option>
                                                <option value="sparkles" {{ ($fas['ikon'] ?? '') === 'sparkles' ? 'selected' : '' }}>Antrean Cerdas & Modern</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 py-4 text-center">Belum ada fasilitas layanan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TAB 7: INTEGRITAS & PRESTASI               -->
        <!-- ========================================== -->
        <div id="tab-content-integritas" class="about-tab-pane space-y-6 {{ $activeTab === 'integritas' ? '' : 'hidden' }}">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-8">
                <div class="border-b border-slate-800 pb-4">
                    <h3 class="text-base font-bold text-white">Bagian 7: Komitmen Integritas (WBK/WBBM) & Deretan Prestasi</h3>
                    <p class="text-xs text-slate-400 mt-1">Deklarasi zona integritas bebas pungli dan catatan capaian penghargaan instansi.</p>
                </div>

                <!-- Komitmen Integritas -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-400">Pembangunan Zona Integritas (WBK/WBBM)</h4>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Komitmen</label>
                        <input type="text" name="integritas_judul" value="{{ old('integritas_judul', $about['integritas']['judul'] ?? '') }}" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Uraian Komitmen</label>
                        <textarea name="integritas_teks" rows="3" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm leading-relaxed">{{ old('integritas_teks', $about['integritas']['teks'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Pilar & Poin Integritas (Tulis satu poin per baris)</label>
                        <textarea name="integritas_poin" rows="4" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm leading-relaxed">@if(isset($about['integritas']['poin']) && is_array($about['integritas']['poin'])){{ implode("\n", $about['integritas']['poin']) }}@endif</textarea>
                    </div>
                </div>

                <!-- Prestasi & Penghargaan -->
                <div class="space-y-4 border-t border-slate-800 pt-6">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400">Daftar Penghargaan & Prestasi</h4>
                        <button type="button" onclick="addPrestasiRow()" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Prestasi</span>
                        </button>
                    </div>

                    <div id="prestasiListContainer" class="space-y-3">
                        @forelse(($about['integritas']['prestasi'] ?? []) as $idx => $pres)
                            <div class="p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-2.5 prestasi-row">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-amber-400">Prestasi #<span class="prestasi-index">{{ $idx + 1 }}</span></span>
                                    <button type="button" onclick="this.closest('.prestasi-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tahun Perolehan</label>
                                        <input type="text" name="prestasi_tahun[]" value="{{ $pres['tahun'] ?? date('Y') }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                                    </div>
                                    <div class="sm:col-span-3">
                                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Penghargaan</label>
                                        <input type="text" name="prestasi_nama[]" value="{{ $pres['nama'] ?? '' }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white font-bold text-xs">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Instansi Pemberi</label>
                                        <input type="text" name="prestasi_pemberi[]" value="{{ $pres['pemberi'] ?? '' }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-xs">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-semibold text-slate-400 mb-1">Keterangan / Kategori Capaian</label>
                                        <input type="text" name="prestasi_keterangan[]" value="{{ $pres['keterangan'] ?? '' }}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-xs">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 py-4 text-center">Belum ada daftar prestasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Submit Button Bar -->
        <div class="sticky bottom-4 z-20 mt-8 p-4 bg-slate-900/95 backdrop-blur-md border border-slate-800 rounded-2xl flex items-center justify-between shadow-2xl">
            <div class="text-xs text-slate-400">
                <span>Perubahan yang disimpan akan langsung tampil di halaman </span>
                <strong class="text-white">/tentang-kami</strong>.
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>

<!-- Dynamic Row Template Scripts -->
<script>
    function switchAboutTab(tabName) {
        document.querySelectorAll('.about-tab-pane').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.about-tab-btn').forEach(btn => {
            btn.classList.remove('bg-blue-600', 'text-white');
            btn.classList.add('text-slate-400', 'hover:text-white', 'hover:bg-slate-800');
        });

        const activePane = document.getElementById('tab-content-' + tabName);
        const activeBtn = document.getElementById('tab-btn-' + tabName);
        if (activePane) activePane.classList.remove('hidden');
        if (activeBtn) {
            activeBtn.classList.add('bg-blue-600', 'text-white');
            activeBtn.classList.remove('text-slate-400', 'hover:text-white', 'hover:bg-slate-800');
        }

        document.getElementById('formSection').value = tabName;
        document.getElementById('formActiveTab').value = tabName;
    }

    function addDasarHukumRow() {
        const container = document.getElementById('hukumListContainer');
        const count = container.querySelectorAll('.hukum-row').length + 1;
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 hukum-row relative group';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-blue-400">Regulasi Baru</span>
                <button type="button" onclick="this.closest('.hukum-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tingkat / Kategori</label>
                    <input type="text" name="hukum_kategori[]" value="Peraturan Daerah" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nomor & Tahun Peraturan</label>
                    <input type="text" name="hukum_nomor[]" placeholder="Contoh: Perwali Parepare No. ... Tahun 2024" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Perihal / Tentang</label>
                    <input type="text" name="hukum_tentang[]" placeholder="Tentang standar pelayanan perizinan..." class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function addFungsiRow() {
        const container = document.getElementById('fungsiListContainer');
        const count = container.querySelectorAll('.fungsi-row').length + 1;
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 fungsi-row';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-blue-400">Fungsi Baru</span>
                <button type="button" onclick="this.closest('.fungsi-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
            </div>
            <div class="space-y-2">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Fungsi</label>
                    <input type="text" name="fungsi_judul[]" placeholder="Nama fungsi baru..." class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Uraian / Deskripsi Fungsi</label>
                    <textarea name="fungsi_deskripsi[]" rows="2" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs"></textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function addPejabatRow() {
        const container = document.getElementById('pejabatListContainer');
        const count = container.querySelectorAll('.pejabat-row').length;
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 pejabat-row relative';
        div.innerHTML = `
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                <span class="text-xs font-bold text-amber-400">Pejabat Baru</span>
                <button type="button" onclick="this.closest('.pejabat-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
            </div>
            <div class="flex items-start gap-4">
                <div class="w-16 h-20 rounded-lg bg-slate-900 border border-slate-800 overflow-hidden flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/pejabat/avatar-pejabat.svg') }}" class="w-full h-full object-cover">
                </div>
                <div class="flex-1 space-y-2 text-xs">
                    <input type="hidden" name="pejabat_foto_old[]" value="images/pejabat/avatar-pejabat.svg">
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400">Nama Lengkap & Gelar</label>
                        <input type="text" name="pejabat_nama[]" placeholder="Nama Lengkap" class="w-full px-2.5 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white font-semibold text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400">Jabatan Struktural</label>
                        <input type="text" name="pejabat_jabatan[]" placeholder="Kepala Seksi..." class="w-full px-2.5 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-slate-400">NIP</label>
                            <input type="text" name="pejabat_nip[]" placeholder="198..." class="w-full px-2 py-1 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-[11px]">
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase font-bold text-slate-400">Pangkat/Gol</label>
                            <input type="text" name="pejabat_pangkat[]" placeholder="Penata (III/c)" class="w-full px-2 py-1 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-[11px]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase font-bold text-slate-400">Upload Foto</label>
                        <input type="file" name="pejabat_foto_file_${count}" accept=".jpg,.jpeg,.png,.webp,.svg" class="block w-full text-[10px] text-slate-400 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function addStafRow() {
        const container = document.getElementById('stafListContainer');
        const count = container.querySelectorAll('.staf-row').length + 1;
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 hover:border-slate-700 rounded-xl space-y-3 staf-row relative group transition';
        div.innerHTML = `
            <div class="flex items-center justify-between border-b border-slate-800/80 pb-2">
                <span class="text-xs font-bold text-blue-400 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-md bg-blue-600/20 text-blue-400 font-mono text-[11px] flex items-center justify-center">${count}</span>
                    <span>Staf Pelaksana Baru</span>
                </span>
                <button type="button" onclick="this.closest('.staf-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Hapus</span>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Nama Lengkap & Gelar</label>
                    <input type="text" name="staf_nama[]" placeholder="Contoh: Nama Lengkap, S.Kom." class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-white font-medium text-xs shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Jabatan / Peran Staf</label>
                    <input type="text" name="staf_jabatan[]" placeholder="Contoh: Operator Teknis" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-white text-xs shadow-inner">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1.5">Unit / Bidang Kerja</label>
                    <input type="text" name="staf_unit[]" placeholder="Contoh: Bidang Pelayanan Perizinan" class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 focus:border-blue-500 focus:outline-none rounded-xl text-slate-200 text-xs shadow-inner">
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function addFasilitasRow() {
        const container = document.getElementById('fasilitasListContainer');
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-3 fasilitas-row';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-400">Fasilitas Baru</span>
                <button type="button" onclick="this.closest('.fasilitas-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
            </div>
            <div class="space-y-2">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Fasilitas</label>
                    <input type="text" name="fasilitas_nama[]" placeholder="Nama fasilitas..." class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white font-semibold text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Uraian / Manfaat Fasilitas</label>
                    <textarea name="fasilitas_deskripsi[]" rows="2" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Ikon Tampilan</label>
                    <select name="fasilitas_ikon[]" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs">
                        <option value="sparkles">Antrean Cerdas & Modern</option>
                        <option value="desktop">Komputer / Digital</option>
                        <option value="office">Gedung / Loket Terpadu</option>
                        <option value="chat">Konsultasi & Mediasi</option>
                        <option value="heart">Disabilitas & Kelompok Rentan</option>
                        <option value="smile">Laktasi & Anak</option>
                    </select>
                </div>
            </div>
        `;
        container.appendChild(div);
    }

    function addPrestasiRow() {
        const container = document.getElementById('prestasiListContainer');
        const div = document.createElement('div');
        div.className = 'p-4 bg-slate-950 border border-slate-800 rounded-xl space-y-2.5 prestasi-row';
        div.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-400">Prestasi Baru</span>
                <button type="button" onclick="this.closest('.prestasi-row').remove()" class="text-rose-400 hover:text-rose-300 text-xs font-bold transition">Hapus</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Tahun Perolehan</label>
                    <input type="text" name="prestasi_tahun[]" value="${new Date().getFullYear()}" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white text-xs font-semibold">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Nama Penghargaan</label>
                    <input type="text" name="prestasi_nama[]" placeholder="Contoh: Juara I Inovasi Pelayanan..." class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-white font-bold text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Instansi Pemberi</label>
                    <input type="text" name="prestasi_pemberi[]" placeholder="Kementerian PAN-RB / Pemprov Sulsel" class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-400 mb-1">Keterangan / Kategori Capaian</label>
                    <input type="text" name="prestasi_keterangan[]" placeholder="Keterangan singkat..." class="w-full px-3 py-1.5 bg-slate-900 border border-slate-800 rounded-lg text-slate-300 text-xs">
                </div>
            </div>
        `;
        container.appendChild(div);
    }
</script>
@endsection

