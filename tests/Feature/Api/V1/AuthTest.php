<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

it('issues a bearer token on valid credentials', function () {
    $user = User::factory()->withPassword('secret-pass')->create();

    $this->postJson(route('api.v1.auth.login'), [
        'email'    => $user->email,
        'password' => 'secret-pass',
    ])
        ->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'user' => ['name', 'email', 'locale' => ['code', 'flag', 'name']],
            'token',
            'token_type',
            'message',
        ])
        ->assertJsonPath('token_type', 'Bearer');

    expect($user->fresh()->tokens()->count())->toBe(1);
});

it('respects the device_name when provided', function () {
    $user = User::factory()->withPassword('secret')->create();

    $this->postJson(route('api.v1.auth.login'), [
        'email'       => $user->email,
        'password'    => 'secret',
        'device_name' => 'integration-tests',
    ])->assertCreated();

    expect($user->fresh()->tokens()->first()->name)->toBe('integration-tests');
});

it('rejects invalid credentials with a validation error', function () {
    $user = User::factory()->withPassword('correct')->create();

    $this->postJson(route('api.v1.auth.login'), [
        'email'    => $user->email,
        'password' => 'wrong',
    ])
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors('email');
});

it('validates required fields', function () {
    $this->postJson(route('api.v1.auth.login'), [])
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors(['email', 'password']);
});

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson(route('api.v1.auth.logout'))
        ->assertStatus(Response::HTTP_NO_CONTENT);
});

it('rejects logout without authentication', function () {
    $this->postJson(route('api.v1.auth.logout'))
        ->assertStatus(Response::HTTP_UNAUTHORIZED);
});
