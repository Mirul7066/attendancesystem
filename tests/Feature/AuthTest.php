<?php

use App\Models\User;

it('shows the login page to guests', function () {
    $this->get('/login')->assertOk()->assertSee('Log in');
});

it('redirects guests to the login page', function () {
    $this->get('/attendance')->assertRedirect('/login');
});

it('logs in an active user', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('blocks deactivated users from logging in', function () {
    $user = User::factory()->inactive()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('does not offer public registration', function () {
    $this->get('/register')->assertNotFound();
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())
        ->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
});

it('sends each role to the right dashboard', function (string $state, string $expectedRoute) {
    $user = User::factory()->{$state}()->create();

    $this->actingAs($user)->get('/dashboard')->assertRedirect(route($expectedRoute));
})->with([
    'staff' => ['staff', 'attendance.index'],
    'hr' => ['hr', 'reports.index'],
    'admin' => ['admin', 'reports.index'],
]);
