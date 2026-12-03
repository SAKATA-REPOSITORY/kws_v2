<?php

namespace Tests\Feature;

use App\Models\PublicVisit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class VisitorLiveTelemetryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::forget('kws_public_active_visitors');
    }

    public function test_multiple_tabs_on_different_pages_are_tracked_concurrently(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        // Simulate 3 tabs in the same browser session
        $this->postJson('/api/visitor-ping', [
            'tab_id' => 'tab_beranda_123',
            'path' => '/',
        ])->assertStatus(200)->assertJson(['status' => 'recorded', 'online' => 1]);

        $this->postJson('/api/visitor-ping', [
            'tab_id' => 'tab_galeri_456',
            'path' => '/galeri',
        ])->assertStatus(200)->assertJson(['status' => 'recorded', 'online' => 2]);

        $this->postJson('/api/visitor-ping', [
            'tab_id' => 'tab_tentang_789',
            'path' => '/tentang-kami',
        ])->assertStatus(200)->assertJson(['status' => 'recorded', 'online' => 3]);

        $response = $this->actingAs($superadmin)->getJson('/superadmin/live-metrics');

        $response->assertStatus(200);
        $response->assertJson([
            'online_users' => 3,
            'desktop' => 3,
        ]);

        $activePages = $response->json('active_pages');
        $this->assertCount(3, $activePages);

        $paths = array_column($activePages, 'path');
        $this->assertContains('/', $paths);
        $this->assertContains('/galeri', $paths);
        $this->assertContains('/tentang-kami', $paths);
    }

    public function test_background_tabs_remain_active_within_90_seconds_timeout_window(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        // Simulate a background tab whose timer was throttled by Chrome and last pinged 60 seconds ago
        $now = now()->timestamp;
        Cache::put('kws_public_active_visitors', [
            'tab_bg_111' => [
                'id' => 'tab_bg_111',
                'path' => '/galeri',
                'page_name' => 'Galeri Kenangan Sukapura',
                'device' => 'desktop',
                'last_seen' => $now - 60, // 60s ago (exceeded old 15s limit, but inside 90s window)
            ],
        ], now()->addMinutes(5));

        $response = $this->actingAs($superadmin)->getJson('/superadmin/live-metrics');

        $response->assertStatus(200);
        $response->assertJson([
            'online_users' => 1,
        ]);
        $this->assertEquals('/galeri', $response->json('active_pages.0.path'));
    }

    public function test_closed_tab_is_immediately_removed_via_visitor_leave(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->postJson('/api/visitor-ping', ['tab_id' => 'tab_1', 'path' => '/']);
        $this->postJson('/api/visitor-ping', ['tab_id' => 'tab_2', 'path' => '/galeri']);
        $this->postJson('/api/visitor-ping', ['tab_id' => 'tab_3', 'path' => '/tentang-kami']);

        // User closes tab 2
        $this->postJson('/api/visitor-leave', ['tab_id' => 'tab_2'])
            ->assertStatus(200)
            ->assertJson(['status' => 'left']);

        $response = $this->actingAs($superadmin)->getJson('/superadmin/live-metrics');

        $response->assertStatus(200);
        $response->assertJson(['online_users' => 2]);

        $paths = array_column($response->json('active_pages'), 'path');
        $this->assertNotContains('/galeri', $paths);
        $this->assertContains('/', $paths);
        $this->assertContains('/tentang-kami', $paths);
    }

    public function test_superadmin_paths_are_ignored_from_public_visitor_telemetry(): void
    {
        $response = $this->postJson('/api/visitor-ping', [
            'tab_id' => 'tab_superadmin',
            'path' => '/superadmin/dashboard',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'ignored_admin_path']);
        $this->assertSame(0, PublicVisit::count());
    }

    public function test_dashboard_counts_persistent_public_visitors_instead_of_registered_accounts(): void
    {
        // Create 5 registered users, but zero public web visits yet
        $superadmin = User::factory()->superadmin()->create();
        User::factory()->count(4)->create();

        // Dashboard should show 0 total_visitors even when 5 users exist in DB
        $initialDashboard = $this->actingAs($superadmin)->get('/superadmin/dashboard');
        $initialDashboard->assertStatus(200);
        $initialDashboard->assertInertia(fn ($page) => $page
            ->component('Superadmin/Dashboard')
            ->where('stats.total_users', 5)
            ->where('stats.total_visitors', 0)
            ->where('stats.today_visitors', 0)
        );

        // Two distinct visitors visit public pages
        $firstVisit = $this->get('/');
        $firstVisit->assertStatus(200)->assertCookie(PublicVisit::COOKIE_NAME);

        $secondVisit = $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.24'])
            ->withHeaders(['User-Agent' => 'KwsMobileTester/1.0'])
            ->get('/tentang-kami');
        $secondVisit->assertStatus(200)->assertCookie(PublicVisit::COOKIE_NAME);

        $updatedDashboard = $this->actingAs($superadmin)->get('/superadmin/dashboard');
        $updatedDashboard->assertInertia(fn ($page) => $page
            ->component('Superadmin/Dashboard')
            ->where('stats.total_visitors', 2)
            ->where('stats.today_visitors', 2)
        );

        $liveMetrics = $this->actingAs($superadmin)->getJson('/superadmin/live-metrics');
        $liveMetrics->assertStatus(200)->assertJson([
            'total_visitors' => 2,
            'today_visitors' => 2,
        ]);
    }

    public function test_same_visitor_with_cookie_is_not_double_counted_across_pages_and_pings(): void
    {
        $firstResponse = $this->get('/');
        $firstResponse->assertStatus(200)->assertCookie(PublicVisit::COOKIE_NAME);

        $issuedVisitorCookie = $firstResponse->getCookie(PublicVisit::COOKIE_NAME, false)?->getValue();
        $this->assertNotEmpty($issuedVisitorCookie);

        $this->withUnencryptedCookie(PublicVisit::COOKIE_NAME, (string) $issuedVisitorCookie)
            ->get('/tentang-kami')
            ->assertStatus(200);

        $this->withCredentials()
            ->withUnencryptedCookie(PublicVisit::COOKIE_NAME, (string) $issuedVisitorCookie)
            ->postJson('/api/visitor-ping', [
                'tab_id' => 'tab_1',
                'path' => '/tentang-kami',
            ])->assertStatus(200);

        $this->withCredentials()
            ->withUnencryptedCookie(PublicVisit::COOKIE_NAME, (string) $issuedVisitorCookie)
            ->postJson('/api/visitor-ping', [
                'tab_id' => 'tab_2',
                'path' => '/galeri',
            ])->assertStatus(200);

        $this->assertSame(1, PublicVisit::count());
        $this->assertGreaterThanOrEqual(2, PublicVisit::first()->hits_count);
    }

    public function test_live_customizer_previews_do_not_increment_total_visitors(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $this->actingAs($superadmin)
            ->get('/tentang-kami?live_customizer=1')
            ->assertStatus(200);

        $this->actingAs($superadmin)
            ->get('/superadmin/dashboard')
            ->assertStatus(200);

        $this->assertSame(0, PublicVisit::count());
    }
}
