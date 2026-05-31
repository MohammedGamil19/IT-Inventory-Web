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

function makeUser(string $roleName): User
{
    $role = Role::where('name', $roleName)->first();
    return User::factory()->create(['role_id' => $role->id]);
}

// ── Dashboard ────────────────────────────────────────────────

test('guests are redirected from dashboard', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

test('any authenticated user can view dashboard', function () {
    $user = makeUser('management');
    $this->actingAs($user)->get('/dashboard')->assertOk();
});

// ── Assets ───────────────────────────────────────────────────

test('guests cannot view assets', function () {
    $this->get('/assets')->assertRedirect('/login');
});

test('admin can view assets', function () {
    $this->actingAs(makeUser('admin'))->get('/assets')->assertOk();
});

test('it_staff can view assets', function () {
    $this->actingAs(makeUser('it_staff'))->get('/assets')->assertOk();
});

test('management cannot view assets', function () {
    $this->actingAs(makeUser('management'))->get('/assets')->assertForbidden();
});

// ── User management ──────────────────────────────────────────

test('admin can view users page', function () {
    $this->actingAs(makeUser('admin'))->get('/users')->assertOk();
});

test('it_staff cannot view users page', function () {
    $this->actingAs(makeUser('it_staff'))->get('/users')->assertForbidden();
});

test('management cannot view users page', function () {
    $this->actingAs(makeUser('management'))->get('/users')->assertForbidden();
});

// ── Reports ──────────────────────────────────────────────────

test('management can view reports', function () {
    $this->actingAs(makeUser('management'))->get('/reports')->assertOk();
});

test('admin cannot view management reports', function () {
    $this->actingAs(makeUser('admin'))->get('/reports')->assertForbidden();
});

// ── Admin-only pages ─────────────────────────────────────────

test('admin can view categories page', function () {
    $this->actingAs(makeUser('admin'))->get('/categories')->assertOk();
});

test('it_staff cannot view categories page', function () {
    $this->actingAs(makeUser('it_staff'))->get('/categories')->assertForbidden();
});
