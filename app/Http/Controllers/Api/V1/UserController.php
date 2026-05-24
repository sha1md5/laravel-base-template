<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateLocaleRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Services\Locale\Preference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserController extends Controller
{
    public function __construct(private readonly Preference $preference)
    {
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function updateLocale(UpdateLocaleRequest $request): JsonResponse
    {
        $user = $this->preference->persist($request->validated()['locale'], $request->user());

        return response()->json(['user' => new UserResource($user)]);
    }
}
