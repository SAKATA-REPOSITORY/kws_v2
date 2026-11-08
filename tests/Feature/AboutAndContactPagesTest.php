<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutAndContactPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_can_be_rendered(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertStatus(200);
    }

    public function test_gallery_page_can_be_rendered(): void
    {
        $response = $this->get('/galeri');

        $response->assertStatus(200);
    }

    public function test_contact_route_redirects_to_gallery(): void
    {
        $response = $this->get('/kontak');

        $response->assertRedirect('/galeri');
    }

    public function test_about_route_has_name(): void
    {
        $this->assertSame(url('/tentang-kami'), route('about'));
    }

    public function test_gallery_route_has_name(): void
    {
        $this->assertSame(url('/galeri'), route('gallery'));
    }
}
