<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class PizzaFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'         => fake()->name(),
            'description'  => fake()->realTextBetween(),
            'small_price'  => fake()->randomFloat(2, 5, 10),
            'medium_price' => fake()->randomFloat(2, 10, 15),
            'large_price'  => fake()->randomFloat(2, 15, 20),
            'category_id'  => fake()->numberBetween(1, 4),
            'image_url'    => 'https://via.placeholder.com/150',
        ];
    }
}
