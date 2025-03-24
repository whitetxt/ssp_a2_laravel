<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_slash_redirect(): void
    {
        $user = User::factory()->create();
        // $pizza    = Pizza::factory()->create();
        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect('/order');
    }
}
