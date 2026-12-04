<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'short_description' => fake()->paragraph(1),
            'full_description' => fake()->paragraphs(3, true),
            'category' => fake()->randomElement(['Full Stack', 'Backend API', 'Frontend', 'Mobile Apps', 'DevOps']),
            'status' => 'completed',
            'thumbnail_path' => null,
            'gallery_images' => null,
            'image_alt' => $title,
            'technologies' => ['PHP', 'Laravel', 'MySQL', 'Bootstrap 5'],
            'live_demo_url' => fake()->optional()->url(),
            'github_url' => fake()->optional()->url(),
            'documentation_url' => null,
            'is_featured' => fake()->boolean(30),
            'is_published' => true,
            'display_order' => fake()->numberBetween(0, 10),
            'start_date' => now()->subMonths(2)->toDateString(),
            'completion_date' => now()->toDateString(),
        ];
    }

    /**
     * Indicate that the project is a draft / unpublished.
     */
    public function draft(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_published' => false,
        ]);
    }

    /**
     * Indicate that the project is featured.
     */
    public function featured(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
