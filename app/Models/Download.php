<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_type_id',
        'judul',
        'kategori',
        'nomor_regulasi',
        'tipe_file',
        'ukuran_file',
        'file_path',
        'unduh_count',
        'tanggal_publikasi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'unduh_count' => 'integer',
        'tanggal_publikasi' => 'date',
    ];

    /** Izin pemilik dokumen (hanya untuk dokumen formulir yang dibuat otomatis dari Master Izin) */
    public function izin()
    {
        return $this->belongsTo(PermitType::class, 'permit_type_id');
    }

    /** Dokumen dibuat otomatis dari formulir di Master Izin (file dan hapus dikunci) */
    public function otomatisDariIzin()
    {
        return $this->permit_type_id !== null;
    }

    /** Ukuran file untuk tampilan, mis. "120 KB" atau "1.2 MB" (satu-satunya tempat format ukuran) */
    public static function formatUkuran($bytes)
    {
        $kb = round($bytes / 1024, 1);

        return $kb > 1024 ? round($kb / 1024, 2) . ' MB' : $kb . ' KB';
    }

    /** Kategori dokumen yang dikelola role Perizinan */
    const KATEGORI_PERIZINAN = ['Formulir', 'Standar Pelayanan', 'SOP', 'Panduan', 'Regulasi Daerah'];

    /** Kategori dokumen yang dikelola role Sekretariat (Dokumen Perencanaan & Pelaporan) */
    const KATEGORI_SEKRETARIAT = ['Renja', 'Renstra', 'LKPJ', 'LKjIP', 'Perjanjian Kinerja', 'RKA/DPA', 'Dokumen Sekretariat Lainnya'];

    /** Dokumen sekretariat? */
    public static function kategoriSekretariat($kategori)
    {
        return in_array($kategori, self::KATEGORI_SEKRETARIAT, true);
    }

    /** Kategori yang boleh dipilih user saat menambah/mengubah dokumen */
    public static function kategoriUntuk($user)
    {
        if ($user && $user->role === 'superadmin') {
            return array_merge(self::KATEGORI_PERIZINAN, self::KATEGORI_SEKRETARIAT);
        }

        if ($user && $user->role === 'sekretariat') {
            return self::KATEGORI_SEKRETARIAT;
        }

        return self::KATEGORI_PERIZINAN;
    }

    /** Batasi daftar dokumen sesuai role: sekretariat hanya miliknya, perizinan tanpa dokumen sekretariat */
    public function scopeDapatDilihatOleh($query, $user)
    {
        if ($user && $user->role === 'superadmin') {
            return $query;
        }

        if ($user && $user->role === 'sekretariat') {
            return $query->whereIn('kategori', self::KATEGORI_SEKRETARIAT);
        }

        return $query->whereNotIn('kategori', self::KATEGORI_SEKRETARIAT);
    }

    /** Aturan satu-satunya untuk "boleh mengelola dokumen ini?" (dipakai controller dan tampilan) */
    public function bolehDikelolaOleh($user)
    {
        if (!$user) {
            return false;
        }

        if ($user->role === 'superadmin') {
            return true;
        }

        return $user->role === 'sekretariat'
            ? self::kategoriSekretariat($this->kategori)
            : !self::kategoriSekretariat($this->kategori);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1)->orderBy('tanggal_publikasi', 'desc');
    }

    public function getTipeAttribute()
    {
        return $this->tipe_file;
    }

    public function getUkuranAttribute()
    {
        return $this->ukuran_file;
    }

    public function getTanggalAttribute()
    {
        return $this->tanggal_publikasi ? $this->tanggal_publikasi->format('d M Y') : '';
    }

    public function getFileUrlAttribute()
    {
        if (empty($this->file_path) || $this->file_path === '#') {
            return '#';
        }
        if (strpos($this->file_path, 'http') === 0) {
            return $this->file_path;
        }
        return asset($this->file_path);
    }
}
