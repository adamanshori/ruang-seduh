<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Cerita Kopi', 'Edukasi', 'Promo', 'Event']),
            'excerpt' => fake()->paragraph(2),
            'content' => fake()->paragraphs(4, true),
            'image' => 'images/tentang.jpg',
            'is_published' => true,
            'published_at' => now(),
        ];
    }
}
