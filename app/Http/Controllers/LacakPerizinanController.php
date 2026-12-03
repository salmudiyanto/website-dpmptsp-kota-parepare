<?php

namespace App\Http\Controllers;

use App\Exceptions\LayananLacakTidakTersedia;
use App\Services\LacakPerizinanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class LacakPerizinanController extends Controller
{
    public function index(Request $request, LacakPerizinanService $layanan)
    {
        $nomor = trim((string) $request->query('nomor', ''));
        $dicari = $request->has('nomor');
        $berkas = null;
        $pesanError = null;

        if ($dicari) {
            $validator = Validator::make(['nomor' => $nomor], [
                'nomor' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            ], [
                'nomor.required' => 'Nomor pendaftaran wajib diisi.',
                'nomor.regex' => 'Nomor pendaftaran hanya berisi angka.',
                'nomor.max' => 'Nomor pendaftaran terlalu panjang (maksimal 20 angka).',
            ]);

            if ($validator->fails()) {
                $pesanError = $validator->errors()->first('nomor');
            } else {
                $kunci = 'lacak-perizinan:' . $request->ip();
                $maks = (int) config('lacak_perizinan.maks_pencarian_per_menit', 10);

                if (RateLimiter::tooManyAttempts($kunci, $maks)) {
                    $pesanError = 'Terlalu banyak pencarian. Silakan coba lagi dalam beberapa saat.';
                } else {
                    RateLimiter::hit($kunci, 60);

                    try {
                        $berkas = $layanan->cari($nomor);
                    } catch (LayananLacakTidakTersedia $e) {
                        // Detail teknis hanya di log; pengunjung hanya melihat pesan ramah
                        report($e);
                        $pesanError = 'Layanan pelacakan sedang tidak tersedia, silakan coba beberapa saat lagi.';
                    }
                }
            }
        }

        return view('pages.lacak-perizinan', [
            'nomor' => $nomor,
            'dicari' => $dicari,
            'berkas' => $berkas,
            'pesanError' => $pesanError,
        ]);
    }
}
