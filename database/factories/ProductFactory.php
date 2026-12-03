<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'category_id' => fake()->numberBetween(1,5),
            'images' => [fake()->imageUrl(), fake()->imageUrl()],
            'description' => fake()->paragraph(),
            'specifications' => ['width' => '1.5m', 'height' => '1m', 'color' => 'brown'],
        ];
    }
}
