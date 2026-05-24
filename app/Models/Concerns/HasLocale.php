<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Services\Locale\Registry as LocaleRegistry;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Host model must have a nullable `locale` column and implement
 * Illuminate\Contracts\Translation\HasLocalePreference.
 *
 * @property-read ?string $locale
 * @property-read ?array{flag: string, name: string} $locale_meta
 * @property-read ?string $locale_flag
 * @property-read ?string $locale_name
 */
trait HasLocale
{
    public function preferredLocale(): ?string
    {
        return $this->locale;
    }

    /** @return Attribute<?array{flag: string, name: string}, never> */
    protected function localeMeta(): Attribute
    {
        return Attribute::get(
            fn (): ?array => $this->locale
            ? app(LocaleRegistry::class)->meta($this->locale)
            : null,
        )->shouldCache();
    }

    /** @return Attribute<?string, never> */
    protected function localeFlag(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->locale_meta['flag'] ?? null)->shouldCache();
    }

    /** @return Attribute<?string, never> */
    protected function localeName(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->locale_meta['name'] ?? null)->shouldCache();
    }
}
