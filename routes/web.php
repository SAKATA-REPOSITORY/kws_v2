<?php

use App\Http\Controllers\Auth\SuperadminAuthController;
use App\Http\Controllers\GalleryPublicSubmissionController;
use App\Http\Controllers\IssueReportPublicSubmissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superadmin\AboutManagementController;
use App\Http\Controllers\Superadmin\CmsWebBuilderController;
use App\Http\Controllers\Superadmin\FaqManagementController;
use App\Http\Controllers\Superadmin\GalleryController;
use App\Http\Controllers\Superadmin\IssueReportManagementController;
use App\Http\Controllers\Superadmin\SilsilahManagementController;
use App\Http\Controllers\Superadmin\TestimonialManagementController;
use App\Http\Controllers\Superadmin\TrahManagementController;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\PublicVisit;
use App\Models\Testimonial;
use App\Support\SeoMeta;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

Route::get('/', function () {
    $homeFaqs = Schema::hasTable('faqs')
        ? Faq::where('is_published', true)->orderBy('order')->take(5)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'q' => $item->question,
                'a' => $item->answer,
            ];
        })
        : [];

    $testimonials = Schema::hasTable('testimonials')
        ? Testimonial::where('status', 'approved')->orderByDesc('is_featured')->orderByDesc('id')->take(6)->get()
        : [];

    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
        'homeFaqs' => $homeFaqs,
        'testimonials' => $testimonials,
    ]);
});

Route::get('/pernyataan-aksesibilitas', function () {
    return Inertia::render('AccessibilityStatement');
})->name('accessibility.statement');

