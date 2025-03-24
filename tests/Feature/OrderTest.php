<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\Pizza;
use App\Models\OrderPizza;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_index(): void
    {
        $user     = User::factory()->create();
        $response = $this->actingAs($user)->get('/order');

        $response->assertStatus(200);
        $response->assertViewIs('order.previous');
    }

    public function test_order_unplaced(): void
    {
        $user  = User::factory()->create();
        $order = Order::create([
            'user_id'     => $user->id,
            'is_delivery' => false,
            'is_placed'   => false,
        ]);
        $response = $this->actingAs($user)->get('/order/' . $order->id);

        $response->assertStatus(200);
        $response->assertViewIs('order.show');
    }

    public function test_empty_order_place_fails(): void
    {
        $user  = User::factory()->create();
        $order = Order::create([
            'user_id'     => $user->id,
            'is_delivery' => false,
            'is_placed'   => false,
        ]);
        $this->actingAs($user)->post('/order/submit', [
            'order_id' => $order->id,
        ]);
        $this->assertEquals(session('errors')->getBag('default')->first(), 'You must have at least one pizza in your order.');
    }

    public function test_placing_order(): void
    {
        $user  = User::factory()->create();
        $order = Order::create([
            'user_id'     => $user->id,
            'is_delivery' => false,
            'is_placed'   => false,
        ]);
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
        OrderPizza::create([
            'order_id' => $order->id,
            'pizza_id' => $pizza->id,
            'size'     => 'small',
            'quantity' => 1,
        ]);
        $response = $this->actingAs($user)->post('/order/submit', [
            'order_id' => $order->id,
        ]);
        $response->assertRedirectToRoute('order.show', ['id' => $order->id]);
    }

    public function test_order_placed(): void
    {
        $user  = User::factory()->create();
        $order = Order::create([
            'user_id'     => $user->id,
            'is_delivery' => false,
            'is_placed'   => false,
        ]);
        $order->is_placed = true;
        $order->save();
        $response = $this->actingAs($user)->get('/order/' . $order->id);

        $response->assertStatus(200);
        $response->assertViewIs('order.placed');
    }

    public function test_order_different_user(): void
    {
        $user  = User::factory()->create();
        $user2 = User::factory()->create();
        $order = Order::create([
            'user_id'     => $user2->id,
            'is_delivery' => false,
            'is_placed'   => false,
        ]);
        $response = $this->actingAs($user)->get('/order/' . $order->id);

        $response->assertRedirectToRoute('dashboard');
    }
}
