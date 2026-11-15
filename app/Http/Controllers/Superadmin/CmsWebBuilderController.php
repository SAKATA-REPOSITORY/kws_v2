<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\AdminActivityLogger;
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
            'file' => ['required', 'file', 'mimes:mp4,webm,ogg,mov,jpg,jpeg,png,webp,svg,gif', 'max:51200'],
        ]);

        $file = $request->file('file');
        if (! $file || ! $file->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'Unggahan berkas tidak valid atau rusak.',
            ], 422);
        }

        $originalName = strtolower($file->getClientOriginalName());

        // 1. Anti-NullByte & Path Traversal Injection Check
        if (preg_match('/[\x00-\x1f\x7f]/', $originalName) || str_contains($originalName, '%00') || str_contains($originalName, '..')) {
            return response()->json([
                'success' => false,
                'message' => 'Nama berkas mengandung karakter terlarang (null byte / path traversal).',
            ], 422);
        }

        // 2. Anti-WebShell Double Extension Check (.php.jpg, .phar.png, etc.)
        $dangerousExtPattern = '/\.(php[0-9]*|phtml|phar|inc|sh|bash|py|pl|cgi|exe|bat|cmd|dll|jsp|asp|aspx|config|env|htaccess|htpasswd)(\.|$)/i';
        if (preg_match($dangerousExtPattern, $originalName)) {
            return response()->json([
                'success' => false,
                'message' => 'Berkas mencurigakan terdeteksi (potensi serangan php2shell / web shell).',
            ], 422);
        }

        // 3. Strict Allowed Extension & MIME Whitelist
        $allowedExtensions = ['mp4', 'webm', 'ogg', 'mov', 'jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'];
        $clientExt = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
        $guessedExt = strtolower((string) $file->guessExtension());

        if (! in_array($clientExt, $allowedExtensions, true) || ! in_array($guessedExt, $allowedExtensions, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Ekstensi berkas tidak diizinkan. Hanya format media resmi yang diperbolehkan.',
            ], 422);
        }

        $extension = match ($clientExt) {
            'jpeg' => 'jpg',
            default => $clientExt,
        };

        // 4. Deep Inspection of File Header and Buffer (Anti php2shell & node2shell)
        $realPath = $file->getRealPath();
        $fileContent = (string) @file_get_contents($realPath);
        $headSample = substr($fileContent, 0, 8192);
        $tailSample = strlen($fileContent) > 8192 ? substr($fileContent, -4096) : '';
        $scanBuffer = strtolower($headSample.' '.$tailSample);

        $forbiddenSignatures = [
            '<?php',
            '<?=',
            '<script language="php"',
            'eval(',
            'system(',
            'shell_exec(',
            'passthru(',
            'proc_open(',
            'popen(',
            'assert(',
            'child_process',
            'process.binding',
            'require("child_process")',
            'require(\'child_process\')',
            'base64_decode(',
            'gzinflate(',
            'gzuncompress(',
            'str_rot13(',
        ];

        foreach ($forbiddenSignatures as $sig) {
            if (str_contains($scanBuffer, $sig)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Berkas ditolak: Terdeteksi muatan berbahaya atau tanda eksekusi kode (web shell payload).',
                ], 422);
            }
        }

        // 5. Special XML & XSS Audit for SVG Media
        if ($extension === 'svg') {
            $fullSvg = strtolower((string) file_get_contents($realPath));
            $svgBadPatterns = [
                '<script',
                'javascript:',
                'onload',
                'onerror',
                'onclick',
                'onmouseover',
                '<!entity',
                '<!doctype',
                'data:text/html',
                '<foreignobject',
                'xlink:href="javascript:',
                'href="javascript:',
            ];
            foreach ($svgBadPatterns as $badPattern) {
                if (str_contains($fullSvg, $badPattern)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Berkas SVG mengandung elemen skrip aktif atau entitas berbahaya.',
                    ], 422);
                }
            }
        }

        // 6. Image Dimension & Structure Verification
        if (in_array($extension, ['jpg', 'png', 'webp', 'gif'], true)) {
            $imageInfo = @getimagesize($realPath);
            if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Berkas gambar tidak valid atau korup.',
                ], 422);
            }
        }

        // 7. Ensure Safe Directory & Provision Shield Files
        $targetDir = public_path('uploads/cms');
        $parentDir = public_path('uploads');
        if (! file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $htaccessContent = "# Anti-Execution Shield\n"
            ."<FilesMatch \"(?i)\\.(php|phtml|php3|php4|php5|php7|phps|phar|inc|cgi|pl|py|sh|bash|exe|bat|cmd|dll|jsp|asp|aspx|config)$\">\n"
            ."    Require all denied\n"
            ."</FilesMatch>\n"
            ."<IfModule mod_php.c>\n    php_flag engine off\n</IfModule>\n"
            ."<IfModule mod_php7.c>\n    php_flag engine off\n</IfModule>\n"
            ."<IfModule mod_php8.c>\n    php_flag engine off\n</IfModule>\n"
            ."Options -Indexes -ExecCGI\n";

        foreach ([$targetDir, $parentDir] as $dir) {
            $ht = $dir.'/.htaccess';
            if (! file_exists($ht)) {
                @file_put_contents($ht, $htaccessContent);
            }
            $idx = $dir.'/index.html';
            if (! file_exists($idx)) {
                @file_put_contents($idx, "<!DOCTYPE html><html><head><title>403</title></head><body>Forbidden</body></html>\n");
            }
        }

        // 8. Generate Completely Randomized Safe Filename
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
