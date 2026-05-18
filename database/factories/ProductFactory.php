<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->word(),
            'slug' => $this->faker->slug(),
            'short_description' => $this->faker->sentence(),
            'description' => $this->faker->paragraphs(3, true),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'material' => $this->faker->randomElement(['MDF', 'Acrílico', 'Madeira', 'Couro', 'Papel']),
            'height' => $this->faker->optional()->randomFloat(2, 5, 50),
            'width' => $this->faker->optional()->randomFloat(2, 5, 50),
            'thickness' => $this->faker->optional()->randomFloat(2, 1, 10),
            'production_days' => $this->faker->numberBetween(1, 14),
            'is_featured' => $this->faker->boolean(20),
            'is_best_seller' => $this->faker->boolean(10),
            'active' => true,
            'seo_title' => $this->faker->word(),
            'seo_description' => $this->faker->sentence(),
            'seo_keywords' => $this->faker->words(5, true),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function bestSeller(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_best_seller' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}
