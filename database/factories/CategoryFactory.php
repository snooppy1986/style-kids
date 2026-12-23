<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleUa = fake()->unique()->words(2, true);
        $titleRu = fake()->unique()->words(2, true);

        return [
            'group_number' => fake()->numberBetween(1, 1000),
            'title_ru' => $titleRu,
            'title_ua' => $titleUa,
            'slug' => Str::slug($titleUa).'-'.fake()->unique()->numerify('###'),
            'parent_id' => null,
            'thumbnail' => null,
            'status' => true,
        ];
    }
}
