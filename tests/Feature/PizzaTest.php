<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Pizza;
use Database\Seeders\PizzaSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PizzaTest extends TestCase
{
    use RefreshDatabase;

    public function test_pizza_as_auth(): void
    {
        $user = User::factory()->create();
        $this->seed(PizzaSeeder::class);
        $response = $this->actingAs($user)->get('/pizza');

        $response->assertStatus(200);
    }

    public function test_pizza_exists(): void
    {
        $user = User::factory()->create();
        $this->seed(CategorySeeder::class);
        $pizza = Pizza::factory()->create([
            'name'         => 'Hawaiian',
            'description'  => 'A classic pizza with ham and pineapple',
            'small_price'  => 10.99,
            'medium_price' => 12.99,
            'large_price'  => 15.99,
            'category_id'  => 1,
            'image_url'    => 'hawaiian.jpg',
        ]);
        $response = $this->actingAs($user)->get('/pizza');
        $response->assertSee($pizza->name);
        $response->assertSee($pizza->description);
        $response->assertSee('£' . $pizza->small_price);
        $response->assertSee('£' . $pizza->medium_price);
        $response->assertSee('£' . $pizza->large_price);
        $response->assertSee($pizza->image_url);
    }

    public function test_pizza_create_page_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/create');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.create');
    }

    public function test_pizza_edit_page_none_selected_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/edit');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.editnone');
    }

    public function test_pizza_edit_page_selected_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $this->seed(CategorySeeder::class);
        Pizza::factory()->create([
            // Create pizza with ID that we know.
            'id'           => 1,
            'name'         => 'Hawaiian',
            'description'  => 'A classic pizza with ham and pineapple',
            'small_price'  => 10.99,
            'medium_price' => 12.99,
            'large_price'  => 15.99,
            'category_id'  => 1,
            'image_url'    => 'hawaiian.jpg',
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/edit/1');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.edit');
    }

    public function test_pizza_edit_page_selected_nonexistant_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/edit/1');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.editnone');
    }

    public function test_pizza_delete_page_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/delete');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.delete');
    }

    public function test_pizza_delete_page_selected_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $this->seed(CategorySeeder::class);
        Pizza::factory()->create([
            // Create pizza with ID that we know.
            'id'           => 1,
            'name'         => 'Hawaiian',
            'description'  => 'A classic pizza with ham and pineapple',
            'small_price'  => 10.99,
            'medium_price' => 12.99,
            'large_price'  => 15.99,
            'category_id'  => 1,
            'image_url'    => 'hawaiian.jpg',
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/delete/1');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.delete');
        $response->assertSee('Hawaiian');
    }

    public function test_pizza_delete_page_with_pizza_correct_view(): void
    {
        $user = User::factory()->create([
            'is_admin' => true,
        ]);
        $this->seed(CategorySeeder::class);
        Pizza::factory()->create([
            // Create pizza with ID that we know.
            'id'           => 1,
            'name'         => 'Hawaiian',
            'description'  => 'A classic pizza with ham and pineapple',
            'small_price'  => 10.99,
            'medium_price' => 12.99,
            'large_price'  => 15.99,
            'category_id'  => 1,
            'image_url'    => 'hawaiian.jpg',
        ]);
        $response = $this->actingAs($user)->get('/admin/pizza/delete');

        $response->assertStatus(200);
        $response->assertViewIs('pizza.delete');
        $response->assertSee('Hawaiian');
    }
}
