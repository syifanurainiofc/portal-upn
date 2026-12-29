<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TeachingMaterial>
 */
class TeachingMaterialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'user_id' => User::factory(),
            'study_program_id' => StudyProgram::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'level' => fake()->randomElement(['SD / Fase B', 'SMP / Fase D', 'SMA / Fase F', 'Perguruan Tinggi']),
            'subject' => fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'IPA Terpadu']),
            'description' => fake()->paragraph(),
            'file_path' => null,
            'file_type' => fake()->randomElement(['PDF', 'DOCX', 'PPTX']),
            'download_count' => fake()->numberBetween(0, 500),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => ['is_published' => false]);
    }
}
