<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class FileSecurityValidator
{
    /**
     * Forbidden payload signatures for anti-php2shell and anti-node2shell inspection.
     *
     * @var array<int, string>
     */
    protected const FORBIDDEN_SIGNATURES = [
        // PHP tags & execution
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
        'create_function(',
        'call_user_func(',
        'preg_replace("/.*/e"',

        // Obfuscation / decoding functions commonly used in web shells
        'base64_decode(',
        'gzinflate(',
        'gzuncompress(',
        'str_rot13(',
        'hex2bin(',

        // Node.js execution signatures
        'child_process',
        'process.binding',
        'require("child_process")',
        'require(\'child_process\')',
        'import "child_process"',
        'import \'child_process\'',
        'spawn(',
        'execfile(',
    ];

    /**
     * Dangerous extension regex pattern (blocks web shells, scripts, and double extensions).
     */
    protected const DANGEROUS_EXTENSIONS_PATTERN = '/\.(php[0-9]*|phtml|phar|inc|sh|bash|py|pl|cgi|exe|bat|cmd|dll|jsp|asp|aspx|config|env|htaccess|htpasswd|js|mjs|cjs|node)(\.|$)/i';

    /**
     * Validate an uploaded image with strict anti-shell, anti-traversal, and binary validation.
     *
     * @param  array<int, string>  $allowedExtensions
     * @return array{valid: bool, message: string, extension: string}
     */
    public static function validateUploadedImage(
        UploadedFile $file,
        array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp']
    ): array {
        return self::inspectFile($file, $allowedExtensions, true);
    }

    /**
     * Validate any uploaded media file (images, videos, svg) with strict anti-shell checks.
     *
     * @param  array<int, string>  $allowedExtensions
     * @return array{valid: bool, message: string, extension: string}
     */
    public static function validateUploadedMedia(
        UploadedFile $file,
        array $allowedExtensions = ['mp4', 'webm', 'ogg', 'mov', 'jpg', 'jpeg', 'png', 'webp', 'svg', 'gif']
    ): array {
        return self::inspectFile($file, $allowedExtensions, false);
    }

    /**
     * Perform exhaustive security inspection of an uploaded file.
     *
     * @param  array<int, string>  $allowedExtensions
     * @return array{valid: bool, message: string, extension: string}
     */
    protected static function inspectFile(
        UploadedFile $file,
        array $allowedExtensions,
        bool $mustBeImage
    ): array {
        if (! $file->isValid()) {
            return [
                'valid' => false,
                'message' => 'Berkas unggahan tidak valid atau terdeteksi korup saat proses transfer.',
                'extension' => '',
            ];
        }

        $originalName = strtolower($file->getClientOriginalName());

        // 1. Anti-NullByte & Path Traversal Injection Check
        if (
            preg_match('/[\x00-\x1f\x7f]/', $originalName) ||
            str_contains($originalName, '%00') ||
            str_contains($originalName, '..') ||
            str_contains($originalName, '/') ||
            str_contains($originalName, '\\')
        ) {
            return [
                'valid' => false,
                'message' => 'Nama berkas mengandung karakter terlarang (null byte / path traversal injection).',
                'extension' => '',
            ];
        }

        // 2. Anti-WebShell Double Extension Check (.php.jpg, .phtml.png, etc.)
        if (preg_match(self::DANGEROUS_EXTENSIONS_PATTERN, $originalName)) {
            return [
                'valid' => false,
                'message' => 'Berkas ditolak: Terdeteksi ekstensi ganda atau berkas berisiko tinggi (anti php2shell / web shell protection).',
                'extension' => '',
            ];
        }

        // 3. Strict Allowed Extension & MIME Match
        $clientExt = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
        $guessedExt = strtolower((string) $file->guessExtension());
        $normalizedClientExt = match ($clientExt) {
            'jpeg' => 'jpg',
            default => $clientExt,
        };
        $normalizedGuessedExt = match ($guessedExt) {
            'jpeg' => 'jpg',
            'qt', 'moov', 'qtvr' => 'mov',
            default => $guessedExt,
        };

        if (! in_array($normalizedClientExt, $allowedExtensions, true) || ! in_array($normalizedGuessedExt, $allowedExtensions, true)) {
            return [
                'valid' => false,
                'message' => 'Format berkas tidak diizinkan. Hanya ekstensi resmi yang diperbolehkan sistem.',
                'extension' => '',
            ];
        }

        $extension = $normalizedClientExt;

        // 4. Deep Inspection of File Header and Buffer (Anti php2shell & node2shell)
        $realPath = $file->getRealPath();
        if (! $realPath || ! file_exists($realPath)) {
            return [
                'valid' => false,
                'message' => 'Gagal membaca berkas sementara untuk inspeksi keamanan.',
                'extension' => '',
            ];
        }

        $fileSize = (int) @filesize($realPath);
        $headSample = '';
        $tailSample = '';
        $handle = @fopen($realPath, 'rb');
        if ($handle !== false) {
            $headSample = (string) @fread($handle, 16384);
            if ($fileSize > 16384) {
                @fseek($handle, max(0, $fileSize - 8192));
                $tailSample = (string) @fread($handle, 8192);
            }
            @fclose($handle);
        }
        $scanBuffer = strtolower($headSample.' '.$tailSample);

        foreach (self::FORBIDDEN_SIGNATURES as $sig) {
            if (str_contains($scanBuffer, $sig)) {
                return [
                    'valid' => false,
                    'message' => 'Berkas ditolak: Terdeteksi muatan berbahaya atau tanda eksekusi kode (web shell payload / command injection).',
                    'extension' => '',
                ];
            }
        }

        // 5. Special XML & XSS Audit for SVG Media
        if ($extension === 'svg') {
            $fullSvg = strtolower((string) @file_get_contents($realPath));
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
                    return [
                        'valid' => false,
                        'message' => 'Berkas SVG mengandung elemen skrip aktif atau entitas berbahaya (anti-XSS).',
                        'extension' => '',
                    ];
                }
            }
        }

        // 6. Image Dimension & Binary Structure Verification for Raster Images
        if ($mustBeImage || in_array($extension, ['jpg', 'png', 'webp', 'gif'], true)) {
            $imageInfo = @getimagesize($realPath);
            if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
                return [
                    'valid' => false,
                    'message' => 'Struktur binary gambar tidak valid atau korup (bukan gambar raster murni).',
                    'extension' => '',
                ];
            }
        }

        return [
            'valid' => true,
            'message' => 'Berkas aman dan terverifikasi.',
            'extension' => $extension,
        ];
    }

    /**
     * Ensure anti-execution shield files (.htaccess & index.html) exist in target upload directories.
     */
    public static function ensureShieldFiles(string ...$directories): void
    {
        $htaccessContent = "# Anti-Execution Shield (Anti php2shell & node2shell)\n"
            ."<FilesMatch \"(?i)\\.(php[0-9]*|phtml|phar|inc|cgi|pl|py|sh|bash|exe|bat|cmd|dll|jsp|asp|aspx|config|env|htaccess|htpasswd|js|mjs|cjs|node)$\">\n"
            ."    Require all denied\n"
            ."    Order Deny,Allow\n"
            ."    Deny from all\n"
            ."</FilesMatch>\n"
            ."<IfModule mod_php.c>\n    php_flag engine off\n</IfModule>\n"
            ."<IfModule mod_php7.c>\n    php_flag engine off\n</IfModule>\n"
            ."<IfModule mod_php8.c>\n    php_flag engine off\n</IfModule>\n"
            ."Options -Indexes -ExecCGI\n"
            ."RemoveHandler .php .phtml .phar .inc .cgi .pl .py .sh\n";

        $indexHtmlContent = "<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory listing is forbidden.</body></html>\n";

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }

            $ht = rtrim($dir, '/\\').'/.htaccess';
            @file_put_contents($ht, $htaccessContent);

            $idx = rtrim($dir, '/\\').'/index.html';
            @file_put_contents($idx, $indexHtmlContent);
        }
    }
}
