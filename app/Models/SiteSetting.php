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

