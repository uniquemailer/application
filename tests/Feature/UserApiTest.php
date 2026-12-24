<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Role::firstOrCreate(['name' => 'admin']);
    Role::firstOrCreate(['name' => 'user']);
});

it('requires authentication to access users api', function () {
    app('auth')->forgetGuards();

    $this->getJson('/api/users')->assertUnauthorized();
});

it('forbids non-admin users from managing users', function () {
    $nonAdmin = User::factory()->create();
    $nonAdmin->assignRole('user');
    $targetUser = User::factory()->create();

    Sanctum::actingAs($nonAdmin);

    $this->getJson('/api/users')->assertForbidden();
    $this->postJson('/api/users', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
    ])->assertForbidden();
    $this->getJson("/api/users/{$targetUser->id}")->assertForbidden();
    $this->putJson("/api/users/{$targetUser->id}", ['name' => 'Updated'])->assertForbidden();
    $this->deleteJson("/api/users/{$targetUser->id}")->assertForbidden();
});

it('allows admin users to list users', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    User::factory()->count(2)->create();

    Sanctum::actingAs($admin);

    $this->getJson('/api/users')
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'roles'],
            ],
        ]);
});

it('allows admin users to create, show, update, and delete a user', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Sanctum::actingAs($admin);

    // Create
    $createResponse = $this->postJson('/api/users', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
        'roles' => ['user'],
    ]);

    $createResponse->assertCreated()
        ->assertJsonPath('data.name', 'Jane Doe')
        ->assertJsonPath('data.email', 'jane@example.com')
        ->assertJsonPath('data.roles', ['user']);

    $userId = $createResponse->json('data.id');

    // Show
    $this->getJson("/api/users/{$userId}")
        ->assertOk()
        ->assertJsonPath('data.email', 'jane@example.com');

    // Update
    $this->putJson("/api/users/{$userId}", [
        'name' => 'Jane Smith',
        'roles' => ['admin'],
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Jane Smith')
        ->assertJsonPath('data.roles', ['admin']);

    // Delete
    $this->deleteJson("/api/users/{$userId}")
        ->assertOk()
        ->assertJsonPath('message', 'User deleted successfully.');

    $this->assertDatabaseMissing('users', ['id' => $userId]);
});

it('validates user creation input', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    Sanctum::actingAs($admin);

    $this->postJson('/api/users', [
        'name' => '',
        'email' => $admin->email,
        'password' => 'short',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});
