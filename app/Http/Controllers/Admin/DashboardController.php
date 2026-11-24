<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
use Illuminate\Http\Request;
use App\Models\Download;
use App\Models\InvestmentProject;
use App\Models\ServiceApp;
use App\Models\NewsletterSubscriber;
use App\Models\PermitType;

class DashboardController extends Controller
{
    /**
     * Display the CMS Admin Dashboard.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            // Ringkasan dibatasi sesuai role (sekretariat: berita miliknya dan dokumen sekretariat)
            'total_berita' => NewsArticle::dapatDilihatOleh($user)->count(),
            'total_unduhan' => Download::dapatDilihatOleh($user)->count(),
            'total_unduh_count' => Download::dapatDilihatOleh($user)->sum('unduh_count'),
            'total_proyek' => InvestmentProject::count(),
            'total_aplikasi' => ServiceApp::count(),
            'total_izin' => PermitType::count(),
            'total_subscribers' => NewsletterSubscriber::count(),
        ];

        $recentNews = NewsArticle::dapatDilihatOleh($user)->orderBy('created_at', 'desc')->take(5)->get();
        $topDownloads = Download::dapatDilihatOleh($user)->orderBy('unduh_count', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'topDownloads'));
    }
}

