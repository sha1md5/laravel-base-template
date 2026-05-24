<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Docs\Attributes\Description;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

final class AuthController extends Controller
{
    private const string DEFAULT_DEVICE_NAME = 'api';

    public function __construct(private readonly AuthService $auth)
    {
    }

    public function login(LoginRequest $request): Response
    {
        $validated = $request->validated();

        $user = $this->auth->attemptLogin($validated['email'], $validated['password']);

        if ($user === null) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $token = $user->createToken($validated['device_name'] ?? self::DEFAULT_DEVICE_NAME)->plainTextToken;

        return response()->json([
            'user'       => new UserResource($user),
            'token'      => $token,
            'token_type' => 'Bearer',
            'message'    => __('api.token_warning'),
        ], Response::HTTP_CREATED);
    }

    #[Description('Revoke the current bearer token. Other tokens belonging to the same user are left untouched.')]
    public function logout(Request $request): Response
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->currentAccessToken()->delete();

        return response()->noContent();
    }
}
