<?php

declare(strict_types=1);

namespace App\Services\Locale;

use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Http\Request;

final readonly class Resolver
{
    public function __construct(private Registry $registry)
    {
    }

    public function resolve(Request $request): string
    {
        foreach ($this->candidates($request) as $candidate) {
            $short = $this->toShort($candidate);

            if ($short !== null && $this->registry->isSupported($short)) {
                return $short;
            }
        }

        return $this->registry->default();
    }

    /**
     * Priority: ?locale param → user pref → cookie → Accept-Language.
     *
     * @return iterable<int, string>
     */
    private function candidates(Request $request): iterable
    {
        $explicit = $request->input('locale');

        if (is_string($explicit)) {
            yield $explicit;
        }

        $user = $request->user();

        if ($user instanceof HasLocalePreference) {
            $pref = $user->preferredLocale();

            if (is_string($pref)) {
                yield $pref;
            }
        }

        $cookie = $request->cookie(Registry::COOKIE);

        if (is_string($cookie)) {
            yield $cookie;
        }

        foreach ($request->getLanguages() as $language) {
            if ($language !== '') {
                yield $language;
            }
        }
    }

    private function toShort(string $candidate): ?string
    {
        $short = strtolower(substr($candidate, 0, 2));

        return strlen($short) === 2 && ctype_alpha($short) ? $short : null;
    }
}
