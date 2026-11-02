<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\SiteSetting;

class AboutController extends Controller
{
    /**
     * Display the About management dashboard in Admin CMS.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $about = SiteSetting::getAboutData();
        return view('admin.about.index', compact('about'));
    }

    /**
     * Update the About sections in SiteSetting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $current = SiteSetting::getAboutData();
        $section = $request->input('section', 'all');

        // 1. LATAR BELAKANG
        if ($section === 'all' || $section === 'latar_belakang') {
            $latar = $current['latar_belakang'];
            $latar['judul'] = $request->input('latar_belakang_judul', $latar['judul'] ?? '');
            $latar['subjudul'] = $request->input('latar_belakang_subjudul', $latar['subjudul'] ?? '');
            $latar['teks'] = $request->input('latar_belakang_teks', $latar['teks'] ?? '');
            $latar['tahun_berdiri'] = $request->input('latar_belakang_tahun', $latar['tahun_berdiri'] ?? '2016');
            $latar['total_layanan'] = $request->input('latar_belakang_layanan', $latar['total_layanan'] ?? '120+');
            $latar['instansi_bergabung'] = $request->input('latar_belakang_instansi', $latar['instansi_bergabung'] ?? '24 Instansi');

            if ($request->hasFile('latar_belakang_gambar_file')) {
                $file = $request->file('latar_belakang_gambar_file');
                $filename = 'gedung-mpp-' . time() . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
                $dest = public_path('images/tentang');
                if (!File::exists($dest)) {
                    File::makeDirectory($dest, 0755, true);
                }
                $file->move($dest, $filename);
                $latar['gambar'] = 'images/tentang/' . $filename;
            } elseif ($request->filled('latar_belakang_gambar')) {
                $latar['gambar'] = $request->input('latar_belakang_gambar');
            }

            SiteSetting::updateOrCreate(
                ['key' => 'about_latar_belakang'],
                [
                    'group' => 'about',
                    'value' => json_encode($latar),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Latar Belakang'
                ]
            );
        }

        // 2. DASAR HUKUM
        if ($section === 'all' || $section === 'dasar_hukum') {
            $hukumList = [];
            $nomorArr = $request->input('hukum_nomor', []);
            $kategoriArr = $request->input('hukum_kategori', []);
            $tentangArr = $request->input('hukum_tentang', []);

            if (is_array($nomorArr)) {
                foreach ($nomorArr as $idx => $nomor) {
                    if (!empty($nomor)) {
                        $hukumList[] = [
                            'kategori' => $kategoriArr[$idx] ?? 'Peraturan',
                            'nomor' => $nomor,
                            'tentang' => $tentangArr[$idx] ?? '',
                        ];
                    }
                }
            }

            if (!empty($hukumList)) {
                SiteSetting::updateOrCreate(
                    ['key' => 'about_dasar_hukum'],
                    [
                        'group' => 'about',
                        'value' => json_encode($hukumList),
                        'type' => 'json',
                        'label' => 'Tentang Kami - Dasar Hukum'
                    ]
                );
            }
        }

        // 3. VISI, MISI & MOTO
        if ($section === 'all' || $section === 'visi_misi') {
            $misiRaw = $request->input('visi_misi_misi', '');
            $misiItems = [];
            if (is_array($misiRaw)) {
                $misiItems = array_values(array_filter($misiRaw));
            } else {
                $lines = explode("\n", str_replace("\r", "", $misiRaw));
                foreach ($lines as $line) {
                    $trim = trim($line);
                    if (!empty($trim)) {
                        $misiItems[] = preg_replace('/^\d+[\.\)]\s*/', '', $trim);
                    }
                }
            }

            $visiMisi = [
                'visi' => $request->input('visi_misi_visi', $current['visi_misi']['visi'] ?? ''),
                'misi' => !empty($misiItems) ? $misiItems : ($current['visi_misi']['misi'] ?? []),
                'moto' => $request->input('visi_misi_moto', $current['visi_misi']['moto'] ?? ''),
                'maklumat' => $request->input('visi_misi_maklumat', $current['visi_misi']['maklumat'] ?? ''),
            ];

            SiteSetting::updateOrCreate(
                ['key' => 'about_visi_misi'],
                [
                    'group' => 'about',
                    'value' => json_encode($visiMisi),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Visi Misi dan Moto'
                ]
            );
        }

        // 4. TUPOKSI
        if ($section === 'all' || $section === 'tupoksi') {
            $fungsiList = [];
            $fJudul = $request->input('fungsi_judul', []);
            $fDeskripsi = $request->input('fungsi_deskripsi', []);

            if (is_array($fJudul)) {
                foreach ($fJudul as $idx => $j) {
                    if (!empty($j)) {
                        $fungsiList[] = [
                            'nomor' => sprintf('%02d', $idx + 1),
                            'judul' => $j,
                            'deskripsi' => $fDeskripsi[$idx] ?? '',
                        ];
                    }
                }
            }

            $tupoksi = [
                'tugas_pokok' => $request->input('tugas_pokok', $current['tupoksi']['tugas_pokok'] ?? ''),
                'fungsi' => !empty($fungsiList) ? $fungsiList : ($current['tupoksi']['fungsi'] ?? []),
            ];

            SiteSetting::updateOrCreate(
                ['key' => 'about_tugas_fungsi'],
                [
                    'group' => 'about',
                    'value' => json_encode($tupoksi),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Tugas Pokok dan Fungsi'
                ]
            );
        }

        // 5. STRUKTUR ORGANISASI & PROFIL PEJABAT / STAF
        if ($section === 'all' || $section === 'struktur') {
            $struktur = $current['struktur'];
            $struktur['bagan_keterangan'] = $request->input('bagan_keterangan', $struktur['bagan_keterangan'] ?? '');

            // Upload Bagan Gambar
            if ($request->hasFile('bagan_gambar_file')) {
                $file = $request->file('bagan_gambar_file');
                $filename = 'bagan-struktur-' . time() . '.' . ($file->getClientOriginalExtension() ?: 'svg');
                $dest = public_path('images/tentang');
                if (!File::exists($dest)) {
                    File::makeDirectory($dest, 0755, true);
                }
                $file->move($dest, $filename);
                $struktur['bagan_gambar'] = 'images/tentang/' . $filename;
            } elseif ($request->filled('bagan_gambar')) {
                $struktur['bagan_gambar'] = $request->input('bagan_gambar');
            }

            // Pejabat (Level Kadis s/d Kasi - DENGAN FOTO)
            $pNama = $request->input('pejabat_nama', []);
            $pJabatan = $request->input('pejabat_jabatan', []);
            $pNip = $request->input('pejabat_nip', []);
            $pPangkat = $request->input('pejabat_pangkat', []);
            $pFotoOld = $request->input('pejabat_foto_old', []);

            $pejabatList = [];
            if (is_array($pNama)) {
                $destPejabat = public_path('images/pejabat');
                if (!File::exists($destPejabat)) {
                    File::makeDirectory($destPejabat, 0755, true);
                }

                foreach ($pNama as $idx => $nama) {
                    if (!empty($nama)) {
                        $fotoPath = $pFotoOld[$idx] ?? 'images/pejabat/avatar-pejabat.svg';

                        // Check if new photo file was uploaded for this row
                        if ($request->hasFile("pejabat_foto_file_{$idx}")) {
                            $file = $request->file("pejabat_foto_file_{$idx}");
                            $filename = 'pejabat-' . Str::slug($nama) . '-' . time() . '.' . ($file->getClientOriginalExtension() ?: 'jpg');
                            $file->move($destPejabat, $filename);
                            $fotoPath = 'images/pejabat/' . $filename;
                        }

                        $pejabatList[] = [
                            'nama' => $nama,
                            'jabatan' => $pJabatan[$idx] ?? '',
                            'nip' => $pNip[$idx] ?? '',
                            'pangkat' => $pPangkat[$idx] ?? '',
                            'foto' => $fotoPath,
                            'level' => 'pejabat',
                        ];
                    }
                }
            }
            if (!empty($pejabatList)) {
                $struktur['pejabat'] = $pejabatList;
            }

            // Staf (Level di bawah Kasi - HANYA NAMA & JABATAN)
            $sNama = $request->input('staf_nama', []);
            $sJabatan = $request->input('staf_jabatan', []);
            $sUnit = $request->input('staf_unit', []);

            $stafList = [];
            if (is_array($sNama)) {
                foreach ($sNama as $idx => $nama) {
                    if (!empty($nama)) {
                        $stafList[] = [
                            'nama' => $nama,
                            'jabatan' => $sJabatan[$idx] ?? '',
                            'unit' => $sUnit[$idx] ?? '',
                        ];
                    }
                }
            }
            if (!empty($stafList)) {
                $struktur['staf'] = $stafList;
            }

            SiteSetting::updateOrCreate(
                ['key' => 'about_struktur'],
                [
                    'group' => 'about',
                    'value' => json_encode($struktur),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Struktur Organisasi dan Profil Pejabat'
                ]
            );
        }

        // 6. FASILITAS LAYANAN
        if ($section === 'all' || $section === 'fasilitas') {
            $fasilitas = $current['fasilitas'];
            $fasilitas['sdm_info'] = $request->input('sdm_info', $fasilitas['sdm_info'] ?? '');

            $fNama = $request->input('fasilitas_nama', []);
            $fDeskripsi = $request->input('fasilitas_deskripsi', []);
            $fIkon = $request->input('fasilitas_ikon', []);

            $fasList = [];
            if (is_array($fNama)) {
                foreach ($fNama as $idx => $nama) {
                    if (!empty($nama)) {
                        $fasList[] = [
                            'nama' => $nama,
                            'deskripsi' => $fDeskripsi[$idx] ?? '',
                            'ikon' => $fIkon[$idx] ?? 'sparkles',
                        ];
                    }
                }
            }
            if (!empty($fasList)) {
                $fasilitas['daftar'] = $fasList;
            }

            SiteSetting::updateOrCreate(
                ['key' => 'about_fasilitas'],
                [
                    'group' => 'about',
                    'value' => json_encode($fasilitas),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Sumber Daya dan Fasilitas Layanan'
                ]
            );
        }

        // 7. KOMITMEN INTEGRITAS & PRESTASI
        if ($section === 'all' || $section === 'integritas') {
            $integritas = $current['integritas'];
            $integritas['judul'] = $request->input('integritas_judul', $integritas['judul'] ?? '');
            $integritas['teks'] = $request->input('integritas_teks', $integritas['teks'] ?? '');

            // Poin Integritas
            $poinRaw = $request->input('integritas_poin', '');
            if (is_array($poinRaw)) {
                $integritas['poin'] = array_values(array_filter($poinRaw));
            } else {
                $lines = explode("\n", str_replace("\r", "", $poinRaw));
                $pItems = [];
                foreach ($lines as $line) {
                    $trim = trim($line);
                    if (!empty($trim)) {
                        $pItems[] = preg_replace('/^[-*•]\s*/', '', $trim);
                    }
                }
                if (!empty($pItems)) {
                    $integritas['poin'] = $pItems;
                }
            }

            // Prestasi
            $prTahun = $request->input('prestasi_tahun', []);
            $prNama = $request->input('prestasi_nama', []);
            $prPemberi = $request->input('prestasi_pemberi', []);
            $prKeterangan = $request->input('prestasi_keterangan', []);

            $prestasiList = [];
            if (is_array($prNama)) {
                foreach ($prNama as $idx => $nama) {
                    if (!empty($nama)) {
                        $prestasiList[] = [
                            'tahun' => $prTahun[$idx] ?? date('Y'),
                            'nama' => $nama,
                            'pemberi' => $prPemberi[$idx] ?? '',
                            'keterangan' => $prKeterangan[$idx] ?? '',
                        ];
                    }
                }
            }
            if (!empty($prestasiList)) {
                $integritas['prestasi'] = $prestasiList;
            }

            SiteSetting::updateOrCreate(
                ['key' => 'about_integritas'],
                [
                    'group' => 'about',
                    'value' => json_encode($integritas),
                    'type' => 'json',
                    'label' => 'Tentang Kami - Komitmen Integritas dan Prestasi'
                ]
            );
        }

        $activeTab = $request->input('active_tab', 'latar_belakang');
        return redirect()->route('admin.about.index', ['tab' => $activeTab])
            ->with('success', 'Data informasi Tentang Kami berhasil diperbarui.');
    }
}

