<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(['berita', 'pengumuman']),
            'category' => fake()->randomElement(config('portal.post_categories')),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'image_path' => 'images/hero_kampus.jpg',
            'published_at' => now(),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'berita']);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => ['type' => 'pengumuman']);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['published_at' => null]);
    }
}
