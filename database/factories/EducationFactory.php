<?php

namespace Database\Factories;

use App\Models\Education;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Education>
 */
class EducationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Education::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'institution_name' => fake()->company() . ' University',
            'degree' => 'Bachelor of Technology',
            'field_of_study' => 'Computer Science & Engineering',
            'education_level' => "Bachelor's",
            'location' => fake()->city() . ', ' . fake()->country(),
            'start_date' => fake()->dateTimeBetween('-6 years', '-4 years')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'is_current' => false,
            'grade' => '8.6 CGPA / First Class with Distinction',
            'description' => fake()->sentence(),
            'institution_website' => fake()->url(),
            'institution_logo_path' => null,
            'display_order' => fake()->numberBetween(0, 50),
            'is_published' => true,
        ];
    }

    /**
     * Indicate that the user is currently studying here.
     */
    public function current(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_current' => true,
            'end_date' => null,
        ]);
    }

    /**
     * Indicate that the record is an unpublished draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}

