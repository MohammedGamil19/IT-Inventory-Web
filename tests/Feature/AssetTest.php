<?php

use App\Models\Asset;
use App\Models\AssetLog;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Location;
use App\Models\Role;
use App\Models\User;

beforeEach(function () {
    Role::insert([
        ['name' => 'admin'],
        ['name' => 'it_staff'],
        ['name' => 'management'],
    ]);
});

function adminUser(): User
{
    return User::factory()->create(['role_id' => Role::where('name', 'admin')->value('id')]);
}

function assetPayload(): array
{
    $category  = Category::firstOrCreate(['name' => 'Laptop']);
    $condition = Condition::firstWhere('name', 'Good') ?? Condition::create(['name' => 'Good']);
    $location  = Location::first();

    return [
        'asset_name'   => 'Dell XPS 15',
        'category_id'  => $category->id,
        'quantity'     => 3,
        'condition_id' => $condition->id,
        'location_id'  => $location->id,
        'notes'        => 'Test note',
    ];
}

// ── Create ───────────────────────────────────────────────────

test('admin can create an asset', function () {
    $admin   = adminUser();
    $payload = assetPayload();

    $this->actingAs($admin)
        ->post('/assets', $payload)
        ->assertRedirect('/assets');

    $this->assertDatabaseHas('assets', [
        'asset_name' => 'Dell XPS 15',
        'quantity'   => 3,
    ]);
});

test('creating an asset writes an audit log', function () {
    $admin   = adminUser();
    $payload = assetPayload();

    $this->actingAs($admin)->post('/assets', $payload);

    $asset = Asset::where('asset_name', 'Dell XPS 15')->first();

    $this->assertDatabaseHas('asset_logs', [
        'asset_id' => $asset->id,
        'user_id'  => $admin->id,
        'action'   => 'created asset',
    ]);
});

test('asset store validates required fields', function () {
    $this->actingAs(adminUser())
        ->post('/assets', [])
        ->assertSessionHasErrors(['asset_name', 'category_id', 'quantity', 'condition_id', 'location_id']);
});

test('asset store rejects invalid category', function () {
    $payload = assetPayload();
    $payload['category_id'] = 9999;

    $this->actingAs(adminUser())
        ->post('/assets', $payload)
        ->assertSessionHasErrors('category_id');
});

test('asset store rejects zero quantity', function () {
    $payload = assetPayload();
    $payload['quantity'] = 0;

    $this->actingAs(adminUser())
        ->post('/assets', $payload)
        ->assertSessionHasErrors('quantity');
});

// ── Logs page ────────────────────────────────────────────────

test('admin can view asset logs', function () {
    $admin = adminUser();
    $payload = assetPayload();
    $this->actingAs($admin)->post('/assets', $payload);

    $asset = Asset::first();

    $this->actingAs($admin)
        ->get("/assets/{$asset->id}/logs")
        ->assertOk()
        ->assertSee($asset->asset_name);
});

// ── Access control ───────────────────────────────────────────

test('management cannot store an asset', function () {
    $management = User::factory()->create([
        'role_id' => Role::where('name', 'management')->value('id'),
    ]);

    $this->actingAs($management)
        ->post('/assets', assetPayload())
        ->assertForbidden();
});