Route::get('/sitemap.xml', function () {
    $entries = SeoMeta::publicSitemapEntries();

    $lines = [
        '<?xml version="1.0" encoding="UTF-8"?>',
        '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
    ];

    foreach ($entries as $entry) {
        $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $changefreq = htmlspecialchars($entry['changefreq'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $priority = htmlspecialchars($entry['priority'], ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $lines[] = '    <url>';
        $lines[] = "        <loc>{$loc}</loc>";
        $lines[] = "        <lastmod>{$lastmod}</lastmod>";
        $lines[] = "        <changefreq>{$changefreq}</changefreq>";
        $lines[] = "        <priority>{$priority}</priority>";
        $lines[] = '    </url>';
    }

    $lines[] = '</urlset>';

    return response(implode("\n", $lines)."\n", 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');

Route::get('/robots.txt', function () {
    $sitemapUrl = url('/sitemap.xml');

    $content = implode("\n", [
        'User-agent: *',
        'Allow: /',
        'Disallow: /superadmin/',
        'Disallow: /dashboard',
        'Disallow: /profile',
        'Disallow: /login',
        'Disallow: /register',
        'Disallow: /pendaftaran-kepala-keluarga',
        'Disallow: /forgot-password',
        'Disallow: /reset-password',
        'Disallow: /verify-email',
        'Disallow: /confirm-password',
        'Disallow: /api/',
        'Disallow: /error/',
        '',
        "Sitemap: {$sitemapUrl}",
        '',
    ]);

    return response($content, 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('robots');

Route::get('/laporkan-masalah', function () {
    return Inertia::render('AccessibilityReport');
})->name('accessibility.report');
Route::post('/laporkan-masalah', [IssueReportPublicSubmissionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('accessibility.report.store');

Route::get('/faq', function (Request $request) {
    $user = $request->user();
    $isSuperadmin = $user && ($user->isSuperadmin() || (is_object($user->role) ? $user->role->value === 'superadmin' : $user->role === 'superadmin'));

    $hasValidCmsToken = false;
    if ($isSuperadmin) {
        $sessionId = (string) $request->session()->getId();
        $appKey = (string) config('app.key');
        $expectedToken = substr(hash_hmac('sha256', "kws_cms_{$user->id}_{$sessionId}", $appKey), 0, 16);
        $hasValidCmsToken = $request->get('kws_sec') === $expectedToken;
    }

    $isCustomizer = $isSuperadmin && ($hasValidCmsToken || $request->get('live_customizer') === '1');

    $query = Faq::query()->orderBy('order')->orderBy('id');
    if (! $isCustomizer) {
        $query->where('is_published', true);
    }

    $dbFaqs = Schema::hasTable('faqs')
        ? $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'category' => $item->category,
                'q' => $item->question,
                'a' => $item->answer,
                'order' => $item->order,
                'is_published' => (bool) $item->is_published,
            ];
        })
        : [];

    return Inertia::render('Faq', [
        'dbFaqs' => $dbFaqs,
    ]);
})->name('faq');

Route::get('/tentang-kami', function () {
    return Inertia::render('About');
})->name('about');
Route::get('/about', function () {
    return redirect('/tentang-kami');
});

Route::get('/galeri', function () {
    $galleryItems = Schema::hasTable('gallery_items')
        ? GalleryItem::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhereNull('status');
        })
            ->orderByDesc('is_pinned')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get()
        : [];

    return Inertia::render('Gallery', [
        'galleryItems' => $galleryItems,
        'databaseItems' => $galleryItems,
    ]);
})->name('gallery');
Route::post('/galeri/titip', [GalleryPublicSubmissionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('gallery.public-submit');
Route::get('/gallery', function () {
    return redirect('/galeri');
});

Route::get('/kontak', function () {
    return redirect('/galeri');
})->name('contact');
Route::get('/contact', function () {
    return redirect('/galeri');
});

Route::get('/kebijakan-privasi', function () {
    return Inertia::render('PrivacyPolicy');
})->name('privacy.policy');
Route::get('/privacy-policy', function () {
    return redirect('/kebijakan-privasi');
});

Route::get('/ketentuan-layanan', function () {
    return Inertia::render('TermsOfService');
})->name('terms.service');
Route::get('/terms-of-service', function () {
    return redirect('/ketentuan-layanan');
});

// Error Page Preview / Testing Route
Route::get('/error/{status?}', function (?string $status = '404') {
    $code = in_array($status, ['403', '404', '419', '500', '503']) ? (int) $status : 404;

    return Inertia::render('Error', [
        'status' => $code,
    ]);
})->name('error.preview');

Route::get('/dashboard', [SuperadminAuthController::class, 'dashboard'])
    ->middleware(['auth', 'verified', 'superadmin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/sync-location', [ProfileController::class, 'syncLocation'])->name('profile.sync-location');
});

// Public Visitor Live Telemetry Ping (Per-Tab Tracking)
Route::match(['get', 'post'], '/api/visitor-ping', function (Request $request) {
    $data = $request->isJson() ? $request->json()->all() : $request->all();
    if (empty($data)) {
        $content = $request->getContent();
        if ($content) {
            $data = json_decode($content, true) ?: [];
        }
    }

    $rawPath = $data['path'] ?? $request->input('path', '/');
    $path = PublicVisit::normalizePath((string) $rawPath);
    if (str_starts_with($path, '/superadmin')) {
        return response()->json(['status' => 'ignored_admin_path']);
    }

    PublicVisit::recordFromRequest($request, $path, issueCookieIfMissing: false);

    $rawSessionId = $request->session()->getId();
    $rawTabId = $data['tab_id'] ?? $request->input('tab_id');
    $tabId = ! empty($rawTabId) ? substr(preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $rawTabId), 0, 64) : null;
    $baseId = $rawSessionId ?: md5($request->ip().$request->userAgent());
    $visitorId = ! empty($tabId) ? $tabId : $baseId;

    $device = PublicVisit::detectDevice($request);

    $pageName = match ($path) {
        '/' => 'Beranda Silsilah KWS',
        '/galeri', '/gallery' => 'Galeri Kenangan Sukapura',
        '/tentang-kami', '/about' => 'Tentang Kami',
        '/faq' => 'Tanya Jawab (FAQ)',
        '/kebijakan-privasi', '/privacy-policy' => 'Kebijakan Privasi',
        '/ketentuan-layanan', '/terms-of-service' => 'Ketentuan Layanan',
        '/laporkan-masalah' => 'Laporkan Masalah',
        '/pernyataan-aksesibilitas' => 'Pernyataan Aksesibilitas',
        default => 'Halaman: '.substr($path, 0, 80),
    };

    $visitors = Cache::get('kws_public_active_visitors', []);
    if (! is_array($visitors)) {
        $visitors = [];
    }

    // Prune stale visitors older than 3 minutes to prevent cache growth
    $now = now()->timestamp;
    $visitors = array_filter($visitors, fn ($v) => is_array($v) && ($v['last_seen'] ?? 0) >= ($now - 180));

    // Remove legacy generic entry if tabId is provided
    if ($tabId) {
        unset($visitors[$baseId], $visitors[$baseId.'_'.$tabId]);
    }

    $visitors[$visitorId] = [
        'id' => $visitorId,
        'path' => $path,
        'page_name' => $pageName,
        'device' => $device,
        'last_seen' => $now,
    ];

    // Cap at 500 active tabs to prevent memory exhaustion
    if (count($visitors) > 500) {
        $visitors = array_slice($visitors, -500, null, true);
    }

    Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));

    return response()->json(['status' => 'recorded', 'online' => count($visitors)]);
})->middleware('throttle:60,1')->name('visitor.ping');

// Public Visitor Leave (Tab closed)
Route::match(['get', 'post'], '/api/visitor-leave', function (Request $request) {
    $data = $request->isJson() ? $request->json()->all() : $request->all();
    if (empty($data)) {
        $content = $request->getContent();
        if ($content) {
            $data = json_decode($content, true) ?: [];
        }
    }

    $rawSessionId = $request->session()->getId();
    $rawTabId = $data['tab_id'] ?? $request->input('tab_id');
    $tabId = ! empty($rawTabId) ? substr(preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) $rawTabId), 0, 64) : null;
    $baseId = $rawSessionId ?: md5($request->ip().$request->userAgent());
    $visitorId = ! empty($tabId) ? $tabId : $baseId;

    $visitors = Cache::get('kws_public_active_visitors', []);
    if (is_array($visitors)) {
        if (isset($visitors[$visitorId])) {
            unset($visitors[$visitorId]);
        }
        if ($tabId && isset($visitors[$baseId.'_'.$tabId])) {
            unset($visitors[$baseId.'_'.$tabId]);
        }
        Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));
    }

    return response()->json(['status' => 'left']);
})->middleware('throttle:60,1')->name('visitor.leave');

