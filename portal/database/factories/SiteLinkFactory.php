<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'label' => fake()->words(2, true),
            'url' => fake()->url(),
            'category' => fake()->randomElement(['sistem_informasi', 'akademik', 'tautan_cepat']),
            'order' => fake()->numberBetween(0, 10),
        ];
    }
}
