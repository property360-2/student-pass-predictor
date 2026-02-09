<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'study_hours' => $this->faker->randomFloat(1, 0, 10),
            'attendance' => $this->faker->numberBetween(50, 100),
            'pass_fail' => $this->faker->randomElement(['Pass', 'Fail']),
        ];
    }
}