// Superadmin Portal Routes
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/login', [SuperadminAuthController::class, 'create'])->name('login');
    Route::post('/login', [SuperadminAuthController::class, 'store'])->name('login.store');

    Route::middleware('superadmin')->group(function () {
        // 1. Dashboard & Analisis Website
        Route::get('/dashboard', [SuperadminAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/live-metrics', [SuperadminAuthController::class, 'liveMetrics'])->name('live.metrics');
        Route::post('/logout', [SuperadminAuthController::class, 'destroy'])->name('logout');

        // 2. CMS Web Builder (WordPress-like Live Web Content Customizer)
        Route::get('/cms', [CmsWebBuilderController::class, 'index'])->name('cms.index');
        Route::put('/cms', [CmsWebBuilderController::class, 'update'])->name('cms.update');
        Route::post('/cms/upload-media', [CmsWebBuilderController::class, 'uploadMedia'])->name('cms.uploadMedia');

        // 3. Silsilah & Pohon Keluarga
        Route::get('/silsilah', [SilsilahManagementController::class, 'index'])->name('silsilah.index');
        Route::post('/silsilah', [SilsilahManagementController::class, 'store'])->name('silsilah.store');
        Route::put('/silsilah/{node}', [SilsilahManagementController::class, 'update'])->name('silsilah.update');
        Route::delete('/silsilah/{node}', [SilsilahManagementController::class, 'destroy'])->name('silsilah.destroy');

        // 4. Daftar Trah Wargi
        Route::get('/trah', [TrahManagementController::class, 'index'])->name('trah.index');
        Route::post('/trah', [TrahManagementController::class, 'store'])->name('trah.store');
        Route::put('/trah/{branch}', [TrahManagementController::class, 'update'])->name('trah.update');
        Route::delete('/trah/{branch}', [TrahManagementController::class, 'destroy'])->name('trah.destroy');

        // 5. Galeri Kenangan
        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::post('/gallery/reorder', [GalleryController::class, 'reorder'])->name('gallery.reorder');
        Route::match(['put', 'post'], '/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::patch('/gallery/{gallery}/status', [GalleryController::class, 'updateStatus'])->name('gallery.update-status');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::patch('/gallery/{gallery}/toggle-featured', [GalleryController::class, 'toggleFeatured'])->name('gallery.toggle-featured');
        Route::patch('/gallery/{gallery}/toggle-pin', [GalleryController::class, 'togglePin'])->name('gallery.toggle-pin');

        // 6. Ulasan Testimoni
        Route::get('/testimonials', [TestimonialManagementController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials', [TestimonialManagementController::class, 'store'])->name('testimonials.store');
        Route::put('/testimonials/{testimonial}', [TestimonialManagementController::class, 'update'])->name('testimonials.update');
        Route::patch('/testimonials/{testimonial}/status', [TestimonialManagementController::class, 'updateStatus'])->name('testimonials.update-status');
        Route::delete('/testimonials/{testimonial}', [TestimonialManagementController::class, 'destroy'])->name('testimonials.destroy');

        // 7. Tanya Jawab (FAQ)
        Route::get('/faq', [FaqManagementController::class, 'index'])->name('faq.index');
        Route::post('/faq', [FaqManagementController::class, 'store'])->name('faq.store');
        Route::post('/faq/reorder', [FaqManagementController::class, 'reorder'])->name('faq.reorder');
        Route::put('/faq/{faq}', [FaqManagementController::class, 'update'])->name('faq.update');
        Route::delete('/faq/{faq}', [FaqManagementController::class, 'destroy'])->name('faq.destroy');

        // 8. Tentang Kami
        Route::get('/about', [AboutManagementController::class, 'index'])->name('about.index');
        Route::put('/about', [AboutManagementController::class, 'update'])->name('about.update');

        // 9. Log Aktivitas & Masalah
        Route::get('/reports', [IssueReportManagementController::class, 'index'])->name('reports.index');
        Route::put('/reports/{report}', [IssueReportManagementController::class, 'update'])->name('reports.update');
        Route::delete('/reports/{report}', [IssueReportManagementController::class, 'destroy'])->name('reports.destroy');
    });
});

require __DIR__.'/auth.php';
