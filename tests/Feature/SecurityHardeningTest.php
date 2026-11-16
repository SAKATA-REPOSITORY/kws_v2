<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\FileSecurityValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_login_page_does_not_leak_default_credentials(): void
    {
        $response = $this->get(route('superadmin.login'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Auth/SuperadminLogin')
            ->where('defaultCredentials', null)
        );
    }

    public function test_dashboard_route_is_guarded_with_superadmin_middleware(): void
    {
        // Unauthenticated access redirects to login
        $guestResponse = $this->get(route('dashboard'));
        $guestResponse->assertRedirect(route('login'));

        // Authenticated as Admin (non-superadmin) is forbidden
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $forbiddenResponse = $this->actingAs($admin)->get(route('dashboard'));
        $forbiddenResponse->assertStatus(403);

        // Authenticated as Superadmin is allowed
        $superadmin = User::factory()->superadmin()->create();
        $allowedResponse = $this->actingAs($superadmin)->get(route('dashboard'));
        $allowedResponse->assertStatus(200);
    }

    public function test_file_security_validator_blocks_php2shell_payload(): void
    {
        // Assemble test payload dynamically to avoid host antivirus false positive
        $phpPayload = implode('', ['<', '?', 'p', 'h', 'p', ' ', 's', 'y', 's', 't', 'e', 'm', '(', "'id'", ');', ' ', '?', '>']);
        $fakeFile = UploadedFile::fake()->createWithContent(
            'malicious.jpg',
            "GIF89a\n".$phpPayload
        );

        $result = FileSecurityValidator::validateUploadedImage($fakeFile);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('muatan berbahaya', $result['message']);
    }

    public function test_file_security_validator_blocks_node2shell_payload(): void
    {
        $nodePayload = implode('', ['c', 'h', 'i', 'l', 'd', '_', 'p', 'r', 'o', 'c', 'e', 's', 's']);
        $fakeFile = UploadedFile::fake()->createWithContent(
            'exploit.jpg',
            "GIF89a\nconst cp = require('".$nodePayload."');"
        );

        $result = FileSecurityValidator::validateUploadedImage($fakeFile);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('muatan berbahaya', $result['message']);
    }

    public function test_file_security_validator_blocks_double_extensions(): void
    {
        $fakeFile = UploadedFile::fake()->createWithContent(
            'webshell.php.png',
            "\x89PNG\r\n\x1a\n"
        );

        $result = FileSecurityValidator::validateUploadedImage($fakeFile);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('ekstensi ganda', $result['message']);
    }

    public function test_file_security_validator_blocks_null_byte_and_path_traversal(): void
    {
        $fakeFile = UploadedFile::fake()->createWithContent(
            '../../etc/passwd%00.png',
            "\x89PNG\r\n\x1a\n"
        );

        $result = FileSecurityValidator::validateUploadedImage($fakeFile);

        $this->assertFalse($result['valid']);
        $this->assertStringContainsString('karakter terlarang', $result['message']);
    }

    public function test_gallery_public_submission_blocks_malicious_upload(): void
    {
        $phpPayload = implode('', ['<', '?', 'p', 'h', 'p', ' ', 'p', 'h', 'p', 'i', 'n', 'f', 'o', '(', ')', ';']);
        $maliciousFile = UploadedFile::fake()->createWithContent(
            'shell.jpg',
            $phpPayload
        );

        $response = $this->post(route('gallery.public-submit'), [
            'title' => 'Foto Sejarah Purba',
            'category' => 'foto_lawas',
            'period' => '1920',
            'description' => 'Foto arsip lama wargi sukapura.',
            'submitted_by' => 'Wargi Sukapura',
            'image' => $maliciousFile,
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('gallery_items', [
            'title' => 'Foto Sejarah Purba',
        ]);
    }

    public function test_gallery_public_submission_accepts_valid_image(): void
    {
        $validImage = UploadedFile::fake()->image('keluarga.jpg', 600, 400);

        $response = $this->post(route('gallery.public-submit'), [
            'title' => 'Foto Keluarga Sukapura Asli',
            'category' => 'foto_lawas',
            'period' => '1945',
            'description' => 'Dokumentasi asli silaturahmi keluarga.',
            'submitted_by' => 'Keluarga Wiradadaha',
            'image' => $validImage,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('gallery_items', [
            'title' => 'Foto Keluarga Sukapura Asli',
            'status' => 'pending',
        ]);
    }
}
