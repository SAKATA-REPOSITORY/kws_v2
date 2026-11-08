<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SuperadminLoginRequest;
use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class SuperadminAuthController extends Controller
{
    /**
     * Display the dedicated Superadmin login view.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()?->isSuperadmin()) {
            return redirect()->route('superadmin.dashboard');
        }

        return Inertia::render('Auth/SuperadminLogin', [
            'status' => session('status'),
            'defaultCredentials' => [
                'email' => 'superadmin@kws.id',
                'password' => 'PasswordKWS1920!',
            ],
        ]);
    }

    /**
     * Handle an incoming Superadmin authentication request.
     */
    public function store(SuperadminLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('superadmin.dashboard', absolute: false));
    }

    /**
     * Display the main Superadmin Dashboard.
     */
    public function dashboard(): Response
    {
        $stats = [
            'total_users' => User::count(),
            'superadmins' => User::where('role', UserRole::Superadmin)->count(),
            'admins' => User::where('role', UserRole::Admin)->count(),
            'total_galleries' => GalleryItem::count(),
            'laravel_version' => Application::VERSION,
            'php_version' => PHP_VERSION,
        ];

        $users = User::latest()
            ->take(10)
            ->get(['id', 'name', 'email', 'role', 'created_at', 'email_verified_at'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->value,
                'role_label' => $user->role->label(),
                'role_badge' => $user->role->badgeClasses(),
                'created_at' => $user->created_at?->translatedFormat('d M Y, H:i') ?? '-',
                'is_verified' => ! is_null($user->email_verified_at),
            ]);

        $galleryItems = GalleryItem::orderByDesc('is_featured')
            ->orderByDesc('id')
            ->get();

        return Inertia::render('Superadmin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $users,
            'galleryItems' => $galleryItems,
        ]);
    }

    /**
     * Get live monitoring metrics for Superadmin (tracks active public website visitors).
     */
    public function liveMetrics(): JsonResponse
    {
        $now = now()->timestamp;
        $timeout = 20; // Window aktif 20 detik

        $visitors = Cache::get('kws_public_active_visitors', []);

        $activeVisitors = [];
        $desktop = 0;
        $mobile = 0;
        $tablet = 0;
        $pageCounts = [];

        // Deduplicate visitors by base client/session ID to guarantee 1 client = 1 online count
        foreach ($visitors as $id => $v) {
            $lastSeen = (int) ($v['last_seen'] ?? 0);
            if (($now - $lastSeen) <= $timeout) {
                $path = $v['path'] ?? '/';
                // Hindari konsol superadmin agar yang terpantau murni pengunjung web
                if (! str_starts_with($path, '/superadmin')) {
                    // Extract base client ID (strip any legacy _tab_ suffix)
                    $baseClientId = explode('_tab_', (string) $id)[0];

                    if (! isset($activeVisitors[$baseClientId])) {
                        $activeVisitors[$baseClientId] = $v;

                        $device = $v['device'] ?? 'desktop';
                        if ($device === 'mobile') {
                            $mobile++;
                        } elseif ($device === 'tablet') {
                            $tablet++;
                        } else {
                            $desktop++;
                        }

                        $pageName = $v['page_name'] ?? $path;
                        if (! isset($pageCounts[$path])) {
                            $pageCounts[$path] = [
                                'path' => $path,
                                'name' => $pageName,
                                'count' => 0,
                            ];
                        }
                        $pageCounts[$path]['count']++;
                    }
                }
            }
        }

        Cache::put('kws_public_active_visitors', $activeVisitors, now()->addMinutes(5));

        $totalOnline = count($activeVisitors);

        $activePages = [];
        foreach ($pageCounts as $item) {
            $percentage = $totalOnline > 0 ? (int) round(($item['count'] / $totalOnline) * 100) : 0;
            $activePages[] = [
                'path' => $item['path'],
                'name' => $item['name'],
                'count' => $item['count'],
                'percentage' => $percentage,
            ];
        }

        usort($activePages, fn ($a, $b) => $b['count'] <=> $a['count']);

        return response()->json([
            'online_users' => $totalOnline,
            'desktop' => $desktop,
            'mobile' => $mobile,
            'tablet' => $tablet,
            'active_pages' => $activePages,
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Destroy an authenticated Superadmin session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('superadmin.login')
            ->with('status', 'Sesi Superadmin telah berhasil diakhiri dengan aman.');
    }
}
