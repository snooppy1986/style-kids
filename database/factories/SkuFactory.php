<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Sku;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sku>
 */
class SkuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'code' => fake()->unique()->bothify('SKU-####'),
            'price' => fake()->numberBetween(300, 2500),
            'discount_price' => 0,
            'color' => '#336699',
            'new' => false,
            'hit' => false,
        ];
    }

    public function hit(): static
    {
        return $this->state(fn (array $attributes) => [
            'hit' => true,
        ]);
    }

    public function newArrival(): static
    {
        return $this->state(fn (array $attributes) => [
            'new' => true,
        ]);
    }
}
