<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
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
            'user_id' => User::factory()->userRole(),
            'student_number' => fake()->unique()->numerify('S####'),
            'class_name' => fake()->randomElement(['10A', '10B', '11A', '12A']),
        ];
    }
}
