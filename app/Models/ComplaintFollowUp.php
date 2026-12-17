<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintFollowUp extends Model
{
    use HasFactory;

    protected $table = 'complaint_follow_ups';

    const STATUS_PROSES = 'proses';
    const STATUS_SELESAI = 'selesai';
    const STATUS_TIDAK_DAPAT = 'tidak_dapat_ditindaklanjuti';

    /** Nilai status beserta label tampilannya (satu-satunya sumber). */
    const STATUS = [
        self::STATUS_PROSES => 'Proses',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_TIDAK_DAPAT => 'Tidak dapat ditindaklanjuti',
    ];

    /** Warna lencana per status (kelas Tailwind untuk halaman publik dan admin). */
    const WARNA = [
        self::STATUS_PROSES => 'bg-amber-50 text-amber-700 border-amber-200',
        self::STATUS_SELESAI => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        self::STATUS_TIDAK_DAPAT => 'bg-slate-100 text-slate-600 border-slate-300',
    ];

    /** Nama kolom pada file CSV (urutan sama dengan template). */
    const KOLOM_CSV = [
        'tanggal_masuk', 'nama', 'jenis_izin', 'jenis_pengaduan', 'isi_pengaduan',
        'tindak_lanjut', 'instansi', 'kanal', 'tanggal_selesai', 'status',
    ];

    /** Kolom teks bebas yang boleh disarankan sebagai isian (datalist). */
    const KOLOM_SARAN = ['jenis_izin', 'jenis_pengaduan', 'instansi', 'kanal'];

    const MAKS_BARIS_CSV = 1000;
    const MAKS_KB_CSV = 2048;

    protected $fillable = [
        'tanggal_masuk',
        'nama',
        'jenis_izin',
        'jenis_pengaduan',
        'isi_pengaduan',
        'tindak_lanjut',
        'instansi',
        'kanal',
        'tanggal_selesai',
        'status',
    ];

    protected $dates = [
        'tanggal_masuk',
        'tanggal_selesai',
        'created_at',
        'updated_at',
    ];

    // ------------------------------------------------------------------
    // Perapian teks sebelum disimpan (spasi ganda dibuang)
    // ------------------------------------------------------------------

    private static function rapikan($nilai)
    {
        $hasil = preg_replace('/\s+/u', ' ', trim((string) $nilai));
        return $hasil === null ? '' : $hasil;
    }

    private static function rapikanOpsional($nilai)
    {
        $hasil = self::rapikan($nilai);
        return $hasil === '' ? null : $hasil;
    }

    public function setNamaAttribute($nilai)
    {
        $this->attributes['nama'] = self::rapikan($nilai);
    }

    public function setJenisIzinAttribute($nilai)
    {
        $this->attributes['jenis_izin'] = self::rapikan($nilai);
    }

    public function setJenisPengaduanAttribute($nilai)
    {
        $this->attributes['jenis_pengaduan'] = self::rapikan($nilai);
    }

    public function setKanalAttribute($nilai)
    {
        $this->attributes['kanal'] = self::rapikan($nilai);
    }

    public function setInstansiAttribute($nilai)
    {
        $this->attributes['instansi'] = self::rapikanOpsional($nilai);
    }

    public function setIsiPengaduanAttribute($nilai)
    {
        $this->attributes['isi_pengaduan'] = trim((string) $nilai);
    }

    public function setTindakLanjutAttribute($nilai)
    {
        $teks = trim((string) $nilai);
        $this->attributes['tindak_lanjut'] = $teks === '' ? null : $teks;
    }

    // ------------------------------------------------------------------
    // Accessor
    // ------------------------------------------------------------------

    public function getStatusLabelAttribute()
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusWarnaAttribute()
    {
        return self::WARNA[$this->status] ?? self::WARNA[self::STATUS_PROSES];
    }

    // ------------------------------------------------------------------
    // Scope
    // ------------------------------------------------------------------

    public function scopeTahun($query, $tahun)
    {
        return $tahun ? $query->whereYear('tanggal_masuk', (int) $tahun) : $query;
    }

    public function scopeStatusIs($query, $status)
    {
        return array_key_exists((string) $status, self::STATUS) ? $query->where('status', $status) : $query;
    }

    public function scopeCari($query, $kata)
    {
        $kata = trim((string) $kata);
        if ($kata === '') {
            return $query;
        }
        $kata = addcslashes($kata, '%_\\');

        return $query->where(function ($q) use ($kata) {
            $q->where('nama', 'like', "%{$kata}%")
              ->orWhere('isi_pengaduan', 'like', "%{$kata}%")
              ->orWhere('jenis_izin', 'like', "%{$kata}%")
              ->orWhere('jenis_pengaduan', 'like', "%{$kata}%");
        });
    }

    public function scopeTerbaru($query)
    {
        return $query->orderBy('tanggal_masuk', 'desc')->orderBy('id', 'desc');
    }

    // ------------------------------------------------------------------
    // Aturan validasi (dipakai form admin DAN impor CSV)
    // ------------------------------------------------------------------

    public static function aturan()
    {
        return [
            'tanggal_masuk' => 'required|date_format:Y-m-d|before_or_equal:today',
            'nama' => 'required|string|max:150',
            'jenis_izin' => 'required|string|max:150',
            'jenis_pengaduan' => 'required|string|max:100',
            'isi_pengaduan' => 'required|string|max:5000',
            'tindak_lanjut' => 'nullable|required_if:status,' . self::STATUS_SELESAI . ',' . self::STATUS_TIDAK_DAPAT . '|string|max:5000',
            'instansi' => 'nullable|string|max:150',
            'kanal' => 'required|string|max:100',
            'tanggal_selesai' => 'nullable|required_if:status,' . self::STATUS_SELESAI . '|date_format:Y-m-d|after_or_equal:tanggal_masuk',
            'status' => 'required|in:' . implode(',', array_keys(self::STATUS)),
        ];
    }

    public static function pesan()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'date_format' => ':attribute harus berupa tanggal yang valid.',
            'in' => ':attribute tidak valid. Pilihan: proses, selesai, tidak dapat ditindaklanjuti.',
            'tanggal_masuk.before_or_equal' => ':attribute tidak boleh di masa depan.',
            'tindak_lanjut.required_if' => ':attribute wajib diisi bila status Selesai atau Tidak dapat ditindaklanjuti.',
            'tanggal_selesai.required_if' => ':attribute wajib diisi bila status Selesai.',
            'tanggal_selesai.after_or_equal' => ':attribute tidak boleh lebih awal dari tanggal_masuk.',
        ];
    }

    /** Nama kolom yang mudah dibaca untuk pesan di form admin. */
    public static function atribut()
    {
        return [
            'tanggal_masuk' => 'Tanggal masuk',
            'nama' => 'Nama',
            'jenis_izin' => 'Jenis izin',
            'jenis_pengaduan' => 'Jenis pengaduan',
            'isi_pengaduan' => 'Isi pengaduan',
            'tindak_lanjut' => 'Balasan / tindak lanjut',
            'instansi' => 'Instansi',
            'kanal' => 'Kanal',
            'tanggal_selesai' => 'Tanggal selesai',
            'status' => 'Progres / status',
        ];
    }

    /** Untuk impor CSV: nama atribut = nama kolom CSV apa adanya. */
    public static function atributCsv()
    {
        return array_combine(self::KOLOM_CSV, self::KOLOM_CSV);
    }

    // ------------------------------------------------------------------
    // Data bantu (statistik, tahun, saran isian)
    // ------------------------------------------------------------------

    private static function persen($jumlah, $total)
    {
        return $total > 0 ? round($jumlah / $total * 100, 1) : 0;
    }

    /** Daftar tahun (terbaru dulu) yang memiliki data. */
    public static function tahunTersedia()
    {
        return static::query()
            ->select('tanggal_masuk')
            ->distinct()
            ->pluck('tanggal_masuk')
            ->map(function ($tanggal) {
                return (int) $tanggal->format('Y');
            })
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    /** Nilai yang pernah dipakai pada kolom teks bebas, untuk saran isian. */
    public static function saran($kolom)
    {
        if (!in_array($kolom, self::KOLOM_SARAN, true)) {
            return [];
        }

        return static::query()
            ->whereNotNull($kolom)
            ->distinct()
            ->orderBy($kolom)
            ->limit(200)
            ->pluck($kolom)
            ->all();
    }

    /**
     * Statistik pengaduan (opsional per tahun):
     * total, jumlah + persentase per status, dan rincian jenis pengaduan.
     */
    public static function statistik($tahun = null)
    {
        $dasar = static::query()->tahun($tahun);

        $perStatus = (clone $dasar)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all();
        $total = (int) array_sum($perStatus);

        $status = [];
        foreach (self::STATUS as $kode => $label) {
            $jumlah = (int) ($perStatus[$kode] ?? 0);
            $status[$kode] = ['label' => $label, 'jumlah' => $jumlah, 'persen' => self::persen($jumlah, $total)];
        }

        // Jenis pengaduan digabung tanpa membedakan huruf besar kecil ("Pelayanan" = "pelayanan")
        $kelompok = [];
        $baris = (clone $dasar)->selectRaw('jenis_pengaduan, count(*) as total')->groupBy('jenis_pengaduan')->get();
        foreach ($baris as $item) {
            $kunci = mb_strtolower($item->jenis_pengaduan);
            if (!isset($kelompok[$kunci])) {
                $kelompok[$kunci] = ['label' => $item->jenis_pengaduan, 'jumlah' => 0, 'terbanyak' => 0];
            }
            $kelompok[$kunci]['jumlah'] += (int) $item->total;
            if ((int) $item->total > $kelompok[$kunci]['terbanyak']) {
                $kelompok[$kunci]['terbanyak'] = (int) $item->total;
                $kelompok[$kunci]['label'] = $item->jenis_pengaduan;
            }
        }
        $jenis = [];
        foreach ($kelompok as $item) {
            $jenis[] = ['label' => $item['label'], 'jumlah' => $item['jumlah'], 'persen' => self::persen($item['jumlah'], $total)];
        }
        usort($jenis, function ($a, $b) {
            return $b['jumlah'] <=> $a['jumlah'] ?: strcmp($a['label'], $b['label']);
        });

        return [
            'total' => $total,
            'status' => $status,
            'persen_selesai' => $status[self::STATUS_SELESAI]['persen'],
            'jenis' => $jenis,
        ];
    }
}
