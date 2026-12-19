<?php

namespace Database\Factories;

use App\Models\Partenaire;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'partenaire' => Partenaire::inRandomOrder()->value('id'),
            'active' => 1,
            'role' => Role::inRandomOrder()->value('id') ?? 1,
            'lang' => fake()->randomElement([1, 2]), // 1 = fr, 2 = en
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * State matching your specific Franklin Eddy user record.
     */
    public function franklinEddy(): static
    {
        return $this->state(fn (array $attributes) => [
            'id' => 1,
            'name' => 'Franklin Eddy',
            'email' => 'franklin_eddy@ymail.com',
            'email_verified_at' => null,
            'password' => '$2y$12$7GPhsekzyvJ2xYN.1siDlu363POiajaUEqHSLP9PZFR7iWmpLtRgO',
            'partenaire' => 6,
            'active' => 1,
            'role' => 3,
            'lang' => 1,
            'remember_token' => 'UmRTUIhzrKnSXkwPww85wacriVlZt85Dp0pQY1ggNWzTBxKiEQlZci4Lvstw',
            'created_at' => '2026-12-15 09:23:42',
            'updated_at' => '2026-12-19 13:02:43',
            'deleted_at' => null,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
