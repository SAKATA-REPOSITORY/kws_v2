<?php

namespace App\Http\Middleware;

use App\Services\AdminSessionManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperadmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('superadmin.login');
        }

        if (! $user->isSuperadmin()) {
            abort(Response::HTTP_FORBIDDEN, 'Akses ditolak. Anda tidak memiliki izin Superadmin.');
        }

        // Verifikasi kedaluwarsa sesi absolut (maksimal 1 jam sejak login)
        if (AdminSessionManager::isExpired($request)) {
            AdminSessionManager::terminateSession($request);

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Sesi Superadmin telah berakhir otomatis (batas waktu 1 jam). Silakan login kembali.',
                    'session_expired' => true,
                    'redirect' => route('superadmin.login'),
                ], Response::HTTP_UNAUTHORIZED);
            }

            return redirect()->route('superadmin.login')
                ->with('status', 'Sesi Superadmin Anda telah berakhir secara otomatis (batas waktu 1 jam telah tercapai). Silakan masuk kembali.')
                ->with('session_expired', true);
        }

        // Inisialisasi sesi jika belum memiliki penanda batas waktu
        if (! $request->session()->has('admin_session_expires_at')) {
            AdminSessionManager::startSession($request, $user);
        }

        return $next($request);
    }
}
