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
            'code' => fake()->unique()->numerify('PRD-####'),
            'title_ru' => fake()->unique()->words(3, true),
            'title_ua' => fake()->unique()->words(3, true),
            'slug_ru' => fake()->unique()->slug(),
            'slug_ua' => fake()->unique()->slug(),
            'thumbnail' => null,
            'body_ru' => fake()->paragraph(),
            'body_ua' => fake()->paragraph(),
            'active' => true,
            'type' => 'cloth',
        ];
    }
}
