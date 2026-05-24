<?php

declare(strict_types=1);

use App\Enums\Role;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

it('renders the login page for guests', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee(__('admin.sign_in_button'));
});

it('redirects already-authenticated users away from login', function () {
    $admin = User::factory()->withRole(Role::Admin->value)->create();

    $this->actingAs($admin)
        ->get(route('admin.login'))
        ->assertRedirect(route('admin.dashboard'));
});

it('signs in an admin with valid credentials', function () {
    $admin = User::factory()->withRole(Role::Admin->value)->withPassword('secret')->create();

    $this->from(route('admin.login'))
        ->post(route('admin.login.attempt'), [
            'email'    => $admin->email,
            'password' => 'secret',
        ])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

it('refuses non-admin users on the admin login surface', function () {
    $user = User::factory()->withRole(Role::User->value)->withPassword('secret')->create();

    $this->from(route('admin.login'))
        ->post(route('admin.login.attempt'), [
            'email'    => $user->email,
            'password' => 'secret',
        ])
        ->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('rejects invalid passwords', function () {
    $admin = User::factory()->withRole(Role::Admin->value)->withPassword('correct')->create();

    $this->from(route('admin.login'))
        ->post(route('admin.login.attempt'), [
            'email'    => $admin->email,
            'password' => 'wrong',
        ])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('renders the dashboard for admins', function () {
    $admin = User::factory()->withRole(Role::Admin->value)->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();
});

it('forbids non-admins from the dashboard', function () {
    $user = User::factory()->withRole(Role::User->value)->create();

    $this->actingAs($user)
        ->get(route('admin.dashboard'))
        ->assertStatus(Response::HTTP_FORBIDDEN);
});

it('logs out an authenticated user', function () {
    $admin = User::factory()->withRole(Role::Admin->value)->create();

    $this->actingAs($admin)
        ->post(route('admin.logout'))
        ->assertRedirect(route('admin.login'));

    $this->assertGuest();
});
