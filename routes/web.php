<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\ServiceApp;
use App\Models\PermitStep;
use App\Models\PermitType;
use App\Models\Download;
use App\Models\KeyMetric;
use App\Models\InvestmentFactor;
use App\Models\InvestmentProject;
use App\Models\Gallery;
use App\Models\NewsArticle;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\NewsletterSubscriber;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ServiceAppController;
use App\Http\Controllers\Admin\PermitStepController;
use App\Http\Controllers\Admin\PermitController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\InvestmentFactorController;
use App\Http\Controllers\Admin\InvestmentProjectController;
use App\Http\Controllers\Admin\KeyMetricController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\ComplaintController;

/*
|--------------------------------------------------------------------------
| Web Routes (Arsitektur Hybrid: Landing Page + Detail + CMS Admin)
|--------------------------------------------------------------------------
| Seluruh rute kompatibel PHP 7.3 runtime XAMPP.
*/

// ==========================================
// 1. PUBLIC PORTAL ROUTES (SSR & Eloquent)
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/tentang-kami', function () {
    $about = SiteSetting::getAboutData();
    return view('pages.tentang-kami', compact('about'));
})->name('tentang-kami');

Route::get('/layanan', function () {
    $aplikasi = ServiceApp::active()->get();
    if ($aplikasi->isEmpty()) {
        $aplikasi = config('landing.layanan_aplikasi');
    }
    return view('pages.layanan', compact('aplikasi'));
})->name('layanan');

Route::get('/alur-perizinan', function () {
    $alur = PermitStep::active()->get();
    if ($alur->isEmpty()) {
        $alur = config('landing.alur_perizinan');
    }
    return view('pages.alur-perizinan', compact('alur'));
})->name('alur-perizinan');

Route::get('/cek-persyaratan', function () {
    $persyaratan = PermitType::active()->with('requirements')->get();
    if ($persyaratan->isEmpty()) {
        $persyaratan = config('landing.persyaratan');
    }
    return view('pages.cek-persyaratan', compact('persyaratan'));
})->name('cek-persyaratan');

Route::get('/unduhan', function () {
    $unduhan = Download::active()->get();
    if ($unduhan->isEmpty()) {
        $unduhan = config('landing.unduhan');
    }
    return view('pages.unduhan', compact('unduhan'));
})->name('unduhan');

Route::get('/unduhan/{id}/download', function ($id) {
    $doc = Download::find($id);
    if ($doc) {
        $doc->increment('unduh_count');
        if (!empty($doc->file_path) && $doc->file_path !== '#') {
            if (strpos($doc->file_path, 'http') === 0) {
                return redirect($doc->file_path);
            }
            if (file_exists(public_path($doc->file_path))) {
                return response()->download(public_path($doc->file_path));
            }
        }
    }
    return redirect()->route('unduhan')->with('success', 'Mengunduh berkas...');
})->name('unduhan.download');

Route::get('/investasi', function () {
    $peluang = InvestmentProject::active()->get();
    if ($peluang->isEmpty()) {
        $peluang = config('landing.peluang_investasi');
    }
    return view('pages.investasi', compact('peluang'));
})->name('investasi');

Route::get('/investasi/{slug}', function ($slug) {
    $proyek = InvestmentProject::where('slug', $slug)->first();
    if (!$proyek) {
        $peluang = config('landing.peluang_investasi');
        foreach ($peluang as $p) {
            if ($p['slug'] === $slug) {
                $proyek = $p;
                break;
            }
        }
    }
    if (!$proyek) {
        abort(404, 'Proyek investasi tidak ditemukan');
    }
    return view('pages.investasi-detail', compact('proyek'));
})->name('investasi.detail');

Route::get('/berita', function () {
    $articles = NewsArticle::published()->paginate(9);
    return view('pages.berita', compact('articles'));
})->name('berita');

