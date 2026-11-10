<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_error_preview_route_renders_404_page(): void
    {
        $response = $this->get('/error/404');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 404)
        );
    }

    public function test_error_preview_route_renders_403_page(): void
    {
        $response = $this->get('/error/403');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 403)
        );
    }

    public function test_error_preview_route_renders_500_page(): void
    {
        $response = $this->get('/error/500');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 500)
        );
    }

    public function test_error_preview_route_renders_503_page(): void
    {
        $response = $this->get('/error/503');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 503)
        );
    }

    public function test_error_preview_route_renders_419_page(): void
    {
        $response = $this->get('/error/419');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 419)
        );
    }

    public function test_non_existent_route_renders_custom_404_error_page(): void
    {
        $response = $this->get('/halaman-arsip-pasti-tidak-ada-999');

        $response->assertStatus(404);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Error')
            ->where('status', 404)
        );
    }
}
