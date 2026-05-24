<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

final readonly class AuthService
{
    public function attemptLogin(string $email, string $password): ?User
    {
        $user = User::whereBlind('email', 'email_index', $email)->first();

        if ($user === null || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function attemptAdminLogin(string $email, string $password): ?User
    {
        $user = $this->attemptLogin($email, $password);

        if ($user === null || !$user->hasRole(Role::Admin)) {
            return null;
        }

        return $user;
    }
}
