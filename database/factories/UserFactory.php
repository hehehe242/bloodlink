<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            // Replaced default "name" with strict first and last names
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            
            // Randomly assigns roles (weighted towards standard clients)
            'role' => fake()->randomElement(['client', 'client', 'rider', 'hospital']),
            
            // Medical & Location Data
            'gender' => fake()->randomElement(['Male', 'Female']),
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'O+', 'O-', 'AB+', 'AB-']),
            'barangay' => fake()->randomElement(['Poblacion', 'Lumbo', 'Batangan', 'Bagontaas', 'Mailag']),
            'purok' => 'Purok ' . fake()->numberBetween(1, 15),
            'contact_number' => '09' . fake()->numerify('#########'),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}