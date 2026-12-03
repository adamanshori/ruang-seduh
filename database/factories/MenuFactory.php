<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Kopi', 'Non-Kopi', 'Makanan', 'Dessert']),
            'description' => fake()->sentence(12),
            'price' => fake()->numberBetween(15000, 45000),
            'serving' => fake()->randomElement(['Hot', 'Iced', 'Hot & Iced', '-']),
            'image' => 'images/menus/americano.jpg',
            'is_best_seller' => false,
        ];
    }
}
