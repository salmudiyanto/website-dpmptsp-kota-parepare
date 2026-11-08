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
        'durasi',
        'biaya',
        'dasar_hukum',
        'formulir_url',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    protected $appends = [
        'syarat',
        'nama_opd',
    ];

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
