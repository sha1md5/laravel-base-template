<?php

declare(strict_types=1);

namespace App\Services\Locale;

final readonly class Registry
{
    public const string COOKIE = 'locale';

    /** @var array<string, array{flag: string, name: string}> */
    private const array META = [
        'cs' => ['flag' => '🇨🇿', 'name' => 'Čeština'],
        'da' => ['flag' => '🇩🇰', 'name' => 'Dansk'],
        'de' => ['flag' => '🇩🇪', 'name' => 'Deutsch'],
        'el' => ['flag' => '🇬🇷', 'name' => 'Ελληνικά'],
        'en' => ['flag' => '🇬🇧', 'name' => 'English'],
        'es' => ['flag' => '🇪🇸', 'name' => 'Español'],
        'fi' => ['flag' => '🇫🇮', 'name' => 'Suomi'],
        'fr' => ['flag' => '🇫🇷', 'name' => 'Français'],
        'hu' => ['flag' => '🇭🇺', 'name' => 'Magyar'],
        'it' => ['flag' => '🇮🇹', 'name' => 'Italiano'],
        'nb' => ['flag' => '🇳🇴', 'name' => 'Norsk'],
        'nl' => ['flag' => '🇳🇱', 'name' => 'Nederlands'],
        'pl' => ['flag' => '🇵🇱', 'name' => 'Polski'],
        'pt' => ['flag' => '🇵🇹', 'name' => 'Português'],
        'ro' => ['flag' => '🇷🇴', 'name' => 'Română'],
        'ru' => ['flag' => '🇷🇺', 'name' => 'Русский'],
        'sr' => ['flag' => '🇷🇸', 'name' => 'Српски'],
        'sv' => ['flag' => '🇸🇪', 'name' => 'Svenska'],
        'tr' => ['flag' => '🇹🇷', 'name' => 'Türkçe'],
        'uk' => ['flag' => '🇺🇦', 'name' => 'Українська'],
    ];

    /** @param list<string> $available */
    public function __construct(
        private array $available,
        private string $default,
        private string $fallback,
    ) {
    }

    /** @return array<string, array{flag: string, name: string}> */
    public function available(): array
    {
        return array_intersect_key(self::META, array_flip($this->available));
    }

    /** @return list<string> */
    public function availableCodes(): array
    {
        return array_values(array_intersect($this->available, array_keys(self::META)));
    }

    public function default(): string
    {
        return $this->default;
    }

    public function fallback(): string
    {
        return $this->fallback;
    }

    public function isSupported(string $locale): bool
    {
        return array_key_exists($locale, $this->available());
    }

    public function resolveOrFallback(?string $locale): string
    {
        return $locale !== null && $this->isSupported($locale)
            ? $locale
            : $this->fallback;
    }

    /** @return ?array{flag: string, name: string} */
    public function meta(string $code): ?array
    {
        return self::META[$code] ?? null;
    }
}
