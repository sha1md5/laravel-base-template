<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Services\Locale\Registry as LocaleRegistry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    public const string DEFAULT_PASSWORD = 'password';

    protected static ?string $passwordHash = null;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$passwordHash ??= Hash::make(self::DEFAULT_PASSWORD),
            'locale'            => fake()->randomElement(app(LocaleRegistry::class)->availableCodes()),
            'remember_token'    => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function withPassword(string $password): static
    {
        return $this->state(fn () => ['password' => Hash::make($password)]);
    }

    public function withLocale(?string $locale): static
    {
        return $this->state(fn () => ['locale' => $locale]);
    }

    public function withRole(string $role): static
    {
        return $this->afterCreating(fn (User $user) => $user->assignRole($role));
    }
}
