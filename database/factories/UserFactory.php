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
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user',
            'is_vip' => false,
            'wallet_balance' => 100000.00,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'admin',
            'is_vip' => true,
        ]);
    }

    public function creator(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => 'creator',
        ]);
    }

    public function vip(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_vip' => true,
            'vip_plan' => 'Paket Wasgitel (3 Bulan)',
            'vip_expires_at' => now()->addDays(90),
        ]);
    }
}
