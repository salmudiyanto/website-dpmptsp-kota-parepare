<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ComplaintFollowUpController extends Controller
{
    /** Jumlah kesalahan impor yang ditampilkan sekaligus. */
    const MAKS_KESALAHAN_DITAMPILKAN = 20;

    public function index(Request $request)
    {
        $status = $request->input('status');
        $tahun = $request->input('tahun');
        $cari = $request->input('cari');

        $dasar = ComplaintFollowUp::query()->tahun($tahun)->cari($cari);

        $items = (clone $dasar)->statusIs($status)->terbaru()->paginate(15)->appends($request->all());

        $hitung = (clone $dasar)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all();

        return view('admin.follow-ups.index', [
            'items' => $items,
            'status' => $status,
            'tahun' => $tahun,
            'cari' => $cari,
            'daftarTahun' => ComplaintFollowUp::tahunTersedia(),
            'hitung' => $hitung,
            'totalSemua' => array_sum($hitung),
        ]);
    }

    public function create()
    {
        return view('admin.follow-ups.form', [
            'item' => new ComplaintFollowUp(['status' => ComplaintFollowUp::STATUS_PROSES, 'tanggal_masuk' => now()->toDateString()]),
            'saran' => $this->saran(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(ComplaintFollowUp::aturan(), ComplaintFollowUp::pesan(), ComplaintFollowUp::atribut());

        ComplaintFollowUp::create($data);

        return redirect()->route('admin.follow-ups.index')->with('success', 'Data tindak lanjut pengaduan berhasil ditambahkan.');
    }

    public function edit(ComplaintFollowUp $followUp)
    {
        return view('admin.follow-ups.form', ['item' => $followUp, 'saran' => $this->saran()]);
    }

    public function update(Request $request, ComplaintFollowUp $followUp)
    {
        $data = $request->validate(ComplaintFollowUp::aturan(), ComplaintFollowUp::pesan(), ComplaintFollowUp::atribut());

        $followUp->update($data);

        return redirect()->route('admin.follow-ups.index')->with('success', 'Data tindak lanjut pengaduan berhasil diperbarui.');
    }

    public function destroy(ComplaintFollowUp $followUp)
    {
        $followUp->delete();

        return redirect()->route('admin.follow-ups.index')->with('success', 'Data tindak lanjut pengaduan berhasil dihapus.');
    }

    // ------------------------------------------------------------------
    // Impor CSV
    // ------------------------------------------------------------------

    public function importForm()
    {
        return view('admin.follow-ups.import', [
            'kolom' => ComplaintFollowUp::KOLOM_CSV,
            'maksBaris' => ComplaintFollowUp::MAKS_BARIS_CSV,
            'maksKb' => ComplaintFollowUp::MAKS_KB_CSV,
        ]);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ComplaintFollowUp::KOLOM_CSV, ';');
            fputcsv($out, [
                '2026-01-15', 'Budi Santoso', 'Izin Mendirikan Bangunan', 'Pelayanan',
                'Proses penerbitan izin terlalu lama.', 'Sudah dikoordinasikan dengan tim teknis.',
                'Dinas Pekerjaan Umum', 'WhatsApp', '2026-01-20', 'selesai',
            ], ';');
            fclose($out);
        }, 'template-tindak-lanjut-pengaduan.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'berkas_csv' => 'required|file|mimes:csv,txt|max:' . ComplaintFollowUp::MAKS_KB_CSV,
        ], [
            'berkas_csv.required' => 'Pilih file CSV terlebih dahulu.',
            'berkas_csv.mimes' => 'File harus berformat CSV (.csv).',
            'berkas_csv.max' => 'Ukuran file maksimal ' . (ComplaintFollowUp::MAKS_KB_CSV / 1024) . ' MB.',
            'berkas_csv.uploaded' => 'File gagal diunggah. Ukuran file maksimal ' . (ComplaintFollowUp::MAKS_KB_CSV / 1024) . ' MB.',
        ]);

        $hasil = $this->bacaCsv($request->file('berkas_csv')->getRealPath());

        if (!empty($hasil['kesalahan'])) {
            return redirect()->route('admin.follow-ups.import')
                ->with('kesalahan_impor', $hasil['kesalahan'])
                ->with('sisa_kesalahan', $hasil['sisa']);
        }

        // Semua baris sudah valid: simpan dalam satu transaksi
        DB::transaction(function () use ($hasil) {
            foreach ($hasil['baris'] as $baris) {
                ComplaintFollowUp::create($baris);
            }
        });

        return redirect()->route('admin.follow-ups.index')
            ->with('success', count($hasil['baris']) . ' data tindak lanjut pengaduan berhasil diimpor.');
    }

    /**
     * Membaca dan memvalidasi seluruh isi CSV (belum menyimpan apa pun).
     *
     * @return array ['baris' => data valid, 'kesalahan' => daftar pesan (maks 20), 'sisa' => jumlah kesalahan lain]
     */
    private function bacaCsv($path)
    {
        $isi = (string) file_get_contents($path);
        if (trim($isi) === '') {
            return $this->gagal('File CSV kosong.');
        }
        if (!mb_check_encoding($isi, 'UTF-8')) {
            return $this->gagal('File harus berencoding UTF-8. Di Excel pilih "Simpan Sebagai" > "CSV UTF-8 (Dipisahkan koma)".');
        }
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi);

        $barisJudul = strtok($isi, "\r\n");
        $pemisah = substr_count($barisJudul, ';') > substr_count($barisJudul, ',') ? ';' : ',';

        // Baca lewat stream memori agar fgetcsv menangani teks multi-baris dalam tanda kutip
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $isi);
        rewind($stream);

        $judul = fgetcsv($stream, 0, $pemisah);
        $judul = array_map(function ($j) {
            return strtolower(trim((string) $j));
        }, $judul ?: []);

        $hilang = array_diff(ComplaintFollowUp::KOLOM_CSV, $judul);
        if (!empty($hilang)) {
            fclose($stream);
            return $this->gagal('Judul kolom tidak sesuai template. Kolom yang tidak ditemukan: ' . implode(', ', $hilang) . '.');
        }

        $baris = [];
        $kesalahan = [];
        $totalKesalahan = 0;
        $nomor = 1; // baris judul = baris 1
        $jumlahData = 0;

        while (($data = fgetcsv($stream, 0, $pemisah)) !== false) {
            $nomor++;

            $nilai = [];
            foreach ($judul as $i => $nama) {
                if (in_array($nama, ComplaintFollowUp::KOLOM_CSV, true)) {
                    $teks = isset($data[$i]) ? trim((string) $data[$i]) : '';
                    $nilai[$nama] = $teks === '' ? null : $teks;
                }
            }

            // Baris yang seluruhnya kosong dilewati
            if (count(array_filter($nilai, function ($v) {
                return $v !== null;
            })) === 0) {
                continue;
            }

            $jumlahData++;
            if ($jumlahData > ComplaintFollowUp::MAKS_BARIS_CSV) {
                fclose($stream);
                return $this->gagal('Jumlah baris melebihi batas ' . number_format(ComplaintFollowUp::MAKS_BARIS_CSV, 0, ',', '.') . ' baris. Pecah file menjadi beberapa bagian.');
            }

            $nilai['tanggal_masuk'] = $this->ubahTanggal($nilai['tanggal_masuk']);
            $nilai['tanggal_selesai'] = $this->ubahTanggal($nilai['tanggal_selesai']);
            $nilai['status'] = $this->ubahStatus($nilai['status']);

            $validator = Validator::make($nilai, ComplaintFollowUp::aturan(), ComplaintFollowUp::pesan(), ComplaintFollowUp::atributCsv());

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $pesan) {
                    $totalKesalahan++;
                    if (count($kesalahan) < self::MAKS_KESALAHAN_DITAMPILKAN) {
                        $kesalahan[] = 'Baris ' . $nomor . ': ' . $pesan;
                    }
                }
                continue;
            }

            $baris[] = $validator->validated();
        }
        fclose($stream);

        if ($jumlahData === 0) {
            return $this->gagal('File tidak berisi data. Isi minimal satu baris di bawah judul kolom.');
        }

        return [
            'baris' => $baris,
            'kesalahan' => $kesalahan,
            'sisa' => max(0, $totalKesalahan - count($kesalahan)),
        ];
    }

    private function gagal($pesan)
    {
        return ['baris' => [], 'kesalahan' => [$pesan], 'sisa' => 0];
    }

    /** DD/MM/YYYY menjadi YYYY-MM-DD; format lain dibiarkan agar divalidasi aturan tanggal. */
    private function ubahTanggal($nilai)
    {
        if ($nilai === null) {
            return null;
        }
        if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $nilai, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        return $nilai;
    }

    /** Status tanpa membedakan huruf besar kecil; kosong dianggap proses. */
    private function ubahStatus($nilai)
    {
        if ($nilai === null) {
            return ComplaintFollowUp::STATUS_PROSES;
        }

        return str_replace(' ', '_', preg_replace('/\s+/', ' ', mb_strtolower($nilai)));
    }

    private function saran()
    {
        $hasil = [];
        foreach (ComplaintFollowUp::KOLOM_SARAN as $kolom) {
            $hasil[$kolom] = ComplaintFollowUp::saran($kolom);
        }

        return $hasil;
    }
}
