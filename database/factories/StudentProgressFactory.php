<?php

namespace Database\Factories;

use App\Models\Counselor;
use App\Models\Student;
use App\Models\StudentProgress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProgress>
 */
class StudentProgressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'counselor_id' => Counselor::factory(),
            'title' => fake()->sentence(3),
            'notes' => fake()->paragraph(),
            'status' => 'in_progress',
            'progress_status' => fake()->randomElement(['improving', 'initial_understanding', 'worsening']),
            'next_schedule_date' => fake()->optional()->date(),
        ];
    }
}
