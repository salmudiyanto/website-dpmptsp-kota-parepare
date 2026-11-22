<?php

namespace App\Http\Controllers;

use App\Services\LacakPerizinanService;
use Illuminate\Http\Request;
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
                'nomor' => 'required|string|max:50',
            ], [
                'nomor.required' => 'Nomor pendaftaran wajib diisi.',
                'nomor.max' => 'Nomor pendaftaran terlalu panjang (maksimal 50 karakter).',
            ]);

            if ($validator->fails()) {
                $pesanError = $validator->errors()->first('nomor');
            } else {
                $berkas = $layanan->cari($nomor);
            }
        }

        return view('pages.lacak-perizinan', [
            'nomor' => $nomor,
            'dicari' => $dicari,
            'berkas' => $berkas,
            'pesanError' => $pesanError,
            'contohNomor' => $layanan->contohNomor(),
        ]);
    }
}
