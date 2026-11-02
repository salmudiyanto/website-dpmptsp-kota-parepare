@extends('layouts.admin')

@section('title', 'Detail Pengaduan: ' . $complaint->nama_lengkap)
@section('page-title', 'Detail & Tanggapan Pengaduan Masyarakat')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('admin.complaints.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar Pengaduan</span>
        </a>
    </div>

    <!-- Alert Notifikasi / Status Pengiriman -->
    @if(session('success'))
        <div class="p-4 sm:p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs sm:text-sm flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 text-emerald-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <strong class="block text-emerald-300 font-bold mb-0.5">Berhasil!</strong>
                <p class="leading-relaxed">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Card 1: Informasi Pengaduan dari Masyarakat -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pengaduan Masuk #{{ $complaint->id }}</span>
                <h3 class="text-xl font-extrabold text-white mt-0.5">{{ $complaint->nama_lengkap }}</h3>
            </div>
            <div>
                @if($complaint->status === 'dijawab')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Sudah Dijawab</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-400 border border-rose-500/30 animate-pulse">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Menunggu Tanggapan</span>
                    </span>
                @endif
            </div>
        </div>

        <!-- Grid Informasi Kontak & Waktu -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-950/60 p-4 rounded-xl border border-slate-800/80 text-xs">
            <div>
                <span class="text-slate-500 block mb-1 font-semibold uppercase tracking-wider text-[10px]">Waktu Masuk</span>
                <div class="text-white font-medium">{{ $complaint->created_at->format('d M Y, H:i') }} WITA</div>
                <div class="text-slate-500 text-[11px]">{{ $complaint->created_at->diffForHumans() }}</div>
            </div>

            <div>
                <span class="text-slate-500 block mb-1 font-semibold uppercase tracking-wider text-[10px]">Kontak WhatsApp</span>
                @if($complaint->whatsapp)
                    <div class="text-emerald-400 font-mono font-bold flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/></svg>
                        <span>{{ $complaint->whatsapp }}</span>
                    </div>
                @else
                    <span class="text-slate-600 italic">Tidak dicantumkan</span>
                @endif
            </div>

            <div>
                <span class="text-slate-500 block mb-1 font-semibold uppercase tracking-wider text-[10px]">Alamat Email</span>
                @if($complaint->email)
                    <div class="text-blue-400 font-mono font-bold flex items-center gap-1.5 truncate">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="truncate">{{ $complaint->email }}</span>
                    </div>
                @else
                    <span class="text-slate-600 italic">Tidak dicantumkan</span>
                @endif
            </div>
        </div>

        <!-- Uraian Isi Pengaduan -->
        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                Uraian Pengaduan / Aspirasi:
            </label>
            <div class="p-4 sm:p-5 rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-sm leading-relaxed whitespace-pre-wrap font-sans">
{{ $complaint->isi_aduan }}
            </div>
        </div>
    </div>

    <!-- Card 2: Kolom Jawaban Resmi Admin & Pengiriman Notifikasi -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        <div class="border-b border-slate-800 pb-4">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                </svg>
                <span>Jawaban Resmi Admin DPMPTSP</span>
            </h3>
            <p class="text-xs text-slate-400 mt-1">
                Ketikkan tanggapan resmi di bawah. Saat tombol ditekan, jawaban akan disimpan ke database dan sistem otomatis mengirimkan pesan balasan ke Email / WhatsApp pelapor.
            </p>
        </div>

        <!-- Status Pengiriman Terakhir jika sudah dijawab -->
        @if($complaint->status === 'dijawab')
            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs space-y-2">
                <div class="flex items-center justify-between text-slate-400">
                    <span>Terakhir dijawab pada: <strong class="text-white">{{ $complaint->dijawab_pada ? $complaint->dijawab_pada->format('d M Y, H:i') : '-' }} WITA</strong></span>
                </div>
                @if($complaint->notifikasi_status)
                    <div class="pt-2 border-t border-slate-800 text-slate-400 flex items-start gap-2">
                        <span class="text-slate-500 font-semibold shrink-0">Status Pengiriman:</span>
                        <span class="text-amber-400 font-mono">{{ $complaint->notifikasi_status }}</span>
                    </div>
                @endif
            </div>
        @endif

        <!-- Form Balas / Jawab -->
        <form action="{{ route('admin.complaints.reply', $complaint->id) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="jawaban" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">
                    Teks Jawaban / Tindak Lanjut Resmi <span class="text-rose-500">*</span>
                </label>
                <textarea 
                    name="jawaban" 
                    id="jawaban" 
                    rows="6" 
                    required
                    placeholder="Tuliskan jawaban resmi, penjelasan teknis, atau langkah tindak lanjut yang telah dilakukan dinas..."
                    class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 leading-relaxed font-sans"
                >{{ old('jawaban', $complaint->jawaban) }}</textarea>
                @if(isset($errors) && $errors->has('jawaban'))
                    <p class="text-xs text-rose-500 mt-1">{{ $errors->first('jawaban') }}</p>
                @endif
            </div>

            <!-- Tombol Aksi Utama -->
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-lg shadow-blue-600/30"
                >
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    <span>{{ $complaint->status === 'dijawab' ? 'Perbarui & Kirim Ulang Jawaban' : 'Simpan & Kirim Jawaban Otomatis' }}</span>
                </button>
            </div>
        </form>

        <!-- Interaksi Cepat Alternatif (Manual One-Click Delivery) -->
        <div class="mt-8 pt-6 border-t border-slate-800">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">
                Kirim Manual Cepat (Alternatif Cadangan):
            </h4>
            <div class="flex flex-wrap items-center gap-3">
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $complaint->whatsapp);
                    if (strpos($cleanPhone, '0') === 0) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                    } elseif (strpos($cleanPhone, '62') !== 0 && !empty($cleanPhone)) {
                        $cleanPhone = '62' . $cleanPhone;
                    }

                    $currentAnswer = $complaint->jawaban ?: 'Terima kasih atas aspirasi Anda. Pengaduan Anda sedang kami tindaklanjuti.';
                    $waText = "Halo Bpk/Ibu {$complaint->nama_lengkap}, terima kasih telah menghubungi DPMPTSP Kota Parepare terkait aduan Anda: \"{$complaint->isi_aduan}\". Berikut tanggapan kami: {$currentAnswer}";
                    $waUrl = "https://wa.me/{$cleanPhone}?text=" . rawurlencode($waText);

                    $mailSubject = "Tanggapan Pengaduan DPMPTSP Parepare - {$complaint->nama_lengkap}";
                    $mailBody = "Yth. Bpk/Ibu {$complaint->nama_lengkap},\n\nTerima kasih atas laporan aduan Anda:\n\"{$complaint->isi_aduan}\"\n\nBerikut jawaban resmi kami:\n{$currentAnswer}\n\nSalam hormat,\nDPMPTSP Kota Parepare";
                    $mailUrl = "mailto:{$complaint->email}?subject=" . rawurlencode($mailSubject) . "&body=" . rawurlencode($mailBody);
                @endphp

                @if($complaint->whatsapp)
                    <a 
                        href="{{ $waUrl }}" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        class="px-4 py-2.5 rounded-xl bg-emerald-600/20 hover:bg-emerald-600 text-emerald-400 hover:text-white border border-emerald-500/30 text-xs font-bold transition flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.299.144.35.491 1.199.534 1.286.044.087.073.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.203c.044.072.044.419-.1.824z"/></svg>
                        <span>Buka Chat WhatsApp (wa.me)</span>
                    </a>
                @endif

                @if($complaint->email)
                    <a 
                        href="{{ $mailUrl }}" 
                        class="px-4 py-2.5 rounded-xl bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/30 text-xs font-bold transition flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Buka Email Client (mailto)</span>
                    </a>
                @endif
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                Gunakan tombol di atas jika Anda ingin mengirim balasan secara personal langsung melalui browser atau aplikasi WhatsApp Web/Email Anda.
            </p>
        </div>

    </div>

</div>
@endsection
