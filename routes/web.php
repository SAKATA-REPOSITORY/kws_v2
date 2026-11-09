<?php

use App\Http\Controllers\Auth\SuperadminAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superadmin\GalleryController;
use App\Models\GalleryItem;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/pernyataan-aksesibilitas', function () {
    return Inertia::render('AccessibilityStatement');
})->name('accessibility.statement');

Route::get('/laporkan-masalah', function () {
    return Inertia::render('AccessibilityReport');
})->name('accessibility.report');

Route::get('/faq', function () {
    return Inertia::render('Faq');
})->name('faq');

Route::get('/tentang-kami', function () {
    return Inertia::render('About');
})->name('about');
Route::get('/about', function () {
    return redirect('/tentang-kami');
});

Route::get('/galeri', function () {
    return Inertia::render('Gallery', [
        'databaseItems' => Schema::hasTable('gallery_items') ? GalleryItem::all() : [],
    ]);
})->name('gallery');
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

Route::get('/dashboard', [SuperadminAuthController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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
    $path = $rawPath === '/' ? '/' : '/'.ltrim((string) $rawPath, '/');
    if (str_starts_with($path, '/superadmin')) {
        return response()->json(['status' => 'ignored_admin_path']);
    }

    $rawSessionId = $request->session()->getId();
    $tabId = $data['tab_id'] ?? $request->input('tab_id');
    $baseId = $rawSessionId ?: md5($request->ip().$request->userAgent());
    $visitorId = ! empty($tabId) ? (string) $tabId : $baseId;

    $ua = strtolower((string) $request->userAgent());
    $device = 'desktop';
    if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
        $device = 'tablet';
    } elseif (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
        $device = 'mobile';
    }

    $pageName = match ($path) {
        '/' => 'Beranda Silsilah KWS',
        '/galeri', '/gallery' => 'Galeri Kenangan Sukapura',
        '/tentang-kami', '/about' => 'Tentang Kami',
        '/faq' => 'Tanya Jawab (FAQ)',
        '/kebijakan-privasi', '/privacy-policy' => 'Kebijakan Privasi',
        '/ketentuan-layanan', '/terms-of-service' => 'Ketentuan Layanan',
        '/laporkan-masalah' => 'Laporkan Masalah',
        '/pernyataan-aksesibilitas' => 'Pernyataan Aksesibilitas',
        default => 'Halaman: '.$path,
    };

    $visitors = Cache::get('kws_public_active_visitors', []);

    // Hapus entri generik sementara tanpa tabId atau format lama jika ada
    if ($tabId) {
        unset($visitors[$baseId], $visitors[$baseId.'_'.$tabId]);
    }

    $visitors[$visitorId] = [
        'id' => $visitorId,
        'path' => $path,
        'page_name' => $pageName,
        'device' => $device,
        'last_seen' => now()->timestamp,
    ];

    Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));

    return response()->json(['status' => 'recorded', 'online' => count($visitors)]);
})->name('visitor.ping');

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
    $tabId = $data['tab_id'] ?? $request->input('tab_id');
    $baseId = $rawSessionId ?: md5($request->ip().$request->userAgent());
    $visitorId = ! empty($tabId) ? (string) $tabId : $baseId;

    $visitors = Cache::get('kws_public_active_visitors', []);

    if (isset($visitors[$visitorId])) {
        unset($visitors[$visitorId]);
    }
    if ($tabId && isset($visitors[$baseId.'_'.$tabId])) {
        unset($visitors[$baseId.'_'.$tabId]);
    }

    Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));

    return response()->json(['status' => 'left']);
})->name('visitor.leave');

// Superadmin Portal Routes
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/login', [SuperadminAuthController::class, 'create'])->name('login');
    Route::post('/login', [SuperadminAuthController::class, 'store'])->name('login.store');

    Route::middleware('superadmin')->group(function () {
        Route::get('/dashboard', [SuperadminAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/live-metrics', [SuperadminAuthController::class, 'liveMetrics'])->name('live.metrics');
        Route::post('/logout', [SuperadminAuthController::class, 'destroy'])->name('logout');

        // Gallery Management Routes for Superadmin
        Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::put('/gallery/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
        Route::patch('/gallery/{gallery}/toggle-featured', [GalleryController::class, 'toggleFeatured'])->name('gallery.toggle-featured');
    });
});

require __DIR__.'/auth.php';
