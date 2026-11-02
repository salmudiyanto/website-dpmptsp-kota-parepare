<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Jaybizzle\CrawlerDetect\CrawlerDetect;

class VisitorLog extends Model
{
    use HasFactory;

    protected $table = 'visitor_logs';

    protected $fillable = [
        'ip_address',
        'visited_at',
        'user_agent',
        'hits',
    ];

    protected $dates = [
        'visited_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Catat kunjungan pengunjung asli (abaikan bot/crawler).
     *
     * @param \Illuminate\Http\Request $request
     * @return bool
     */
    public static function recordVisit($request)
    {
        // 1. Abaikan jika request berasal dari bot/crawler mesin pencari/scraper
        if (class_exists(CrawlerDetect::class)) {
            $crawlerDetect = new CrawlerDetect;
            if ($crawlerDetect->isCrawler($request->userAgent())) {
                return false;
            }
        }

        $ip = $request->ip() ?: '127.0.0.1';
        $today = now()->toDateString();

        // 2. Cek apakah IP ini sudah berkunjung hari ini
        $log = static::where('ip_address', $ip)
            ->where('visited_at', $today)
            ->first();

        if ($log) {
            // Sudah berkunjung hari ini, cukup tambahkan jumlah page hits
            $log->increment('hits');
            return false;
        }

        // 3. Pengunjung unik baru hari ini
        try {
            static::create([
                'ip_address' => $ip,
                'visited_at' => $today,
                'user_agent' => substr($request->userAgent() ?: '', 0, 500),
                'hits' => 1,
            ]);

            // Reset cache statistik agar counter terbarui
            Cache::forget('site_visitor_stats');
            return true;
        } catch (\Throwable $e) {
            // Tangani jika terjadi race condition duplicate key
            return false;
        }
    }

    /**
     * Dapatkan ringkasan statistik pengunjung untuk ditampilkan di footer.
     * Menggunakan cache ringan (60 detik) untuk menghemat query database.
     *
     * @return array
     */
    public static function getStats()
    {
        return Cache::remember('site_visitor_stats', 60, function () {
            $today = now()->toDateString();
            $currentMonth = now()->month;
            $currentYear = now()->year;

            $hariIni = static::where('visited_at', $today)->count();
            $bulanIni = static::whereMonth('visited_at', $currentMonth)
                ->whereYear('visited_at', $currentYear)
                ->count();
            $total = static::count();

            return [
                'hari_ini' => $hariIni,
                'bulan_ini' => $bulanIni,
                'total' => $total,
            ];
        });
    }
}

