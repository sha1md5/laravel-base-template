<?php

declare(strict_types=1);

use App\Models\User;

it('persists the locale for an authenticated user', function () {
    $user = User::factory()->withLocale('en')->create();

    $this->actingAs($user)
        ->from(route('admin.login'))
        ->post(route('admin.preferences.locale'), ['locale' => 'pt'])
        ->assertRedirect(route('admin.login'))
        ->assertCookie('locale', 'pt');

    expect($user->fresh()->locale)->toBe('pt');
});

it('persists the locale via cookie for guests', function () {
    $this->from(route('admin.login'))
        ->post(route('admin.preferences.locale'), ['locale' => 'pt'])
        ->assertRedirect(route('admin.login'))
        ->assertCookie('locale', 'pt');
});

it('rejects unsupported locale codes', function () {
    $this->from(route('admin.login'))
        ->post(route('admin.preferences.locale'), ['locale' => 'xx'])
        ->assertSessionHasErrors('locale');
});

it('validates that locale is required', function () {
    $this->from(route('admin.login'))
        ->post(route('admin.preferences.locale'), [])
        ->assertSessionHasErrors('locale');
});
