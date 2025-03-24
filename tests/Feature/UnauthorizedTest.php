<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UnauthorizedTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauth_redirect_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_auth_endpoints_redirects_to_login(): void
    {
        $endpoints = ['/order', '/profile', '/pizza'];
        foreach ($endpoints as $endpoint) {
            $response = $this->get($endpoint);

            $response->assertRedirect('/login');
        }
    }
}
