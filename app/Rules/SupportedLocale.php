<?php

declare(strict_types=1);

namespace App\Rules;

use App\Services\Locale\Registry;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class SupportedLocale implements ValidationRule
{
    public function __construct(private Registry $registry)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !$this->registry->isSupported($value)) {
            $fail('validation.supported_locale')->translate();
        }
    }
}
