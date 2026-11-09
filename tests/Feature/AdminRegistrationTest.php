<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_kepala_keluarga_registration_url_redirects_to_register(): void
    {
        $response = $this->get('/register/kepala-keluarga');

        $response->assertRedirect(route('register'));
    }

    public function test_admin_can_register_with_branch_and_phone(): void
    {
        $response = $this->post('/register', [
            'name' => 'Ahmad Pengurus',
            'email' => 'ahmad.pengurus@kws.id',
            'family_branch' => 'Cabang Tasikmalaya',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'ahmad.pengurus@kws.id')->first();
        $this->assertNotNull($user);
        $this->assertSame(UserRole::Superadmin, $user->role);
        $this->assertTrue($user->isSuperadmin());
        $this->assertSame('Cabang Tasikmalaya', $user->family_branch);
        $this->assertSame('081234567890', $user->phone);
    }

    public function test_two_roles_architecture(): void
    {
        $admin = User::factory()->admin()->create();
        $superadmin = User::factory()->superadmin()->create();

        // 1. Admin
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isSuperadmin());
        $this->assertSame('Admin Pengurus', $admin->role->label());

        // 2. Superadmin
        $this->assertTrue($superadmin->isSuperadmin());
        $this->assertFalse($superadmin->isAdmin());
        $this->assertSame('Superadmin', $superadmin->role->label());
    }

    public function test_dashboard_route_renders_superadmin_dashboard_with_sidebar(): void
    {
        $user = User::factory()->superadmin()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Superadmin/Dashboard'));
    }
}
