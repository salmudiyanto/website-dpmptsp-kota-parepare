<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsArticle;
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
    public function index()
    {
        $stats = [
            'total_berita' => NewsArticle::count(),
            'total_unduhan' => Download::count(),
            'total_unduh_count' => Download::sum('unduh_count'),
            'total_proyek' => InvestmentProject::count(),
            'total_aplikasi' => ServiceApp::count(),
            'total_izin' => PermitType::count(),
            'total_subscribers' => NewsletterSubscriber::count(),
        ];

        $recentNews = NewsArticle::orderBy('created_at', 'desc')->take(5)->get();
        $topDownloads = Download::orderBy('unduh_count', 'desc')->take(5)->get();
        $latestSubscribers = NewsletterSubscriber::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'topDownloads', 'latestSubscribers'));
    }
}

