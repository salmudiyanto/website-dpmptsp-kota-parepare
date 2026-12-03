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
     * Ambil setting bertipe JSON sebagai array. Nilai kosong/tidak valid menjadi array kosong.
     *
     * @param string $key
     * @return array
     */
    public static function getArray($key)
    {
        $value = static::get($key, []);
        return is_array($value) ? $value : [];
    }

    /**
     * Tautan tel: dari nomor telepon kantor di Settings. Null jika belum diisi.
     *
     * @return string|null
     */
    public static function teleponLink()
    {
        $nomor = preg_replace('/[^\d+]+/', '', (string) static::get('instansi_telepon', ''));
        return $nomor !== '' ? 'tel:' . $nomor : null;
    }

    /**
     * Koordinat kantor dari Settings (instansi_koordinat). Null jika belum diisi atau tidak valid.
     *
     * @return array|null ['lat' => float, 'lng' => float]
     */
    public static function koordinatKantor()
    {
        $koordinat = static::getArray('instansi_koordinat');
        $lat = isset($koordinat['lat']) ? trim((string) $koordinat['lat']) : '';
        $lng = isset($koordinat['lng']) ? trim((string) $koordinat['lng']) : '';
        if (!is_numeric($lat) || !is_numeric($lng)) {
            return null;
        }
        $lat = (float) $lat;
        $lng = (float) $lng;
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return null;
        }
        return ['lat' => $lat, 'lng' => $lng];
    }

    /**
     * Titik kantor untuk Peta Potensi, dari koordinat dan nama instansi di Settings.
     * Null jika koordinat belum diisi.
     *
     * @return array|null
     */
    public static function titikKantor()
    {
        $koordinat = static::koordinatKantor();
        if (!$koordinat) {
            return null;
        }
        $nama = static::get('instansi_nama') ?: static::get('instansi_nama_lengkap');
        return [
            'id' => 'kantor-dpmptsp',
            'nama' => $nama ? 'Kantor ' . $nama : 'Kantor Pelayanan',
            'sektor' => 'Pusat Pelayanan Terpadu',
            'lat' => $koordinat['lat'],
            'lng' => $koordinat['lng'],
            'nilai' => 'Fasilitas Publik',
            'warna' => '#6366F1',
        ];
    }

    /**
     * Pusat Peta Potensi: koordinat kantor dari Settings. Null jika belum diisi
     * (komponen peta lalu memakai titik pertama yang tersedia).
     *
     * @return array|null [lat, lng]
     */
    public static function pusatPeta()
    {
        $koordinat = static::koordinatKantor();
        return $koordinat ? [$koordinat['lat'], $koordinat['lng']] : null;
    }

    /**
     * Kategori mutu pelayanan dari nilai IKM (skala 100), sesuai PermenPAN-RB No. 14 Tahun 2017.
     * Null jika nilai kosong atau di luar rentang.
     *
     * @param mixed $nilai
     * @return string|null
     */
    public static function kategoriIkm($nilai)
    {
        $nilai = str_replace(',', '.', trim((string) $nilai));
        if (!is_numeric($nilai)) {
            return null;
        }
        $nilai = (float) $nilai;
        if ($nilai > 100 || $nilai < 25) {
            return null;
        }
        if ($nilai >= 88.31) {
            return 'Sangat Baik (Kategori A)';
        }
        if ($nilai >= 76.61) {
            return 'Baik (Kategori B)';
        }
        if ($nilai >= 65) {
            return 'Kurang Baik (Kategori C)';
        }
        return 'Tidak Baik (Kategori D)';
    }

    /**
     * Data 'Tentang Kami' dari database saja. Bagian yang belum diisi bernilai array kosong.
     *
     * @return array
     */
    public static function getAboutData()
    {
        return [
            'latar_belakang' => static::getArray('about_latar_belakang'),
            'dasar_hukum' => static::getArray('about_dasar_hukum'),
            'visi_misi' => static::getArray('about_visi_misi'),
            'tupoksi' => static::getArray('about_tugas_fungsi'),
            'struktur' => static::getArray('about_struktur'),
            'fasilitas' => static::getArray('about_fasilitas'),
            'integritas' => static::getArray('about_integritas'),
        ];
    }
}

