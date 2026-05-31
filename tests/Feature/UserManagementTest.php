<?php

use App\Models\Role;
use App\Models\User;

beforeEach(function () {
    Role::insert([
        ['name' => 'admin'],
        ['name' => 'it_staff'],
        ['name' => 'management'],
    ]);
});

function admin(): User
{
    return User::factory()->create(['role_id' => Role::where('name', 'admin')->value('id')]);
}

// ── Store ────────────────────────────────────────────────────

test('admin can create a user', function () {
    $roleId = Role::where('name', 'it_staff')->value('id');

    $this->actingAs(admin())
        ->post('/users', [
            'name'     => 'Jane Doe',
            'email'    => 'jane@example.com',
            'password' => 'secret123',
            'role_id'  => $roleId,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
});

test('user store validates unique email', function () {
    $existing = User::factory()->create([
        'email'   => 'taken@example.com',
        'role_id' => Role::where('name', 'it_staff')->value('id'),
    ]);

    $this->actingAs(admin())
        ->post('/users', [
            'name'     => 'Another',
            'email'    => 'taken@example.com',
            'password' => 'secret123',
            'role_id'  => $existing->role_id,
        ])
        ->assertSessionHasErrors('email');
});

test('user store rejects short password', function () {
    $this->actingAs(admin())
        ->post('/users', [
            'name'     => 'Joe',
            'email'    => 'joe@example.com',
            'password' => 'short',
            'role_id'  => Role::where('name', 'it_staff')->value('id'),
        ])
        ->assertSessionHasErrors('password');
});

// ── Update ───────────────────────────────────────────────────

test('admin can update a user', function () {
    $target = User::factory()->create([
        'role_id' => Role::where('name', 'it_staff')->value('id'),
    ]);

    $this->actingAs(admin())
        ->put("/users/{$target->id}", [
            'name'    => 'Updated Name',
            'email'   => $target->email,
            'role_id' => $target->role_id,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => 'Updated Name']);
});

// ── Destroy ──────────────────────────────────────────────────

test('admin can delete a user', function () {
    $target = User::factory()->create([
        'role_id' => Role::where('name', 'it_staff')->value('id'),
    ]);

    $this->actingAs(admin())
        ->delete("/users/{$target->id}")
        ->assertRedirect();

    $this->assertDatabaseMissing('users', ['id' => $target->id]);
});

// ── Access ───────────────────────────────────────────────────

test('it_staff cannot create users', function () {
    $staff = User::factory()->create([
        'role_id' => Role::where('name', 'it_staff')->value('id'),
    ]);

    $this->actingAs($staff)
        ->post('/users', [
            'name'     => 'X',
            'email'    => 'x@x.com',
            'password' => 'password1',
            'role_id'  => $staff->role_id,
        ])
        ->assertForbidden();
});
