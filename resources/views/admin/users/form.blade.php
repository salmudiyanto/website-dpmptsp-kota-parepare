@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Operator CMS' : 'Tambah Operator CMS')
@section('page-title', $user->exists ? 'Edit Akun Operator' : 'Tambah Akun Operator Baru')

@section('content')
<div class="max-w-2xl">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8">
        <form action="{{ $user->exists ? route('admin.users.update', $user->id) : route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf
            @if($user->exists)
                @method('PUT')
            @endif

            <div class="space-y-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="Contoh: Muhammad Fadil"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Alamat Email Kedinasan</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="operator@pareparekota.go.id"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Kata Sandi {{ $user->exists ? '(Kosongkan jika tidak ingin mengubah)' : '' }}
                    </label>
                    <input type="password" name="password" {{ $user->exists ? '' : 'required' }} placeholder="••••••••"
                           class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Peran & Hak Akses (Role)</label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin (Akses Penuh Seluruh Sistem & Kelola Operator)</option>
                        <option value="pengaduan" {{ old('role', $user->role) === 'pengaduan' ? 'selected' : '' }}>Operator Pengaduan (Khusus Menu Pengaduan Masyarakat)</option>
                        <option value="perizinan" {{ old('role', $user->role) === 'perizinan' ? 'selected' : '' }}>Operator Perizinan (Aplikasi Layanan, Alur, Master Izin & Syarat, Unduhan)</option>
                        <option value="penanaman_modal" {{ old('role', $user->role) === 'penanaman_modal' ? 'selected' : '' }}>Operator Penanaman Modal (Faktor Keunggulan, Proyek & Peta Potensi)</option>
                        <option value="sekretariat" {{ old('role', $user->role) === 'sekretariat' ? 'selected' : '' }}>Sekretariat (Dokumen Perencanaan & Pelaporan, Berita & Galeri Milik Sendiri)</option>
                    </select>
                </div>

                <div class="pt-2">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-blue-600 focus:ring-blue-500">
                        <span class="text-xs text-slate-300 font-semibold">Akun Aktif (Dapat Login)</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-800">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition shadow-lg shadow-blue-600/30">
                    {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun Operator' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

