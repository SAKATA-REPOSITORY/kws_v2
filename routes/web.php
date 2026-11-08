<?php

use App\Http\Controllers\Auth\SuperadminAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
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
    return Inertia::render('Gallery');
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

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public Visitor Live Telemetry Ping
Route::match(['get', 'post'], '/api/visitor-ping', function (\Illuminate\Http\Request $request) {
    if ($request->user()?->isSuperadmin()) {
        return response()->json(['status' => 'ignored_superadmin']);
    }

    $rawPath = $request->input('path', '/');
    $path = $rawPath === '/' ? '/' : '/'.ltrim((string) $rawPath, '/');
    if (str_starts_with($path, '/superadmin')) {
        return response()->json(['status' => 'ignored_admin_path']);
    }

    $sessionId = $request->session()->getId();
    $visitorId = $sessionId ?: md5($request->ip().$request->userAgent());

    $ua = strtolower((string) $request->userAgent());
    $device = 'desktop';
    if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
        $device = 'tablet';
    } elseif (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
        $device = 'mobile';
    }

    $pageName = match ($path) {
        '/' => 'Beranda Silsilah KWS',
        '/galeri' => 'Galeri Kenangan Sukapura',
        '/tentang-kami' => 'Tentang Kami',
        '/faq' => 'Tanya Jawab (FAQ)',
        '/kebijakan-privasi' => 'Kebijakan Privasi',
        '/ketentuan-layanan' => 'Ketentuan Layanan',
        '/laporkan-masalah' => 'Laporkan Masalah',
        '/pernyataan-aksesibilitas' => 'Pernyataan Aksesibilitas',
        default => 'Halaman: '.$path,
    };

    $visitors = \Illuminate\Support\Facades\Cache::get('kws_public_active_visitors', []);
    $visitors[$visitorId] = [
        'id' => $visitorId,
        'path' => $path,
        'page_name' => $pageName,
        'device' => $device,
        'last_seen' => now()->timestamp,
    ];

    \Illuminate\Support\Facades\Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));

    return response()->json(['status' => 'recorded', 'online' => count($visitors)]);
})->name('visitor.ping');

// Superadmin Portal Routes
Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/login', [SuperadminAuthController::class, 'create'])->name('login');
    Route::post('/login', [SuperadminAuthController::class, 'store'])->name('login.store');

    Route::middleware('superadmin')->group(function () {
        Route::get('/dashboard', [SuperadminAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/live-metrics', [SuperadminAuthController::class, 'liveMetrics'])->name('live.metrics');
        Route::post('/logout', [SuperadminAuthController::class, 'destroy'])->name('logout');
    });
});

require __DIR__.'/auth.php';
