<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisitor
{
    /**
     * Handle an incoming request.
     *
     * Note: Per-tab visitor tracking is cleanly managed by client telemetry
     * via /api/visitor-ping and /api/visitor-leave to prevent multi-tab collisions.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Record public visitor activity in cache.
     */
    protected function recordVisitor(Request $request): void
    {
        try {
            $sessionId = $request->session()->getId();
            $ip = $request->ip();
            $visitorId = $sessionId ?: md5($ip.$request->userAgent());

            $ua = strtolower((string) $request->userAgent());
            $device = 'desktop';
            if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
                $device = 'tablet';
            } elseif (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
                $device = 'mobile';
            }

            $rawPath = $request->path();
            $path = $rawPath === '/' ? '/' : '/'.ltrim($rawPath, '/');

            // Skip superadmin paths completely
            if (str_starts_with($path, '/superadmin')) {
                return;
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
            $now = now()->timestamp;

            $visitors[$visitorId] = [
                'id' => $visitorId,
                'path' => $path,
                'page_name' => $pageName,
                'device' => $device,
                'last_seen' => $now,
            ];

            Cache::put('kws_public_active_visitors', $visitors, now()->addMinutes(5));
        } catch (\Throwable) {
            // Silently ignore caching issues
        }
    }
}
