<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcements';

    protected $fillable = [
        'judul',
        'tipe_media',
        'media_path',
        'youtube_url',
        'tautan_url',
        'tautan_label',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Scope untuk pengumuman aktif dan terurut.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->orderBy('urutan', 'asc')
                     ->latest('id');
    }

    /**
     * Mendapatkan URL media yang dapat diakses langsung oleh browser.
     */
    public function getMediaUrlAttribute()
    {
        if (empty($this->media_path)) {
            return null;
        }

        if (strpos($this->media_path, 'http://') === 0 || strpos($this->media_path, 'https://') === 0) {
            return $this->media_path;
        }

        return asset($this->media_path);
    }

    /**
     * Mendapatkan URL embed YouTube yang siap pakai pada iframe.
     */
    public function getYoutubeEmbedUrlAttribute()
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        $url = trim($this->youtube_url);

        // Jika hanya memasukkan ID (contoh: kXh8a_4h5q0)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return "https://www.youtube.com/embed/{$url}?enablejsapi=1&rel=0";
        }

        // Format youtu.be/ID
        if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}?enablejsapi=1&rel=0";
        }

        // Format youtube.com/watch?v=ID
        if (preg_match('/[?&]v=([a-zA-Z0-9_-]+)/', $url, $matches)) {
            return "https://www.youtube.com/embed/{$matches[1]}?enablejsapi=1&rel=0";
        }

        // Format embed langsung
        if (strpos($url, 'youtube.com/embed/') !== false) {
            return strpos($url, 'enablejsapi=1') === false 
                ? (strpos($url, '?') !== false ? "{$url}&enablejsapi=1" : "{$url}?enablejsapi=1")
                : $url;
        }

        return $url;
    }
}

