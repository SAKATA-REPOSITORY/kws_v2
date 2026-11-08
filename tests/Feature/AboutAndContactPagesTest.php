<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutAndContactPagesTest extends TestCase
{
    public function test_about_page_can_be_rendered(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertStatus(200);
    }

    public function test_contact_page_can_be_rendered(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
    }

    public function test_about_route_has_name(): void
    {
        $this->assertSame(url('/tentang-kami'), route('about'));
    }

    public function test_contact_route_has_name(): void
    {
        $this->assertSame(url('/kontak'), route('contact'));
    }
}
