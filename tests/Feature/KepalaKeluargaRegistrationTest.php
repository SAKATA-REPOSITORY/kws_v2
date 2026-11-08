<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KepalaKeluargaRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_kepala_keluarga_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register/kepala-keluarga');

        $response->assertStatus(200);
    }

    public function test_kepala_keluarga_can_register_with_branch_and_phone(): void
    {
        $response = $this->post('/register/kepala-keluarga', [
            'name' => 'Ahmad Sukapura',
            'email' => 'ahmad.kepala@kws.id',
            'family_branch' => 'Cabang Tasikmalaya',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'ahmad.kepala@kws.id')->first();
        $this->assertNotNull($user);
        $this->assertSame(UserRole::KepalaKeluarga, $user->role);
        $this->assertTrue($user->isKepalaKeluarga());
        $this->assertFalse($user->isSuperadmin());
        $this->assertSame('Cabang Tasikmalaya', $user->family_branch);
        $this->assertSame('081234567890', $user->phone);
    }

    public function test_registration_requires_branch_and_terms(): void
    {
        $response = $this->post('/register/kepala-keluarga', [
            'name' => 'Budi',
            'email' => 'budi@kws.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['family_branch', 'phone', 'terms']);
        $this->assertGuest();
    }

    public function test_three_roles_architecture(): void
    {
        $regularUser = User::factory()->create([
            'role' => UserRole::User,
        ]);

        $kepalaKeluarga = User::factory()->kepalaKeluarga()->create();

        $superadmin = User::factory()->superadmin()->create();

        // 1. Regular user (hanya lihat konten utama)
        $this->assertTrue($regularUser->isRegularUser());
        $this->assertFalse($regularUser->isKepalaKeluarga());
        $this->assertFalse($regularUser->isSuperadmin());
        $this->assertSame('Wargi Terdaftar', $regularUser->role->label());

        // 2. Kepala Keluarga (mengelola cabang keluarga)
        $this->assertTrue($kepalaKeluarga->isKepalaKeluarga());
        $this->assertFalse($kepalaKeluarga->isRegularUser());
        $this->assertFalse($kepalaKeluarga->isSuperadmin());
        $this->assertSame('Kepala Keluarga', $kepalaKeluarga->role->label());
        $this->assertSame('Cabang Sukapura', $kepalaKeluarga->family_branch);

        // 3. Superadmin (mengatur semuanya)
        $this->assertTrue($superadmin->isSuperadmin());
        $this->assertFalse($superadmin->isKepalaKeluarga());
        $this->assertFalse($superadmin->isRegularUser());
        $this->assertSame('Superadmin', $superadmin->role->label());
    }
}
