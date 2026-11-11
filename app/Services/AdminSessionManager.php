<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AdminSessionManager
{
    /**
     * Durasi maksimal sesi otentikasi admin (1 jam = 3600 detik).
     */
    public const SESSION_LIFETIME_SECONDS = 3600;

    /**
     * Memulai sesi superadmin yang baru terotentikasi.
     */
    public static function startSession(Request $request, User $user): void
    {
        $now = now();
        $expiresAt = $now->copy()->addSeconds(self::SESSION_LIFETIME_SECONDS);
        $sessionId = (string) $request->session()->getId();

        $request->session()->put('admin_logged_in_at', $now->timestamp);
        $request->session()->put('admin_session_expires_at', $expiresAt->timestamp);
        $request->session()->put('admin_session_user_id', $user->id);

        // Menyimpan data sesi aktif ke sistem Cache (kompatibel penuh dengan Redis/Database/File)
        Cache::put("admin_active_session:{$sessionId}", [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'logged_in_at' => $now->toIso8601String(),
            'expires_at' => $expiresAt->toIso8601String(),
        ], $expiresAt);
    }

    /**
     * Memeriksa apakah sesi superadmin telah melampaui batas 1 jam sejak login.
     */
    public static function isExpired(Request $request): bool
    {
        $expiresAt = $request->session()->get('admin_session_expires_at');

        if (! $expiresAt) {
            return false;
        }

        return now()->timestamp >= (int) $expiresAt;
    }

    /**
     * Mendapatkan sisa detik sebelum sesi 1 jam berakhir.
     */
    public static function getRemainingSeconds(Request $request): int
    {
        $expiresAt = (int) $request->session()->get('admin_session_expires_at');

        if (! $expiresAt) {
            return self::SESSION_LIFETIME_SECONDS;
        }

        return max(0, $expiresAt - now()->timestamp);
    }

    /**
     * Mengakhiri sesi superadmin dan membersihkan seluruh token dan cache terkait.
     */
    public static function terminateSession(Request $request): void
    {
        $sessionId = (string) $request->session()->getId();
        Cache::forget("admin_active_session:{$sessionId}");

        Auth::guard('web')->logout();

        $request->session()->forget([
            'admin_logged_in_at',
            'admin_session_expires_at',
            'admin_session_user_id',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
