<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;

class ComplaintController extends Controller
{
    /**
     * Menampilkan halaman formulir pengaduan masyarakat.
     */
    public function index()
    {
        return view('pages.pengaduan');
    }

    /**
     * Menyimpan pengaduan baru dari masyarakat ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'nullable|email|max:150',
            'whatsapp' => 'nullable|string|max:35',
            'isi_aduan' => 'required|string|min:10|max:5000',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'isi_aduan.required' => 'Uraian pengaduan wajib diisi.',
            'isi_aduan.min' => 'Uraian pengaduan minimal 10 karakter.',
        ]);

        $email = trim($request->input('email', ''));
        $whatsapp = trim($request->input('whatsapp', ''));

        // Validasi: minimal salah satu (Email atau WhatsApp) harus diisi
        if (empty($email) && empty($whatsapp)) {
            return back()->withInput()->withErrors([
                'kontak' => 'Harap cantumkan minimal salah satu kontak balasan: Alamat Email aktif atau Nomor WhatsApp.'
            ]);
        }

        // Simpan data ke database
        $complaint = Complaint::create([
            'nama_lengkap' => $request->input('nama_lengkap'),
            'email' => $email ?: null,
            'whatsapp' => $whatsapp ?: null,
            'isi_aduan' => $request->input('isi_aduan'),
            'status' => 'menunggu',
        ]);

        $kontakTarget = [];
        if ($complaint->whatsapp) {
            $kontakTarget[] = 'WhatsApp (' . $complaint->whatsapp . ')';
        }
        if ($complaint->email) {
            $kontakTarget[] = 'Email (' . $complaint->email . ')';
        }
        $infoKontak = implode(' dan ', $kontakTarget);

        return redirect()->route('pengaduan')->with('success_aduan', 'Aspirasi / pengaduan Anda berhasil kami terima! Tim admin DPMPTSP Kota Parepare akan memverifikasi dan mengirimkan balasan resmi langsung ke ' . $infoKontak . '. Terima kasih telah berpartisipasi membangun pelayanan kami.');
    }
}

