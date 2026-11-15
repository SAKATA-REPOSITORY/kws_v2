<?php

namespace App\Http\Middleware;

use App\Models\GalleryItem;
use App\Models\IssueReport;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Services\AdminSessionManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $cmsToken = null;
        $adminSession = null;
        if ($user && ($user->isSuperadmin() || (is_object($user->role) ? $user->role->value === 'superadmin' : $user->role === 'superadmin'))) {
            $sessionId = (string) $request->session()->getId();
            $appKey = (string) config('app.key');
            $cmsToken = substr(hash_hmac('sha256', "kws_cms_{$user->id}_{$sessionId}", $appKey), 0, 16);

            $adminSession = [
                'expiresAt' => (int) $request->session()->get('admin_session_expires_at'),
                'remainingSeconds' => AdminSessionManager::getRemainingSeconds($request),
                'lifetimeSeconds' => AdminSessionManager::SESSION_LIFETIME_SECONDS,
            ];
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'cmsPreviewToken' => $cmsToken,
                'adminSession' => $adminSession,
            ],
            'siteSettings' => Schema::hasTable('site_settings') ? SiteSetting::allKeyed() : [],
            'cmsCounts' => [
                'pendingGallery' => Schema::hasTable('gallery_items') ? GalleryItem::where('status', 'pending')->count() : 0,
                'pendingTestimonials' => Schema::hasTable('testimonials') ? Testimonial::where('status', 'pending')->count() : 0,
                'openIssues' => Schema::hasTable('issue_reports') ? IssueReport::where('status', 'baru')->count() : 0,
            ],
        ];
    }
}
