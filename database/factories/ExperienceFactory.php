<?php

namespace Database\Factories;

use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Experience>
 */
class ExperienceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Experience::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Full-Stack Laravel Developer',
            'Senior Backend Engineer',
            'Software Engineer',
            'Web Development Specialist',
            'API & Database Architect',
        ];

        return [
            'job_title' => fake()->randomElement($titles),
            'company_name' => fake()->company(),
            'employment_type' => fake()->randomElement(Experience::EMPLOYMENT_TYPES),
            'work_location' => fake()->city() . ', ' . fake()->country(),
            'work_mode' => fake()->randomElement(Experience::WORK_MODES),
            'short_description' => fake()->sentence(),
            'detailed_responsibilities' => fake()->paragraphs(2, true),
            'technologies' => ['PHP 8.3', 'Laravel 13', 'MySQL', 'Bootstrap 5'],
            'start_date' => fake()->dateTimeBetween('-4 years', '-2 years')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'is_current' => false,
            'company_website' => fake()->url(),
            'company_logo_path' => null,
            'display_order' => fake()->numberBetween(0, 50),
            'is_featured' => false,
            'is_published' => true,
        ];
    }

    /**
     * Indicate that the user is currently working here.
     */
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
            'end_date' => null,
        ]);
    }

    /**
     * Indicate that the experience is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    /**
     * Indicate that the experience is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}

