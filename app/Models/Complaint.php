<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'whatsapp',
        'isi_aduan',
        'status',
        'jawaban',
        'dijawab_pada',
        'notifikasi_status',
    ];

    protected $dates = [
        'dijawab_pada',
        'created_at',
        'updated_at',
    ];

    /**
     * Scope query untuk aduan yang berstatus menunggu tanggapan.
     */
    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }

    /**
     * Scope query untuk aduan yang sudah dijawab.
     */
    public function scopeDijawab($query)
    {
        return $query->where('status', 'dijawab');
    }

    /**
     * Helper string kontak yang diisi masyarakat.
     */
    public function getKontakSummaryAttribute()
    {
        $parts = [];
        if (!empty($this->whatsapp)) {
            $parts[] = 'WA: ' . $this->whatsapp;
        }
        if (!empty($this->email)) {
            $parts[] = 'Email: ' . $this->email;
        }
        return implode(' | ', $parts) ?: '-';
    }
}