Route::get('/berita/{slug}', function ($slug) {
    $artikel = NewsArticle::where('slug', $slug)->first();
    if ($artikel) {
        $artikel->increment('views_count');
    } else {
        $featured = config('landing.berita.featured');
        $items = config('landing.berita.items');
        if ($featured['slug'] === $slug) {
            $artikel = $featured;
        } else {
            foreach ($items as $item) {
                if ($item['slug'] === $slug) {
                    $artikel = $item;
                    break;
                }
            }
        }
    }

    if (!$artikel) {
        abort(404, 'Artikel berita tidak ditemukan');
    }

    return view('pages.berita-detail', compact('artikel'));
})->name('berita.detail');

Route::get('/faq', function () {
    $faqs = Faq::active()->get();
    if ($faqs->isEmpty()) {
        $faqs = config('landing.faq');
    }
    return view('pages.faq', compact('faqs'));
})->name('faq');

Route::get('/galeri', function () {
    $galeri = Gallery::active()->get();
    if ($galeri->isEmpty()) {
        $galeri = config('landing.galeri');
    }
    return view('pages.galeri', compact('galeri'));
})->name('galeri');

Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('pengaduan');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('pengaduan.store');

Route::get('/kontak', function () {
    return redirect()->route('pengaduan');
})->name('kontak');

// Newsletter subscription endpoint
Route::post('/newsletter/subscribe', function (Request $request) {
    $validated = $request->validate([
        'email' => 'required|email|max:120',
    ]);

    NewsletterSubscriber::firstOrCreate(
        ['email' => $validated['email']],
        ['subscribed_at' => now(), 'is_active' => true]
    );

    if ($request->wantsJson()) {
        return response()->json(['success' => true, 'message' => 'Terima kasih telah mendaftar buletin informasi DPMPTSP Kota Parepare!']);
    }

    return back()->with('success', 'Terima kasih telah mendaftar buletin informasi DPMPTSP Kota Parepare!');
})->name('newsletter.subscribe');

// ==========================================
// 2. PUBLIC REST API (Vue Components Dynamic)
// ==========================================

Route::get('/api/persyaratan', function () {
    $data = PermitType::active()->with('requirements')->get();
    return response()->json($data);
});

Route::get('/api/peta-potensi', function () {
    $points = InvestmentProject::forMap()->get();
    return response()->json([
        'center' => [-4.0104, 119.6251],
        'zoom' => 13,
        'titik' => $points,
    ]);
});

// ==========================================
// 3. ADMIN AUTHENTICATION (Native Sessions)
// ==========================================

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// ==========================================
// 4. ADMIN CMS MANAGEMENT (Protected by Auth)
// ==========================================

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    // Redirect /admin to /admin/dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengaturan Web
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Modul Profil & Tentang Kami
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');

    // Modul Layanan & Perizinan
    Route::resource('service-apps', ServiceAppController::class)->except(['show']);
    Route::resource('permit-steps', PermitStepController::class)->except(['show']);
    Route::resource('permits', PermitController::class)->except(['show']);
    Route::resource('downloads', DownloadController::class)->except(['show']);

    // Modul Investasi & Kinerja
    Route::resource('investment-factors', InvestmentFactorController::class)->except(['show']);
    Route::resource('investment-projects', InvestmentProjectController::class)->except(['show']);
    Route::resource('key-metrics', KeyMetricController::class)->except(['show']);

    // Modul Media & Informasi
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class)->except(['show']);
    Route::resource('faqs', FaqController::class)->except(['show']);
    Route::resource('partners', PartnerController::class)->except(['show']);

    // Modul Pengguna Operator
    Route::resource('users', UserController::class)->except(['show']);

    // Modul Pengaduan & Aspirasi Masyarakat
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{complaint}/reply', [AdminComplaintController::class, 'reply'])->name('complaints.reply');
    Route::delete('/complaints/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');

    // Modul Pengumuman Layanan (Modal Popup Beranda)
    Route::resource('announcements', AnnouncementController::class)->except(['show']);
    Route::post('/announcements/{announcement}/toggle', [AnnouncementController::class, 'toggle'])->name('announcements.toggle');

    // Modul Pelanggan Buletin
    Route::get('/subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
    Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
});
