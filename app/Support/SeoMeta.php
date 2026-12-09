<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoMeta
{
    /**
     * Resolve per-route SEO, Open Graph, and Twitter Card metadata for raw SSR responses.
     *
     * @return array{
     *     siteName: string,
     *     title: string,
     *     description: string,
     *     canonicalUrl: string,
     *     imageUrl: string,
     *     imageAlt: string,
     *     imageType: string,
     *     imageWidth: int,
     *     imageHeight: int,
     *     type: string,
     *     locale: string,
     *     robots: string
     * }
     */
    public static function resolveForRequest(Request $request): array
    {
        $settings = Schema::hasTable('site_settings') ? SiteSetting::allKeyed() : [];

        $siteName = self::cleanText($settings['site_name'] ?? null, 'Kumpulan Wargi Sukapura (KWS)');
        $path = '/'.ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $routeConfig = match ($path) {
            '/' => [
                'title' => $siteName.' - Sejarah & Silsilah Sukapura',
                'description' => self::cleanText(
                    $settings['hero_description'] ?? null,
                    'Dokumentasi digital sejarah Sukapura dan silsilah keturunan Rundayan Dalem Wirawangsa (Bupati Sukapura I) yang dihimpun oleh Kumpulan Wargi Sukapura sejak 1920.',
                ),
            ],
            '/tentang-kami', '/about' => [
                'title' => 'Tentang Kami & Kepengurusan - KWS',
                'description' => self::cleanText(
                    $settings['about_hero_desc'] ?? null,
                    'Profil resmi Kumpulan Wargi Sukapura (KWS), struktur kepengurusan Puser, Pusat, dan Korwil sesuai AD/ART Pasal 9, serta kronik sejarah Sukapura sejak 1632 M.',
                ),
            ],
            '/galeri', '/gallery' => [
                'title' => 'Galeri Kenangan Sukapura - KWS',
                'description' => self::cleanText(
                    $settings['gallery_description'] ?? null,
                    'Khazanah arsip foto leluhur, naskah piagam, situs karuhun, serta dokumentasi silaturahmi akbar keluarga besar Wargi Sukapura lintas generasi.',
                ),
            ],
            '/faq' => [
                'title' => 'Tanya Jawab (FAQ) Silsilah & Keanggotaan - KWS',
                'description' => self::cleanText(
                    $settings['faq_description'] ?? null,
                    'Jawaban seputar sejarah paguyuban Kumpulan Wargi Sukapura, pendaftaran silsilah keluarga, verifikasi nasab, dan layanan wargi.',
                ),
            ],
            '/kebijakan-privasi', '/privacy-policy' => [
                'title' => 'Kebijakan Privasi - KWS',
                'description' => 'Kebijakan privasi, perlindungan data pribadi anggota keluarga, dan tata kelola arsip silsilah digital Kumpulan Wargi Sukapura.',
            ],
            '/ketentuan-layanan', '/terms-of-service' => [
                'title' => 'Ketentuan Layanan - KWS',
                'description' => 'Ketentuan penggunaan portal resmi Kumpulan Wargi Sukapura, etika penelusuran silsilah, dan hak atas arsip kawargian.',
            ],
            '/pernyataan-aksesibilitas' => [
                'title' => 'Pernyataan Aksesibilitas - KWS',
                'description' => 'Komitmen aksesibilitas digital portal Kumpulan Wargi Sukapura agar dapat diakses inklusif oleh seluruh wargi lintas usia.',
            ],
            '/laporkan-masalah' => [
                'title' => 'Laporkan Masalah & Umpan Balik - KWS',
                'description' => 'Kanal resmi pelaporan kendala teknis, aksesibilitas, dan perbaikan data pada portal Kumpulan Wargi Sukapura.',
            ],
            default => [
                'title' => $siteName,
                'description' => 'Portal otoritas resmi Kumpulan Wargi Sukapura untuk dokumentasi sejarah Sukapura dan silsilah wargi lintas generasi.',
            ],
        };

        $canonicalPath = match ($path) {
            '/about' => '/tentang-kami',
            '/gallery' => '/galeri',
            '/privacy-policy' => '/kebijakan-privasi',
            '/terms-of-service' => '/ketentuan-layanan',
            default => $path,
        };

        $rawOgImage = trim((string) ($settings['og_image_url'] ?? ''));
        if ($rawOgImage !== '') {
            $imageUrl = str_starts_with($rawOgImage, 'http://') || str_starts_with($rawOgImage, 'https://')
                ? $rawOgImage
                : url('/'.ltrim($rawOgImage, '/'));
        } else {
            $imageUrl = url('/images/og-kws.png');
        }

        $imageExt = strtolower((string) pathinfo(parse_url($imageUrl, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
        $imageType = match ($imageExt) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return [
            'siteName' => $siteName,
            'title' => $routeConfig['title'],
            'description' => Str::limit($routeConfig['description'], 160, '...'),
            'canonicalUrl' => $canonicalPath === '/' ? url('/') : url($canonicalPath),
            'imageUrl' => $imageUrl,
            'imageAlt' => 'Portal Resmi Kumpulan Wargi Sukapura (KWS) Sejak 1920',
            'imageType' => $imageType,
            'imageWidth' => 1200,
            'imageHeight' => 630,
            'type' => 'website',
            'locale' => 'id_ID',
            'robots' => self::isNoIndexPath($path)
                ? 'noindex, nofollow'
                : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        ];
    }

    /**
     * Build canonical public entries for XML sitemap generation.
     *
     * @return list<array{loc: string, lastmod: string, changefreq: string, priority: string}>
     */
    public static function publicSitemapEntries(): array
    {
        $settingsLastMod = self::latestIsoTimestamp(SiteSetting::class);
        $galleryLastMod = self::latestIsoTimestamp(GalleryItem::class);
        $faqLastMod = self::latestIsoTimestamp(Faq::class);
        $today = now()->toAtomString();

        return [
            [
                'loc' => url('/'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => url('/tentang-kami'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ],
            [
                'loc' => url('/galeri'),
                'lastmod' => $galleryLastMod ?? $settingsLastMod ?? $today,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => url('/faq'),
                'lastmod' => $faqLastMod ?? $settingsLastMod ?? $today,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => url('/pernyataan-aksesibilitas'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'yearly',
                'priority' => '0.5',
            ],
            [
                'loc' => url('/laporkan-masalah'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
            [
                'loc' => url('/kebijakan-privasi'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ],
            [
                'loc' => url('/ketentuan-layanan'),
                'lastmod' => $settingsLastMod ?? $today,
                'changefreq' => 'yearly',
                'priority' => '0.4',
            ],
        ];
    }

    protected static function isNoIndexPath(string $path): bool
    {
        $noIndexPrefixes = [
            '/superadmin',
            '/dashboard',
            '/profile',
            '/login',
            '/register',
            '/pendaftaran-kepala-keluarga',
            '/forgot-password',
            '/reset-password',
            '/verify-email',
            '/confirm-password',
            '/error',
            '/api',
        ];

        foreach ($noIndexPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    protected static function cleanText(mixed $raw, string $fallback): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($raw ?? ''))) ?? '');

        return $text !== '' ? $text : $fallback;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    protected static function latestIsoTimestamp(string $modelClass): ?string
    {
        $table = (new $modelClass)->getTable();
        if (! Schema::hasTable($table)) {
            return null;
        }

        $latest = $modelClass::query()->max('updated_at');
        if (! $latest) {
            return null;
        }

        return Carbon::parse($latest)->toAtomString();
    }
}
