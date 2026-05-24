<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Redis;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

it('rejects unauthenticated callers', function () {
    $this->getJson(route('api.health'))
        ->assertStatus(Response::HTTP_UNAUTHORIZED);
});

it('rejects non-admin callers', function () {
    $user = User::factory()->withRole(Role::User->value)->create();
    Sanctum::actingAs($user);

    $this->getJson(route('api.health'))
        ->assertStatus(Response::HTTP_FORBIDDEN);
});

it('reports ok when all checks pass', function () {
    Redis::shouldReceive('connection->ping')->andReturn('PONG');

    $admin = User::factory()->withRole(Role::Admin->value)->create();
    Sanctum::actingAs($admin);

    $this->getJson(route('api.health'))
        ->assertOk()
        ->assertJsonStructure(['status', 'checks' => ['database', 'redis'], 'timestamp'])
        ->assertJsonPath('status', 'ok')
        ->assertJsonPath('checks.database.ok', true)
        ->assertJsonPath('checks.redis.ok', true);
});

it('reports degraded when a probe throws', function () {
    Redis::shouldReceive('connection->ping')->andThrow(new RuntimeException('redis down'));

    $admin = User::factory()->withRole(Role::Admin->value)->create();
    Sanctum::actingAs($admin);

    $this->getJson(route('api.health'))
        ->assertStatus(Response::HTTP_SERVICE_UNAVAILABLE)
        ->assertJsonPath('status', 'degraded')
        ->assertJsonPath('checks.redis.ok', false);
});
