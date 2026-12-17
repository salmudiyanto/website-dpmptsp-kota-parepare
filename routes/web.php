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

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ServiceAppController;
use App\Http\Controllers\Admin\PermitStepController;
use App\Http\Controllers\Admin\PermitController;
use App\Http\Controllers\Admin\OpdController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\InvestmentFactorController;
use App\Http\Controllers\Admin\InvestmentProjectController;
use App\Http\Controllers\Admin\KeyMetricController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\ComplaintFollowUpController;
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

Route::get('/home', function () {
    return view('welcome');
})->name('home');

Route::get('/', function () {
    return view('portal.home');
})->name('portal');

Route::get('/tentang-kami', function () {
    $about = SiteSetting::getAboutData();
    return view('pages.tentang-kami', compact('about'));
})->name('tentang-kami');

Route::get('/layanan', function () {
    $aplikasi = ServiceApp::active()->get();
    return view('pages.layanan', compact('aplikasi'));
})->name('layanan');

Route::get('/alur-perizinan', function () {
    $alur = PermitStep::active()->get();
    return view('pages.alur-perizinan', compact('alur'));
})->name('alur-perizinan');

Route::get('/lacak-perizinan', [\App\Http\Controllers\LacakPerizinanController::class, 'index'])->name('lacak-perizinan');

Route::get('/cek-persyaratan', function () {
    $persyaratan = PermitType::active()->with('requirements', 'opd')->get();
    return view('pages.cek-persyaratan', compact('persyaratan'));
})->name('cek-persyaratan');

Route::get('/unduhan', function () {
    // Regulasi Daerah punya blok tersendiri di bawah daftar dokumen
    // Dokumen sekretariat (Renja, Renstra, LKPJ, dst.) punya blok sendiri dan tidak ikut daftar umum
    $unduhan = Download::active()->whereNotIn('kategori', array_merge(['Regulasi Daerah'], Download::KATEGORI_SEKRETARIAT))->get();
    $regulasi = Download::active()->where('kategori', 'Regulasi Daerah')->get();
    $perencanaan = Download::active()->whereIn('kategori', Download::KATEGORI_SEKRETARIAT)->get();
    return view('pages.unduhan', compact('unduhan', 'regulasi', 'perencanaan'));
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
    return view('pages.investasi', compact('peluang'));
})->name('investasi');

Route::get('/investasi/{slug}', function ($slug) {
    $proyek = InvestmentProject::where('slug', $slug)->first();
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
    $artikel = NewsArticle::published()->where('slug', $slug)->first();
    if (!$artikel) {
        abort(404, 'Artikel berita tidak ditemukan');
    }
    $artikel->increment('views_count');

    return view('pages.berita-detail', compact('artikel'));
})->name('berita.detail');

Route::get('/faq', function () {
    $faqs = Faq::active()->get();
    return view('pages.faq', compact('faqs'));
})->name('faq');

Route::get('/galeri', function () {
    $albums = Gallery::active()->withCount(['fotoMedia', 'videoMedia'])->paginate(12);
    return view('pages.galeri', compact('albums'));
})->name('galeri');

Route::get('/galeri/{slug}', function ($slug) {
    $album = Gallery::where('is_active', 1)->where('slug', $slug)->first();
    if (!$album) {
        abort(404, 'Album galeri tidak ditemukan');
    }

    $foto = $album->daftarFoto();
    $video = $album->videoUrut()->get();
    $lainnya = Gallery::active()->where('id', '!=', $album->id)->withCount(['fotoMedia', 'videoMedia'])->take(4)->get();

    return view('pages.galeri-detail', compact('album', 'foto', 'video', 'lainnya'));
})->name('galeri.detail');

Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('pengaduan');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('pengaduan.store');

Route::get('/kontak', function () {
    return redirect()->route('pengaduan');
})->name('kontak');

// ==========================================
// 2. PUBLIC REST API (Vue Components Dynamic)
// ==========================================

Route::get('/api/persyaratan', function () {
    $data = PermitType::active()->with('requirements', 'opd')->get();
    return response()->json($data);
});

