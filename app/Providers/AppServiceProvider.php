<?php

declare(strict_types=1);

namespace App\Providers;

use App\Docs\InjectBackLinkIntoScribe;
use App\Enums\Role;
use App\Services\Locale\Registry as LocaleRegistry;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Knuckles\Scribe\Scribe;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(LocaleRegistry::class, fn () => new LocaleRegistry(
            available: array_values(array_filter(
                (array) config('app.available_locales', ['en']),
                'is_string',
            )),
            default: (string) config('app.locale', 'en'),
            fallback: (string) config('app.fallback_locale', 'en'),
        ));
    }

    public function boot(): void
    {
        // Super-admin bypass: any user with the admin role passes every Gate.
        Gate::before(fn ($user, string $ability) => $user->hasRole(Role::Admin) ? true : null);

        $this->bootRateLimiters();
        $this->bootScribe();
    }

    private function bootRateLimiters(): void
    {
        // Two layers: tight per email+ip pair (targeted brute-force), looser per
        // ip alone (distributed credential stuffing from one host).
        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower((string) $request->input('email', ''));
            $ip = (string) $request->ip();

            return [
                Limit::perMinute(5)->by($email . '|' . $ip),
                Limit::perMinute(20)->by($ip),
            ];
        });
    }

    private function bootScribe(): void
    {
        if (!class_exists(Scribe::class) || $this->app->runningUnitTests()) {
            return;
        }

        config([
            'scribe.description'     => __('scribe.docs.description'),
            'scribe.intro_text'      => __('scribe.docs.intro'),
            'scribe.auth.extra_info' => __('scribe.docs.auth_extra_info'),
        ]);

        Scribe::afterGenerating(app(InjectBackLinkIntoScribe::class));
    }
}
