<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperadminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/superadmin/login');

        $response->assertStatus(200);
    }

    public function test_superadmin_can_authenticate_using_the_superadmin_login_screen(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'password' => bcrypt('PasswordKWS1920!'),
        ]);

        $response = $this->post('/superadmin/login', [
            'email' => $superadmin->email,
            'password' => 'PasswordKWS1920!',
        ]);

        $this->assertAuthenticatedAs($superadmin);
        $response->assertRedirect(route('superadmin.dashboard', absolute: false));
    }

    public function test_non_superadmin_cannot_authenticate_at_superadmin_login(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => bcrypt('UserPassword123!'),
        ]);

        $response = $this->post('/superadmin/login', [
            'email' => $admin->email,
            'password' => 'UserPassword123!',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    public function test_superadmin_cannot_authenticate_with_invalid_password(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'password' => bcrypt('PasswordKWS1920!'),
        ]);

        $response = $this->post('/superadmin/login', [
            'email' => $superadmin->email,
            'password' => 'WrongPassword!',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    public function test_superadmin_can_access_superadmin_dashboard(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->get('/superadmin/dashboard');

        $response->assertStatus(200);
    }

    public function test_non_superadmin_is_forbidden_from_superadmin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/superadmin/dashboard');

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_is_redirected_to_superadmin_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/superadmin/dashboard');

        $response->assertRedirect(route('superadmin.login'));
    }

    public function test_superadmin_can_logout(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->post('/superadmin/logout');

        $this->assertGuest();
        $response->assertRedirect(route('superadmin.login'));
        $response->assertSessionHas('status');
    }

    public function test_authenticated_superadmin_is_redirected_away_from_login_screen(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->get('/superadmin/login');

        $response->assertRedirect(route('superadmin.dashboard'));
    }

    public function test_superadmin_login_initializes_one_hour_session_expiry(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'password' => bcrypt('PasswordKWS1920!'),
        ]);

        $response = $this->post('/superadmin/login', [
            'email' => $superadmin->email,
            'password' => 'PasswordKWS1920!',
        ]);

        $this->assertAuthenticatedAs($superadmin);
        $response->assertSessionHas('admin_session_expires_at');
        $expiresAt = session('admin_session_expires_at');
        $this->assertGreaterThan(now()->timestamp, $expiresAt);
        $this->assertLessThanOrEqual(now()->addHour()->timestamp, $expiresAt);
    }

    public function test_superadmin_session_is_valid_within_one_hour(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)
            ->withSession([
                'admin_session_expires_at' => now()->addMinutes(30)->timestamp,
            ])
            ->get('/superadmin/dashboard');

        $response->assertStatus(200);
    }

    public function test_superadmin_session_automatically_expires_and_logs_out_after_one_hour(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        // Simulasi sesi yang telah berumur lebih dari 1 jam (expired)
        $response = $this->actingAs($superadmin)
            ->withSession([
                'admin_session_expires_at' => now()->subMinute()->timestamp,
            ])
            ->get('/superadmin/dashboard');

        $this->assertGuest();
        $response->assertRedirect(route('superadmin.login'));
        $response->assertSessionHas('status');
        $response->assertSessionHas('session_expired', true);
    }

    public function test_superadmin_ajax_request_returns_unauthorized_when_one_hour_session_expires(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)
            ->withSession([
                'admin_session_expires_at' => now()->subMinute()->timestamp,
            ])
            ->getJson('/superadmin/dashboard');

        $this->assertGuest();
        $response->assertStatus(401);
        $response->assertJson([
            'session_expired' => true,
        ]);
    }
}
