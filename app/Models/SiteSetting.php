<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'label',
    ];

    /**
     * Get a setting value by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        if ($setting->type === 'json') {
            $decoded = json_decode($setting->value, true);
            return $decoded !== null ? $decoded : $setting->value;
        }

        return $setting->value;
    }

    /**
     * Nomor WhatsApp pelayanan dari Settings admin, dalam format internasional (62xxx).
     * Mengembalikan null jika belum diisi.
     *
     * @return string|null
     */
    public static function whatsappNumber()
    {
        $nomor = preg_replace('/\D+/', '', (string) static::get('instansi_whatsapp', ''));
        if ($nomor === '') {
            return null;
        }
        if (strpos($nomor, '0') === 0) {
            return '62' . substr($nomor, 1);
        }
        if (strpos($nomor, '62') !== 0) {
            return '62' . $nomor;
        }
        return $nomor;
    }

    /**
     * Tautan wa.me ke nomor WhatsApp pelayanan (dengan teks pesan opsional).
     * Mengembalikan null jika nomor belum diisi, sehingga tombol WA bisa disembunyikan.
     *
     * @param string|null $teks
     * @return string|null
     */
    public static function whatsappLink($teks = null)
    {
        $nomor = static::whatsappNumber();
        if (!$nomor) {
            return null;
        }
        $url = 'https://wa.me/' . $nomor;
        if ($teks !== null && $teks !== '') {
            $url .= '?text=' . rawurlencode($teks);
        }
        return $url;
    }

    /**
     * Jika $url adalah tautan wa.me, ganti nomornya dengan nomor dari Settings
     * (teks pesan dipertahankan). URL lain dikembalikan apa adanya.
     * Mengembalikan null jika tautan WA tetapi nomor Settings masih kosong.
     *
     * @param string|null $url
     * @return string|null
     */
    public static function resolveWhatsappUrl($url)
    {
        if (!is_string($url) || !preg_match('#^https?://wa\.me/#i', $url)) {
            return $url;
        }
        $teks = null;
        $query = parse_url($url, PHP_URL_QUERY);
        if ($query) {
            parse_str($query, $params);
            $teks = isset($params['text']) ? $params['text'] : null;
        }
        return static::whatsappLink($teks);
    }

    /**
     * Get all settings grouped or by specific group.
     *
     * @param string $group
     * @return array
     */
    public static function getByGroup($group)
    {
        $items = static::where('group', $group)->get();
        $result = [];
        foreach ($items as $item) {
            if ($item->type === 'json') {
                $decoded = json_decode($item->value, true);
                $result[$item->key] = $decoded !== null ? $decoded : $item->value;
            } else {
                $result[$item->key] = $item->value;
            }
        }
        return $result;
    }

    /**
     * Get consolidated data for 'Tentang Kami' with config fallback.
     *
     * @return array
     */
    public static function getAboutData()
    {
        $config = config('about') ?: [];

        $dbLatarBelakang = static::get('about_latar_belakang');
        $dbDasarHukum = static::get('about_dasar_hukum');
        $dbVisiMisi = static::get('about_visi_misi');
        $dbTupoksi = static::get('about_tugas_fungsi');
        $dbStruktur = static::get('about_struktur');
        $dbFasilitas = static::get('about_fasilitas');
        $dbIntegritas = static::get('about_integritas');

        return [
            'latar_belakang' => $dbLatarBelakang ?: ($config['latar_belakang'] ?? []),
            'dasar_hukum' => $dbDasarHukum ?: ($config['dasar_hukum'] ?? []),
            'visi_misi' => $dbVisiMisi ?: ($config['visi_misi'] ?? []),
            'tupoksi' => $dbTupoksi ?: ($config['tupoksi'] ?? []),
            'struktur' => $dbStruktur ?: ($config['struktur'] ?? []),
            'fasilitas' => $dbFasilitas ?: ($config['fasilitas'] ?? []),
            'integritas' => $dbIntegritas ?: ($config['integritas'] ?? []),
        ];
    }
}

