<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'subtitle' => fake()->sentence(12),
            'image_path' => 'images/hero_kampus.jpg',
            'button_text' => 'Selengkapnya',
            'button_url' => '/profil',
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
