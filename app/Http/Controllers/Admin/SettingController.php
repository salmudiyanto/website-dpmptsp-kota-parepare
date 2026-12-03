<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    /**
     * Display settings form grouped by tabs.
     */
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'maklumat_pelayanan_data.judul' => 'nullable|string|max:200',
            'maklumat_pelayanan_data.deskripsi' => 'nullable|string|max:1000',
            'maklumat_pelayanan_file' => 'nullable|file|mimes:pdf|max:10240',
            'instansi_koordinat.lat' => 'nullable|numeric|between:-90,90',
            'instansi_koordinat.lng' => 'nullable|numeric|between:-180,180',
            'instansi_sosmed.*' => 'nullable|url|max:255',
            'pengaduan_data.url' => 'nullable|url|max:255',
            'skm_data.nilai_ikm' => 'nullable|numeric|between:0,100',
        ], [
            'instansi_koordinat.lat.numeric' => 'Latitude harus berupa angka, misalnya -4.0104.',
            'instansi_koordinat.lat.between' => 'Latitude harus di antara -90 dan 90.',
            'instansi_koordinat.lng.numeric' => 'Longitude harus berupa angka, misalnya 119.6251.',
            'instansi_koordinat.lng.between' => 'Longitude harus di antara -180 dan 180.',
            'instansi_sosmed.*.url' => 'URL media sosial harus diawali http:// atau https://.',
            'pengaduan_data.url.url' => 'URL portal pengaduan harus diawali http:// atau https://.',
            'skm_data.nilai_ikm.numeric' => 'Nilai IKM harus berupa angka, misalnya 88.65.',
            'skm_data.nilai_ikm.between' => 'Nilai IKM harus di antara 0 dan 100.',
            'maklumat_pelayanan_file.mimes' => 'File SK Standar Pelayanan harus berformat PDF.',
            'maklumat_pelayanan_file.max' => 'Ukuran file SK Standar Pelayanan maksimal 10 MB.',
            'maklumat_pelayanan_file.uploaded' => 'File SK Standar Pelayanan gagal diunggah. Pastikan ukurannya tidak melebihi 10 MB.',
        ]);

        $data = $request->except(['_token', '_method', 'maklumat_pelayanan_file', 'hapus_maklumat_file']);

        if (array_key_exists('maklumat_pelayanan_data', $data)) {
            $data['maklumat_pelayanan_data'] = $this->prosesMaklumat($request, (array) $data['maklumat_pelayanan_data']);
        }

        foreach ($data as $key => $val) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->type === 'json' && is_array($val)) {
                    $setting->value = json_encode($val);
                } else {
                    $setting->value = $val;
                }
                $setting->save();
            } else {
                SiteSetting::create([
                    'group' => 'general',
                    'key' => $key,
                    'value' => is_array($val) ? json_encode($val) : $val,
                    'type' => is_array($val) ? 'json' : 'text',
                    'label' => ucwords(str_replace(['_', '-'], ' ', $key)),
                ]);
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil diperbarui.');
    }

    /**
     * Gabungkan isian maklumat dengan file PDF SK Standar Pelayanan (unggah baru / hapus / pertahankan).
     */
    private function prosesMaklumat(Request $request, array $input)
    {
        $lama = SiteSetting::get('maklumat_pelayanan_data', []);
        $fileLama = is_array($lama) && !empty($lama['file']) ? $lama['file'] : null;
        $file = $fileLama;

        if ($request->hasFile('maklumat_pelayanan_file')) {
            $upload = $request->file('maklumat_pelayanan_file');
            $dir = public_path('uploads/maklumat');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $nama = 'sk-standar-pelayanan-' . time() . '.pdf';
            $upload->move($dir, $nama);
            $file = 'uploads/maklumat/' . $nama;
            $this->hapusFileMaklumat($fileLama);
        } elseif ($request->has('hapus_maklumat_file')) {
            $this->hapusFileMaklumat($fileLama);
            $file = null;
        }

        unset($input['tautan']); // field lama (tautan teks) sudah diganti upload PDF
        $input['file'] = $file;

        return $input;
    }

    private function hapusFileMaklumat($path)
    {
        // Hanya hapus file yang memang diunggah lewat fitur ini
        if ($path && strpos($path, 'uploads/maklumat/') === 0 && strpos($path, '..') === false) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
