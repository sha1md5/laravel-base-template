<?php

declare(strict_types=1);

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

it('returns the authenticated user envelope', function () {
    $user = User::factory()->withLocale('en')->create();
    Sanctum::actingAs($user);

    $this->getJson(route('api.v1.user.me'))
        ->assertOk()
        ->assertJsonStructure(['data' => ['name', 'email', 'locale' => ['code', 'flag', 'name']]])
        ->assertJsonPath('data.email', $user->email)
        ->assertJsonPath('data.locale.code', 'en');
});

it('rejects me without authentication', function () {
    $this->getJson(route('api.v1.user.me'))
        ->assertStatus(Response::HTTP_UNAUTHORIZED);
});

it('updates the user locale', function () {
    $user = User::factory()->withLocale('en')->create();
    Sanctum::actingAs($user);

    $this->patchJson(route('api.v1.user.locale.update'), ['locale' => 'pt'])
        ->assertOk()
        ->assertJsonPath('user.locale.code', 'pt');

    expect($user->fresh()->locale)->toBe('pt');
});

it('rejects unsupported locale codes', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->patchJson(route('api.v1.user.locale.update'), ['locale' => 'xx'])
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors('locale');
});

it('rejects locale updates without authentication', function () {
    $this->patchJson(route('api.v1.user.locale.update'), ['locale' => 'en'])
        ->assertStatus(Response::HTTP_UNAUTHORIZED);
});
