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
