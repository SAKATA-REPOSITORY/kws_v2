<?php

namespace Tests\Feature;

use App\Models\PublicVisit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_og_image_asset_exists_with_standard_dimensions(): void
    {
        $path = public_path('images/og-kws.png');
        $this->assertFileExists($path);

        $info = @getimagesize($path);
        $this->assertIsArray($info);
        $this->assertSame(1200, $info[0]);
        $this->assertSame(630, $info[1]);
        $this->assertSame('image/png', $info['mime']);
    }

    public function test_public_pages_render_open_graph_and_twitter_metadata_in_raw_html(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('<meta property="og:title"', false);
        $home->assertSee('<meta property="og:description"', false);
        $home->assertSee('<meta property="og:image" content="'.url('/images/og-kws.png').'"', false);
        $home->assertSee('<meta property="og:image:width" content="1200"', false);
        $home->assertSee('<meta property="og:image:height" content="630"', false);
        $home->assertSee('<meta name="twitter:card" content="summary_large_image"', false);
        $home->assertSee('<meta name="twitter:image" content="'.url('/images/og-kws.png').'"', false);
        $home->assertSee('<link rel="canonical" href="'.url('/').'"', false);
        $home->assertSee('index, follow', false);

        $about = $this->get('/tentang-kami');
        $about->assertStatus(200);
        $about->assertSee('Tentang Kami &amp; Kepengurusan - KWS', false);
        $about->assertSee('<link rel="canonical" href="'.url('/tentang-kami').'"', false);
    }

    public function test_private_auth_and_superadmin_pages_emit_noindex(): void
    {
        $login = $this->get('/superadmin/login');
        $login->assertStatus(200);
        $login->assertSee('<meta name="robots" head-key="robots" content="noindex, nofollow">', false);
    }

    public function test_sitemap_xml_contains_public_pages_and_excludes_admin_paths(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $xml = @simplexml_load_string((string) $response->getContent());
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $urlNode) {
            $locs[] = (string) $urlNode->loc;
        }

        $this->assertContains(url('/'), $locs);
        $this->assertContains(url('/tentang-kami'), $locs);
        $this->assertContains(url('/galeri'), $locs);
        $this->assertContains(url('/faq'), $locs);
        $this->assertContains(url('/kebijakan-privasi'), $locs);
        $this->assertContains(url('/ketentuan-layanan'), $locs);
        $this->assertContains(url('/pernyataan-aksesibilitas'), $locs);
        $this->assertContains(url('/laporkan-masalah'), $locs);
        $this->assertCount(8, $locs);

        foreach ($locs as $loc) {
            $this->assertStringNotContainsString('/superadmin', $loc);
            $this->assertStringNotContainsString('/api', $loc);
        }

        $this->assertSame(0, PublicVisit::count());
    }

    public function test_robots_txt_allows_public_disallows_private_and_references_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));

        $body = (string) $response->getContent();
        $this->assertStringContainsString('User-agent: *', $body);
        $this->assertStringContainsString('Allow: /', $body);
        $this->assertStringContainsString('Disallow: /superadmin/', $body);
        $this->assertStringContainsString('Disallow: /dashboard', $body);
        $this->assertStringContainsString('Disallow: /api/', $body);
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $body);

        $this->assertSame(0, PublicVisit::count());
    }
}
