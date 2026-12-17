<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class ComplaintController extends Controller
{
    /**
     * Tampilkan daftar pengaduan masyarakat.
     */
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $query = Complaint::latest();

        if ($status === 'menunggu') {
            $query->menunggu();
        } elseif ($status === 'dijawab') {
            $query->dijawab();
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%")
                  ->orWhere('isi_aduan', 'like', "%{$search}%");
            });
        }

        $complaints = $query->paginate(15)->appends($request->all());

        $totalCount = Complaint::count();
        $menungguCount = Complaint::menunggu()->count();
        $dijawabCount = Complaint::dijawab()->count();

        return view('admin.complaints.index', compact('complaints', 'totalCount', 'menungguCount', 'dijawabCount', 'status', 'search'));
    }

    /**
     * Tampilkan detail pengaduan dan form untuk menjawab.
     */
    public function show(Complaint $complaint)
    {
        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Simpan jawaban dan kirim notifikasi otomatis (Email / WA Gateway).
     */
    public function reply(Request $request, Complaint $complaint)
    {
        $request->validate([
            'jawaban' => 'required|string|min:5|max:5000',
        ], [
            'jawaban.required' => 'Kolom jawaban resmi wajib diisi.',
            'jawaban.min' => 'Kolom jawaban minimal 5 karakter.',
        ]);

        $jawaban = trim($request->input('jawaban'));
        $deliveryNotes = [];

        // 1. Kirim Email Otomatis jika email diisi
        if (!empty($complaint->email)) {
            try {
                $subject = 'Tanggapan Resmi Pengaduan DPMPTSP Kota Parepare';
                $emailBody = "Yth. Bapak/Ibu {$complaint->nama_lengkap},\n\n"
                    . "Terima kasih telah menyampaikan aspirasi / pengaduan Anda kepada Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kota Parepare.\n\n"
                    . "Berikut tanggapan / tindak lanjut resmi atas aduan Anda:\n"
                    . "------------------------------------------------------------\n"
                    . "URAIAN ADUAN ANDA:\n"
                    . "\"{$complaint->isi_aduan}\"\n\n"
                    . "JAWABAN / TINDAK LANJUT RESMI:\n"
                    . "\"{$jawaban}\"\n"
                    . "------------------------------------------------------------\n\n"
                    . "Apabila Anda masih memerlukan informasi lebih lanjut, silakan mengunjungi loket Mal Pelayanan Publik (MPP) Parepare atau menghubungi saluran resmi kami.\n\n"
                    . "Hormat kami,\n"
                    . "Tim Pelayanan DPMPTSP Kota Parepare\n"
                    . "Mall Pelayanan Publik (MPP) Kota Parepare";

                Mail::raw($emailBody, function ($message) use ($complaint, $subject) {
                    $fromAddress = config('mail.from.address') ?: 'dpmptsp@pareparekota.go.id';
                    $fromName = config('mail.from.name') ?: 'DPMPTSP Kota Parepare';
                    $message->from($fromAddress, $fromName)
                            ->to($complaint->email, $complaint->nama_lengkap)
                            ->subject($subject);
                });

                $deliveryNotes[] = 'Email otomatis terkirim ke ' . $complaint->email;
            } catch (\Throwable $e) {
                $deliveryNotes[] = 'Email otomatis belum terkirim (Server SMTP belum aktif / kendala koneksi: ' . $e->getMessage() . ')';
            }
        }

        // 2. Kirim WhatsApp Gateway Otomatis jika nomor WA diisi
        if (!empty($complaint->whatsapp)) {
            $phone = preg_replace('/[^0-9]/', '', $complaint->whatsapp);
            if (strpos($phone, '0') === 0) {
                $phone = '62' . substr($phone, 1);
            } elseif (strpos($phone, '62') !== 0) {
                $phone = '62' . $phone;
            }

            $waMessage = "*Tanggapan Resmi Pengaduan DPMPTSP Kota Parepare*\n\n"
                . "Yth. Bpk/Ibu *{$complaint->nama_lengkap}*,\n\n"
                . "Terima kasih atas aspirasi/pengaduan yang Anda sampaikan kepada kami.\n\n"
                . "*Uraian Pengaduan:*\n"
                . "_{$complaint->isi_aduan}_\n\n"
                . "*Tanggapan Resmi Admin:*\n"
                . "{$jawaban}\n\n"
                . "---\n"
                . "_Dinas Penanaman Modal & Pelayanan Terpadu Satu Pintu Kota Parepare_\n"
                . "_Mall Pelayanan Publik (MPP) Parepare_";

            $waUrl = env('WA_GATEWAY_URL') ?: SiteSetting::get('wa_gateway_url');
            $waApiKey = env('WA_GATEWAY_API_KEY') ?: SiteSetting::get('wa_gateway_api_key');

            if (!empty($waUrl)) {
                try {
                    $adalahFonnte = stripos((string) parse_url($waUrl, PHP_URL_HOST), 'fonnte.com') !== false;

                    if ($adalahFonnte) {
                        // Fonnte: token dikirim lewat header Authorization (bukan di body), nomor di kolom target
                        $response = Http::timeout(15)
                            ->withHeaders(['Authorization' => (string) $waApiKey])
                            ->asForm()
                            ->post($waUrl, [
                                'target' => $phone,
                                'message' => $waMessage,
                                'countryCode' => '62',
                            ]);
                    } else {
                        $response = Http::timeout(10)->post($waUrl, [
                            'api_key' => $waApiKey,
                            'phone' => $phone,
                            'receiver' => $phone,
                            'target' => $phone,
                            'message' => $waMessage,
                            'data' => [
                                'message' => $waMessage,
                            ]
                        ]);
                    }

                    if (!$response->successful()) {
                        $deliveryNotes[] = 'WhatsApp Gateway merespons kode: ' . $response->status();
                    } elseif ($adalahFonnte && $response->json('status') === false) {
                        // Fonnte membalas HTTP 200 walau gagal; alasannya ada di kolom reason
                        $deliveryNotes[] = 'WhatsApp (Fonnte) gagal: ' . ($response->json('reason') ?: 'alasan tidak diketahui');
                    } else {
                        $deliveryNotes[] = 'WhatsApp Gateway berhasil mengirim pesan ke ' . $phone;
                    }
                } catch (\Throwable $e) {
                    $deliveryNotes[] = 'WhatsApp Gateway gagal dihubungi (' . $e->getMessage() . ')';
                }
            } else {
                $deliveryNotes[] = 'WhatsApp Gateway belum dikonfigurasi (URL/API Key belum diset)';
            }
        }

        // 3. Simpan perubahan ke database
        $complaint->jawaban = $jawaban;
        $complaint->status = 'dijawab';
        $complaint->dijawab_pada = now();
        $complaint->notifikasi_status = implode(' | ', $deliveryNotes);
        $complaint->save();

        $info = !empty($deliveryNotes) ? implode('. ', $deliveryNotes) : 'Jawaban berhasil disimpan.';

        return redirect()->route('admin.complaints.show', $complaint->id)
            ->with('success', 'Jawaban pengaduan berhasil disimpan ke database! Catatan pengiriman: ' . $info);
    }

    /**
     * Hapus pengaduan (misal spam).
     */
    public function destroy(Complaint $complaint)
    {
        $complaint->delete();
        return redirect()->route('admin.complaints.index')
            ->with('success', 'Data pengaduan berhasil dihapus.');
    }
}

