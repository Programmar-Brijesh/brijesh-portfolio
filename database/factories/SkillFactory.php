<?php

namespace Database\Factories;

use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Skill::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $skills = [
            'PHP 8.3',
            'Laravel 13',
            'MySQL',
            'JavaScript (ES6+)',
            'Bootstrap 5',
            'HTML5 & CSS3',
            'REST APIs',
            'Git & GitHub',
            'Docker',
            'Redis',
            'Vue.js',
            'Tailwind CSS',
            'Linux / Apache',
            'Composer',
            'Node.js',
        ];

        return [
            'name' => fake()->randomElement($skills) . ' ' . fake()->unique()->numberBetween(1, 9999),
            'category' => fake()->randomElement(Skill::DEFAULT_CATEGORIES),
            'proficiency_level' => fake()->randomElement(Skill::PROFICIENCY_LEVELS),
            'proficiency_percentage' => fake()->numberBetween(50, 95),
            'icon_name' => 'bi-code-slash',
            'short_description' => fake()->sentence(),
            'years_of_experience' => fake()->randomFloat(1, 1, 8),
            'is_featured' => false,
            'is_published' => true,
            'display_order' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that the skill is an unpublished draft.
     */
    public function draft(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_published' => false,
        ]);
    }

    /**
     * Indicate that the skill is featured.
     */
    public function featured(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
