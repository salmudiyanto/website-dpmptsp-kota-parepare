@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Tindak Lanjut Pengaduan' : 'Tambah Tindak Lanjut Pengaduan')
@section('page-title', $item->exists ? 'Edit Tindak Lanjut Pengaduan' : 'Tambah Tindak Lanjut Pengaduan')

@php
    $kelasInput = 'w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500';
    $kelasLabel = 'block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2';
    $tanggal = function ($nilai) { return $nilai ? $nilai->format('Y-m-d') : ''; };
@endphp

@section('content')
<div class="max-w-3xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs space-y-1">
                <div class="font-bold">Mohon periksa isian formulir:</div>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $item->exists ? route('admin.follow-ups.update', $item->id) : route('admin.follow-ups.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($item->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="tanggal_masuk" class="{{ $kelasLabel }}">Tanggal Masuk <span class="text-rose-400">*</span></label>
                    <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $tanggal($item->tanggal_masuk)) }}" required max="{{ now()->toDateString() }}" class="{{ $kelasInput }}">
                </div>

                <div>
                    <label for="nama" class="{{ $kelasLabel }}">Nama <span class="text-rose-400">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required maxlength="150" class="{{ $kelasInput }}">
                </div>

                <div>
                    <label for="jenis_izin" class="{{ $kelasLabel }}">Jenis Izin <span class="text-rose-400">*</span></label>
                    <input type="text" id="jenis_izin" name="jenis_izin" value="{{ old('jenis_izin', $item->jenis_izin) }}" required maxlength="150" list="saran_jenis_izin" autocomplete="off" class="{{ $kelasInput }}">
                    <datalist id="saran_jenis_izin">@foreach($saran['jenis_izin'] as $s)<option value="{{ $s }}">@endforeach</datalist>
                </div>

                <div>
                    <label for="jenis_pengaduan" class="{{ $kelasLabel }}">Jenis Pengaduan <span class="text-rose-400">*</span></label>
                    <input type="text" id="jenis_pengaduan" name="jenis_pengaduan" value="{{ old('jenis_pengaduan', $item->jenis_pengaduan) }}" required maxlength="100" list="saran_jenis_pengaduan" autocomplete="off" placeholder="Contoh: Pelayanan, Sikap petugas, Biaya" class="{{ $kelasInput }}">
                    <datalist id="saran_jenis_pengaduan">@foreach($saran['jenis_pengaduan'] as $s)<option value="{{ $s }}">@endforeach</datalist>
                </div>

                <div class="sm:col-span-2">
                    <label for="isi_pengaduan" class="{{ $kelasLabel }}">Isi Pengaduan <span class="text-rose-400">*</span></label>
                    <textarea id="isi_pengaduan" name="isi_pengaduan" rows="4" required maxlength="5000" class="{{ $kelasInput }}">{{ old('isi_pengaduan', $item->isi_pengaduan) }}</textarea>
                </div>

                <div>
                    <label for="kanal" class="{{ $kelasLabel }}">Kanal <span class="text-rose-400">*</span></label>
                    <input type="text" id="kanal" name="kanal" value="{{ old('kanal', $item->kanal) }}" required maxlength="100" list="saran_kanal" autocomplete="off" placeholder="Contoh: Website, WhatsApp, Telepon, Datang langsung" class="{{ $kelasInput }}">
                    <datalist id="saran_kanal">@foreach($saran['kanal'] as $s)<option value="{{ $s }}">@endforeach</datalist>
                </div>

                <div>
                    <label for="instansi" class="{{ $kelasLabel }}">Instansi yang Bertanggung Jawab</label>
                    <input type="text" id="instansi" name="instansi" value="{{ old('instansi', $item->instansi) }}" maxlength="150" list="saran_instansi" autocomplete="off" class="{{ $kelasInput }}">
                    <datalist id="saran_instansi">@foreach($saran['instansi'] as $s)<option value="{{ $s }}">@endforeach</datalist>
                </div>

                <div class="sm:col-span-2 pt-4 border-t border-slate-800">
                    <label for="status" class="{{ $kelasLabel }}">Progres / Status <span class="text-rose-400">*</span></label>
                    <select id="status" name="status" required class="{{ $kelasInput }}">
                        @foreach(\App\Models\ComplaintFollowUp::STATUS as $kode => $label)
                            <option value="{{ $kode }}" {{ old('status', $item->status) === $kode ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="text-[11px] text-slate-400 mt-1 block">Selesai: balasan dan tanggal selesai wajib diisi. Tidak dapat ditindaklanjuti: isi alasan pada balasan.</span>
                </div>

                <div class="sm:col-span-2">
                    <label for="tindak_lanjut" class="{{ $kelasLabel }}">Balasan / Tindak Lanjut</label>
                    <textarea id="tindak_lanjut" name="tindak_lanjut" rows="4" maxlength="5000" class="{{ $kelasInput }}">{{ old('tindak_lanjut', $item->tindak_lanjut) }}</textarea>
                </div>

                <div>
                    <label for="tanggal_selesai" class="{{ $kelasLabel }}">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $tanggal($item->tanggal_selesai)) }}" class="{{ $kelasInput }}">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-sm font-bold transition shadow-md shadow-blue-600/30">Simpan</button>
                <a href="{{ route('admin.follow-ups.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl text-sm font-semibold transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