Route::get('/api/peta-potensi', function () {
    $points = InvestmentProject::forMap()->get();
    return response()->json([
        // Pusat peta = koordinat kantor di Settings; null jika belum diisi
        'center' => SiteSetting::pusatPeta(),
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
// 4. ADMIN CMS MANAGEMENT (Protected by Auth & Role)
// ==========================================

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    // Redirect /admin to /admin/dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Dashboard: Dapat diakses seluruh peran
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==========================================
    // MENU ROLE: PENGADUAN & SUPERADMIN
    // ==========================================
    Route::middleware(['role:pengaduan'])->group(function () {
        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{complaint}/reply', [AdminComplaintController::class, 'reply'])->name('complaints.reply');
        Route::delete('/complaints/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');

        // Tindak lanjut pengaduan dari semua kanal (rute impor didahulukan sebelum resource)
        Route::get('/follow-ups/impor', [ComplaintFollowUpController::class, 'importForm'])->name('follow-ups.import');
        Route::post('/follow-ups/impor', [ComplaintFollowUpController::class, 'importStore'])->name('follow-ups.import.store');
        Route::get('/follow-ups/template', [ComplaintFollowUpController::class, 'template'])->name('follow-ups.template');
        Route::resource('follow-ups', ComplaintFollowUpController::class)->except(['show']);
    });

    // ==========================================
    // MENU ROLE: PERIZINAN & SUPERADMIN
    // ==========================================
    Route::middleware(['role:perizinan'])->group(function () {
        Route::resource('service-apps', ServiceAppController::class)->except(['show']);
        Route::resource('permit-steps', PermitStepController::class)->except(['show']);
        Route::resource('opds', OpdController::class)->except(['show']);
        Route::resource('permits', PermitController::class)->except(['show']);
    });

    // ==========================================
    // MENU ROLE: PERIZINAN, SEKRETARIAT & SUPERADMIN (Unduhan; datanya dibatasi per kelompok kategori)
    // ==========================================
    Route::middleware(['role:perizinan,sekretariat'])->group(function () {
        Route::resource('downloads', DownloadController::class)->except(['show']);
    });

    // ==========================================
    // MENU ROLE: PENANAMAN MODAL & SUPERADMIN
    // ==========================================
    Route::middleware(['role:penanaman_modal'])->group(function () {
        Route::resource('investment-factors', InvestmentFactorController::class)->except(['show']);
        Route::resource('investment-projects', InvestmentProjectController::class)->except(['show']);
    });

    // ==========================================
    // MENU ROLE: EDITOR & SUPERADMIN (Konten: Pengumuman, Berita, Galeri, FAQ)
    // ==========================================
    Route::middleware(['role:editor,perizinan'])->group(function () {
        Route::resource('announcements', AnnouncementController::class)->except(['show']);
        Route::post('/announcements/{announcement}/toggle', [AnnouncementController::class, 'toggle'])->name('announcements.toggle');
        Route::resource('faqs', FaqController::class)->except(['show']);
    });

    // ==========================================
    // MENU ROLE: EDITOR, SEKRETARIAT & SUPERADMIN (Berita & Galeri; sekretariat hanya milik sendiri)
    // ==========================================
    Route::middleware(['role:editor,sekretariat'])->group(function () {
        Route::resource('news', NewsController::class)->except(['show']);
        Route::post('/news/{news}/images', [\App\Http\Controllers\Admin\NewsImageController::class, 'store'])->name('news.images.store');
        Route::delete('/news/{news}/images/{image}', [\App\Http\Controllers\Admin\NewsImageController::class, 'destroy'])->name('news.images.destroy');
        Route::post('/news/{news}/images/{image}/pindah', [\App\Http\Controllers\Admin\NewsImageController::class, 'pindah'])->name('news.images.pindah');
        Route::resource('galleries', GalleryController::class)->except(['show']);
        Route::post('/galleries/{gallery}/foto', [\App\Http\Controllers\Admin\GalleryMediaController::class, 'storeFoto'])->name('galleries.foto.store');
        Route::post('/galleries/{gallery}/video', [\App\Http\Controllers\Admin\GalleryMediaController::class, 'storeVideo'])->name('galleries.video.store');
        Route::delete('/galleries/{gallery}/media/{media}', [\App\Http\Controllers\Admin\GalleryMediaController::class, 'destroy'])->name('galleries.media.destroy');
        Route::post('/galleries/{gallery}/media/{media}/pindah', [\App\Http\Controllers\Admin\GalleryMediaController::class, 'pindah'])->name('galleries.media.pindah');
    });

    // ==========================================
    // MENU KHUSUS: SUPERADMIN
    // ==========================================
    Route::middleware(['role:superadmin'])->group(function () {
        // Pengaturan Web & Jam Layanan
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Profil & Tentang Kami
        Route::get('/about', [AboutController::class, 'index'])->name('about.index');
        Route::put('/about', [AboutController::class, 'update'])->name('about.update');

        // Indikator Capaian
        Route::resource('key-metrics', KeyMetricController::class)->except(['show']);

        // Mitra
        Route::resource('partners', PartnerController::class)->except(['show']);

        // Manajemen Pengguna & Operator
        Route::resource('users', UserController::class)->except(['show']);
    });
});
