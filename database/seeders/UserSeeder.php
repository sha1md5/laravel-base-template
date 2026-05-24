<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::query()->where('guard_name', 'web')->pluck('name');
        if ($roles->isEmpty()) {
            $this->command->warn('No roles found — run RoleSeeder first.');

            return;
        }

        $locale = config('app.fallback_locale');
        $rows = [];
        foreach ($roles as $role) {
            $email = Str::slug($role) . '@localhost.test';
            if (User::whereBlind('email', 'email_index', $email)->exists()) {
                $this->command->warn("skipped {$email} (already exists)");

                continue;
            }

            $password = Str::password(12, true, true, false);
            $user = User::create([
                'email'    => $email,
                'name'     => Str::headline($role),
                'password' => $password,
                'locale'   => $locale,
            ]);

            $user->syncRoles([$role]);
            $token = $user->createToken('seeded')->plainTextToken;

            $rows[] = [$role, $email, $password, $token];
        }

        if ($rows === []) {
            $this->command->info('No new users created.');

            return;
        }

        $this->command->info('Seeded users (credentials shown ONCE — copy them now):');
        $this->command->table(['Role', 'Email', 'Password', 'Sanctum Token'], $rows);
    }
}
