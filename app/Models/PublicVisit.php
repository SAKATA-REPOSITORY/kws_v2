<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PublicVisit extends Model
{
    public const COOKIE_NAME = 'kws_vid';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'visit_date',
        'visitor_hash',
        'first_path',
        'last_path',
        'device',
        'hits_count',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hits_count' => 'integer',
        ];
    }

    /**
     * Normalize request path cleanly for tracking checks.
     */
    public static function normalizePath(?string $rawPath): string
    {
        $path = trim((string) ($rawPath ?? '/'));
        $path = explode('?', $path)[0] ?: '/';
        $normalized = $path === '/' ? '/' : '/'.ltrim($path, '/');

        return substr($normalized, 0, 120);
    }

    /**
     * Detect visitor device category from user agent.
     */
    public static function detectDevice(Request $request): string
    {
        $ua = strtolower((string) $request->userAgent());
        if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * Determine whether the path/request should be excluded from public visitor counts.
     */
    public static function shouldIgnoreRequest(Request $request, string $path): bool
    {
        if ($request->boolean('live_customizer')) {
            return true;
        }

        $purpose = strtolower((string) ($request->header('Purpose') ?? $request->header('Sec-Purpose') ?? $request->header('X-Moz') ?? ''));
        if (str_contains($purpose, 'prefetch')) {
            return true;
        }

        $ua = (string) $request->userAgent();
        if ($ua !== '' && preg_match('/googlebot|bingbot|slurp|duckduckbot|baiduspider|yandexbot|ahrefsbot|semrushbot/i', $ua)) {
            return true;
        }

        $excludedPrefixes = [
            '/superadmin',
            '/api',
            '/sanctum',
            '/dashboard',
            '/profile',
            '/login',
            '/register',
            '/forgot-password',
            '/reset-password',
            '/verify-email',
            '/confirm-password',
            '/up',
            '/build',
            '/uploads',
            '/storage',
            '/favicon',
            '/sitemap.xml',
            '/robots.txt',
        ];

        foreach ($excludedPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Record a persistent daily public visit without duplicating rapid heartbeats or page refreshes.
     */
    public static function recordFromRequest(Request $request, ?string $pathOverride = null, bool $issueCookieIfMissing = false): void
    {
        try {
            $path = self::normalizePath($pathOverride ?? $request->path());
            if (self::shouldIgnoreRequest($request, $path)) {
                return;
            }

            if (! Schema::hasTable('public_visits')) {
                return;
            }

            $visitorId = (string) $request->cookie(self::COOKIE_NAME, '');
            if ($visitorId !== '') {
                $keySource = 'vid:'.$visitorId;
            } elseif ($issueCookieIfMissing) {
                $visitorId = (string) Str::uuid();
                Cookie::queue(Cookie::make(self::COOKIE_NAME, $visitorId, 60 * 24 * 365));
                $keySource = 'vid:'.$visitorId;
            } else {
                $ip = (string) ($request->ip() ?? '0.0.0.0');
                $ua = substr((string) $request->userAgent(), 0, 200);
                $keySource = 'ipua:'.$ip.'|'.$ua;
            }

            $today = now()->toDateString();
            $visitorHash = hash('sha256', $keySource);
            $cacheKey = "kws_visit_seen_{$today}_{$visitorHash}";

            if (Cache::get($cacheKey) === $path) {
                return;
            }

            $visit = self::query()->firstOrCreate(
                [
                    'visit_date' => $today,
                    'visitor_hash' => $visitorHash,
                ],
                [
                    'first_path' => $path,
                    'last_path' => $path,
                    'device' => self::detectDevice($request),
                    'hits_count' => 1,
                ]
            );

            if (! $visit->wasRecentlyCreated) {
                $visit->forceFill([
                    'last_path' => $path,
                    'hits_count' => $visit->hits_count + 1,
                ])->save();
            }

            Cache::put($cacheKey, $path, now()->addMinutes(30));
        } catch (\Throwable) {
            // Never disrupt user requests on telemetry failures
        }
    }

    /**
     * Return persistent visitor counts safely.
     *
     * @return array{total_visitors: int, today_visitors: int}
     */
    public static function summaryCounts(): array
    {
        if (! Schema::hasTable('public_visits')) {
            return [
                'total_visitors' => 0,
                'today_visitors' => 0,
            ];
        }

        return [
            'total_visitors' => self::query()->count(),
            'today_visitors' => self::query()->whereDate('visit_date', now()->toDateString())->count(),
        ];
    }
}
