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
        $npm = (int) sprintf(
            '55201%02d%03d',
            fake()->numberBetween(21, 25),
            fake()->unique()->numberBetween(1, 999),
        );

        return [
            'npm' => $npm,
            'username' => 'mhs'.$npm,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => $npm.'@student.example.test',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
