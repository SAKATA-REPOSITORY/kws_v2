<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\AdminActivityLog;
use App\Services\AdminActivityLogger;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form and admin activity logs.
     */
    public function edit(Request $request): Response
    {
        $currentIp = $request->ip();
        $publicIp = AdminActivityLogger::getPublicIp($currentIp);
        $currentGeo = AdminActivityLogger::resolveLocation($currentIp);

        $logs = AdminActivityLog::latest()
            ->take(100)
            ->get()
            ->map(fn (AdminActivityLog $log) => [
                'id' => $log->id,
                'admin_name' => $log->admin_name,
                'admin_email' => $log->admin_email,
                'action' => $log->action,
                'description' => $log->description,
                'ip_address' => $log->ip_address,
                'public_ip' => $log->public_ip,
                'location' => $log->location,
                'city' => $log->city,
                'region' => $log->region,
                'country' => $log->country,
                'isp' => $log->isp,
                'latitude' => $log->latitude,
                'longitude' => $log->longitude,
                'accuracy' => $log->accuracy,
                'browser' => $log->browser,
                'os' => $log->os,
                'device' => $log->device,
                'user_agent' => $log->user_agent,
                'status' => $log->status,
                'created_at' => $log->created_at?->format('d M Y, H:i:s') ?? '-',
                'time_ago' => $log->created_at?->diffForHumans() ?? '-',
            ]);

        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
            'activityLogs' => $logs,
            'currentIp' => $currentIp,
            'currentPublicIp' => $publicIp,
            'currentLocation' => $currentGeo['location'],
            'currentCity' => $currentGeo['city'],
            'currentIsp' => $currentGeo['isp'] ?? null,
            'currentAccuracy' => $currentGeo['accuracy'] ?? '90% (Triangulasi Jaringan ISP)',
            'currentLatitude' => $currentGeo['latitude'] ?? null,
            'currentLongitude' => $currentGeo['longitude'] ?? null,
        ]);
    }

    /**
     * Sinkronkan koordinat GPS presisi tinggi dari perangkat admin.
     */
    public function syncLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'accuracy' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'region' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();
        if ($user) {
            $publicIp = AdminActivityLogger::getPublicIp($request->ip());
            $validated['public_ip'] = $publicIp;

            AdminActivityLogger::updateLatestGpsLocation($user, $validated);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Koordinat GPS akurat berhasil disinkronkan.',
            'data' => $validated,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        AdminActivityLogger::log(
            action: 'Pembaruan Profil',
            description: "Superadmin memperbarui informasi profil akun (Nama: {$request->user()->name}, Email: {$request->user()->email}).",
            request: $request,
            user: $request->user(),
            status: 'success'
        );

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        AdminActivityLogger::log(
            action: 'Hapus Akun',
            description: "Akun Superadmin ({$user->name} / {$user->email}) dihapus dari sistem.",
            request: $request,
            user: $user,
            status: 'danger'
        );

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
