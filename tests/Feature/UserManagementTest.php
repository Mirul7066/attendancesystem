<?php

use App\Enums\Role;
use App\Models\User;

/**
 * @return array<string, string>
 */
function newUserPayload(array $overrides = []): array
{
    return [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'employee_id' => 'EMP-9001',
        'role' => 'staff',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
        ...$overrides,
    ];
}

it('forbids staff from managing users', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->get('/users')->assertForbidden();
    $this->actingAs($staff)->post('/users', newUserPayload())->assertForbidden();
});

it('lets hr create a staff user who can then log in', function () {
    $this->actingAs(User::factory()->hr()->create())
        ->post('/users', newUserPayload())
        ->assertRedirect('/users');

    $user = User::where('email', 'jane@example.com')->sole();
    expect($user->role)->toBe(Role::Staff);

    auth()->logout();
    $this->post('/login', ['email' => 'jane@example.com', 'password' => 'secret-password']);
    $this->assertAuthenticatedAs($user);
});

it('prevents hr from creating hr or admin users', function (string $role) {
    $this->actingAs(User::factory()->hr()->create())
        ->post('/users', newUserPayload(['role' => $role]))
        ->assertSessionHasErrors('role');

    expect(User::where('email', 'jane@example.com')->exists())->toBeFalse();
})->with(['hr', 'admin']);

it('shows hr only staff accounts', function () {
    $hr = User::factory()->hr()->create();
    $admin = User::factory()->admin()->create(['name' => 'Hidden Admin']);
    User::factory()->staff()->create(['name' => 'Visible Staff']);

    $this->actingAs($hr)->get('/users')
        ->assertOk()
        ->assertSee('Visible Staff')
        ->assertDontSee('Hidden Admin');
});

it('prevents hr from editing an admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs(User::factory()->hr()->create())
        ->get("/users/{$admin->id}/edit")
        ->assertForbidden();
});

it('lets hr deactivate a staff user', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs(User::factory()->hr()->create())
        ->put("/users/{$staff->id}", [
            'name' => $staff->name,
            'email' => $staff->email,
            'role' => 'staff',
        ])
        ->assertRedirect('/users');

    expect($staff->fresh()->is_active)->toBeFalse();
});

it('keeps the password when updating without one', function () {
    $staff = User::factory()->staff()->create();
    $originalHash = $staff->password;

    $this->actingAs(User::factory()->hr()->create())
        ->put("/users/{$staff->id}", [
            'name' => 'Renamed',
            'email' => $staff->email,
            'role' => 'staff',
            'is_active' => '1',
        ]);

    expect($staff->fresh())
        ->name->toBe('Renamed')
        ->password->toBe($originalHash);
});

it('prevents hr from deleting users', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs(User::factory()->hr()->create())
        ->delete("/users/{$staff->id}")
        ->assertForbidden();
});

it('lets admin create an hr user', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post('/users', newUserPayload(['role' => 'hr']))
        ->assertRedirect('/users');

    expect(User::where('email', 'jane@example.com')->sole()->role)->toBe(Role::Hr);
});

it('lets admin promote and delete users', function () {
    $admin = User::factory()->admin()->create();
    $hr = User::factory()->hr()->create();

    $this->actingAs($admin)->put("/users/{$hr->id}", [
        'name' => $hr->name,
        'email' => $hr->email,
        'role' => 'admin',
        'is_active' => '1',
    ]);
    expect($hr->fresh()->role)->toBe(Role::Admin);

    $this->actingAs($admin)->delete("/users/{$hr->id}")->assertRedirect('/users');
    expect(User::find($hr->id))->toBeNull();
});

it('prevents admin from demoting, deactivating or deleting themselves', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->put("/users/{$admin->id}", [
        'name' => $admin->name,
        'email' => $admin->email,
        'role' => 'staff',
    ])->assertSessionHasErrors(['role', 'is_active']);

    $this->actingAs($admin)->delete("/users/{$admin->id}")->assertForbidden();

    expect($admin->fresh())->role->toBe(Role::Admin)->is_active->toBeTrue();
});
