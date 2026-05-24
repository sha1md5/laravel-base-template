<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateLocaleRequest;
use App\Services\Locale\Preference;
use Illuminate\Http\RedirectResponse;

final class PreferenceController extends Controller
{
    public function __construct(private readonly Preference $preference)
    {
    }

    public function updateLocale(UpdateLocaleRequest $request): RedirectResponse
    {
        $this->preference->persist($request->validated()['locale'], $request->user());

        return back();
    }
}
