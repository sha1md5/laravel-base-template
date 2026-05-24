<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Rules\SupportedLocale;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateLocaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            // app() not $this->container — Scribe instantiates FormRequests outside an HTTP scope.
            'locale' => ['required', 'string', app(SupportedLocale::class)],
        ];
    }
}
