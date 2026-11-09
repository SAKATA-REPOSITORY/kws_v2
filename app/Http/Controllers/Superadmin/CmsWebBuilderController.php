<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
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
                default => 'general',
            };

            $type = is_array($value) ? 'json' : (is_numeric($value) ? 'number' : 'text');

            SiteSetting::set($key, $value, $group, $type);
        }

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
     * Upload a media file (video or image) for the website builder.
     */
    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:mp4,webm,ogg,mov,jpg,jpeg,png,webp,svg,gif', 'max:51200'],
        ]);

        $file = $request->file('file');
        $targetDir = public_path('uploads/cms');
        if (! file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'bin';
        $safeName = time().'_'.bin2hex(random_bytes(4)).'.'.$extension;
        $file->move($targetDir, $safeName);

        $url = '/uploads/cms/'.$safeName;

        return response()->json([
            'success' => true,
            'url' => $url,
            'filename' => $safeName,
            'message' => 'Berkas media berhasil diunggah!',
        ]);
    }
}
