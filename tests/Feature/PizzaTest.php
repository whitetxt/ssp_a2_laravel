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
}
