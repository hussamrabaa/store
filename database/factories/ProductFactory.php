<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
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
            'name_en' => fake()->words(3, true),
            'name_ar' => null,
            'description_en' => fake()->sentence(),
            'description_ar' => null,
            'price' => fake()->randomFloat(2, 5, 500),
            'image' => null,
            'user_id' => User::factory(),
            'status' => Product::STATUS_PUBLIC,
        ];
    }

    /**
     * Indicate the sizes the product is available in.
     *
     * @param  array<int, string>  $sizes
     */
    public function sizes(array $sizes = ['S', 'M', 'L']): static
    {
        return $this->state(fn (array $attributes) => [
            'sizes' => Product::normalizeSizes($sizes),
        ]);
    }

    /**
     * Indicate that the product is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Product::STATUS_DRAFT,
        ]);
    }

    /**
     * Indicate that the product is private.
     */
    public function privateProduct(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Product::STATUS_PRIVATE,
        ]);
    }
}
