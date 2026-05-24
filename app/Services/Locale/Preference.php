<?php

declare(strict_types=1);

namespace App\Services\Locale;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Cookie;

final readonly class Preference
{
    public function persist(string $locale, ?Authenticatable $user): ?User
    {
        Cookie::queue(cookie()->forever(Registry::COOKIE, $locale));

        if (!$user instanceof User) {
            return null;
        }

        if ($user->locale !== $locale) {
            $user->forceFill(['locale' => $locale])->saveQuietly();
        }

        // fresh() drops accessor caches (locale_meta etc.) so callers can serialise immediately.
        return $user->fresh();
    }
}
