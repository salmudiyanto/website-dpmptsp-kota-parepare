<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitType extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'opd_id',
        'nama',
        'singkatan',
        'durasi',
        'biaya',
        'biaya_nominal',
        'dasar_hukum',
        'formulir_url',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
        'biaya_nominal' => 'integer',
    ];

    protected $appends = [
        'syarat',
        'nama_opd',
        'formulir_unduh_url',
    ];

    /** Folder unggahan formulir izin (di dalam public/uploads) */
    const FOLDER_FORMULIR = 'formulir';

    const TEKS_GRATIS = 'Rp 0,- (Gratis)';

    /** Teks biaya untuk tampilan, mis. "Rp 50.000,-" (satu-satunya tempat format rupiah) */
    public static function formatBiaya($nominal)
    {
        $nominal = (int) $nominal;

        return $nominal > 0 ? 'Rp ' . number_format($nominal, 0, ',', '.') . ',-' : self::TEKS_GRATIS;
    }

    /**
     * Pilihan biaya untuk form: ['jenis' => 'gratis'|'manual'|null, 'nominal' => int|null].
     * Memakai biaya_nominal bila ada; untuk data lama, menebak dari teks biaya.
     */
    public function pilihanBiaya()
    {
        if ($this->biaya_nominal !== null) {
            return (int) $this->biaya_nominal > 0
                ? ['jenis' => 'manual', 'nominal' => (int) $this->biaya_nominal]
                : ['jenis' => 'gratis', 'nominal' => null];
        }

        $teks = trim((string) $this->biaya);
        if ($teks === '') {
            return ['jenis' => null, 'nominal' => null];
        }

        $angka = (int) preg_replace('/\D/', '', $teks);
        if (stripos($teks, 'gratis') !== false || $angka === 0) {
            return ['jenis' => 'gratis', 'nominal' => null];
        }

        return ['jenis' => 'manual', 'nominal' => $angka];
    }

    /** Apakah formulir berupa file unggahan (bukan URL atau penanda lama seperti "#" dan "-") */
    public function punyaFileFormulir()
    {
        $path = (string) $this->formulir_url;

        return strpos($path, 'uploads/' . self::FOLDER_FORMULIR . '/') === 0 && is_file(public_path($path));
    }

    /**
     * Alamat unduh formulir untuk halaman publik: file unggahan, atau URL luar lama yang masih berfungsi.
     * Kosong (null) bila belum ada formulir.
     */
    public function getFormulirUnduhUrlAttribute()
    {
        $path = trim((string) $this->formulir_url);

        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
            return $path;
        }

        return $this->punyaFileFormulir() ? asset($path) : null;
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }

    /**
     * Nama dinas OPD penanggung jawab (dikirim ke halaman publik Cek Persyaratan).
     */
    public function getNamaOpdAttribute()
    {
        return $this->opd ? $this->opd->nama_dinas : null;
    }

    public function getSyaratAttribute()
    {
        return $this->relationLoaded('requirements')
            ? $this->requirements->pluck('nama_syarat')->toArray()
            : $this->requirements()->pluck('nama_syarat')->toArray();
    }

    public function requirements()
    {
        return $this->hasMany(PermitRequirement::class, 'permit_type_id')->orderBy('urutan', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('urutan', 'asc');
    }
}
