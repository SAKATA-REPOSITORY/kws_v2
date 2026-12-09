<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AdminActivityLogger;
use App\Services\FileSecurityValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CmsWebBuilderController extends Controller
{
    /**
     * Display the Web Builder / CMS Content Management screen.
     */
    public function index(): Response
    {
        $settings = SiteSetting::allKeyed();

        return Inertia::render('Superadmin/Cms/Index', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update dynamic website builder settings.
     */
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($data['settings'] as $key => $value) {
            $group = match (true) {
                str_starts_with($key, 'hero_') => 'hero',
                str_starts_with($key, 'intro_') => 'intro',
                str_starts_with($key, 'tree_') => 'tree',
                str_starts_with($key, 'faq_') => 'faq',
                str_starts_with($key, 'dalem_') => 'dalem',
                str_starts_with($key, 'quote_') => 'quote',
                str_starts_with($key, 'stat_') => 'stats',
                str_starts_with($key, 'contact_') => 'contact',
                str_starts_with($key, 'social_') => 'social',
                str_starts_with($key, 'footer_') => 'footer',
                str_starts_with($key, 'about_') => 'about',
                str_starts_with($key, 'gallery_') => 'gallery',
                str_starts_with($key, 'privacy_') => 'privacy',
                str_starts_with($key, 'terms_') => 'terms',
                default => 'general',
            };

            $type = is_array($value) ? 'json' : (is_numeric($value) ? 'number' : 'text');

            SiteSetting::set($key, $value, $group, $type);
        }

        AdminActivityLogger::log(
            action: 'Pembaruan Konten CMS',
            description: 'Superadmin memperbarui konfigurasi teks dan tata letak halaman situs publik melalui Web Builder.',
            request: $request,
            user: $request->user(),
            status: 'success'
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Konfigurasi Web Builder berhasil diperbarui dan langsung aktif di situs publik!',
                'settings' => SiteSetting::allKeyed(),
            ]);
        }

        return back()->with('success', 'Konfigurasi Web Builder berhasil diperbarui dan diterapkan ke situs publik!');
    }

    /**
     * Upload a media file (video or image) for the website builder with strict anti-shell security.
     */
    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:mp4,webm,ogg,mov,qt,jpg,jpeg,png,webp,svg,gif', 'max:102400'],
        ]);

        $file = $request->file('file');
        if (! $file || ! $file->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Unggahan berkas tidak valid atau rusak.',
            ], 422);
        }

        // Exhaustive Security Inspection (Anti php2shell, node2shell, null byte, double extension & xss)
        $securityCheck = FileSecurityValidator::validateUploadedMedia($file);
        if (! $securityCheck['valid']) {
            return response()->json([
                'success' => false,
                'message' => $securityCheck['message'],
            ], 422);
        }

        $extension = $securityCheck['extension'];

        // Ensure Safe Directory & Provision Active Shield Files
        $targetDir = public_path('uploads/cms');
        $parentDir = public_path('uploads');
        FileSecurityValidator::ensureShieldFiles($targetDir, $parentDir);

        // Generate Completely Randomized Safe Filename
        $safeName = 'kws_media_'.time().'_'.bin2hex(random_bytes(8)).'.'.$extension;
        $file->move($targetDir, $safeName);
        @chmod($targetDir.'/'.$safeName, 0644);

        $url = '/uploads/cms/'.$safeName;

        return response()->json([
            'success' => true,
            'url' => $url,
            'filename' => $safeName,
            'message' => 'Berkas media berhasil diunggah dengan proteksi penuh!',
        ]);
    }
}
