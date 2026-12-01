<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }

    /**
     * Indicate that the user is an admin.
     */
    public function admin(): static
    {
        return $this->state(fn () => [
            'username' => 'admin_'.fake()->unique()->numerify('####'),
            'email' => 'admin_'.fake()->unique()->numerify('####').'@dengar.id',
        ]);
    }

    /**
     * Indicate that the user is a counselor.
     */
    public function counselor(): static
    {
        return $this->state(fn () => [
            'username' => 'counselor_'.fake()->unique()->numerify('####'),
            'email' => 'counselor_'.fake()->unique()->numerify('####').'@dengar.id',
        ]);
    }

    /**
     * Indicate that the user is a regular user.
     */
    public function userRole(): static
    {
        return $this->state(fn () => [
            'username' => 'user_'.fake()->unique()->numerify('####'),
            'email' => 'user_'.fake()->unique()->numerify('####').'@dengar.id',
        ]);
    }
}
