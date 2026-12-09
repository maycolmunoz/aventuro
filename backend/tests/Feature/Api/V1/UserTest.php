<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('returns 401 when showing the profile without a token', function () {
    $this->getJson('/api/v1/users')->assertUnauthorized();
});

it('returns 401 when updating the profile without a token', function () {
    $this->putJson('/api/v1/users', [])->assertUnauthorized();
});

it('returns the authenticated user profile', function () {
    $user = User::factory()->create([
        'phone' => '1234567890',
        'address' => '123 Main St',
    ]);

    $response = $this->withToken(loginToken($user))->getJson('/api/v1/users');

    $response
        ->assertOk()
        ->assertJsonPath('id', $user->id)
        ->assertJsonPath('email', $user->email)
        ->assertJsonPath('phone', '1234567890')
        ->assertJsonPath('address', '123 Main St')
        ->assertJsonMissingPath('password');
});

it('updates the profile with a full payload', function () {
    $user = User::factory()->create();

    $response = $this->withToken(loginToken($user))->putJson('/api/v1/users', [
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'phone' => '0987654321',
        'address' => 'New Address',
    ]);

    $response->assertOk();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'phone' => '0987654321',
        'address' => 'New Address',
    ]);
});

it('updates only the provided profile fields', function () {
    $user = User::factory()->create([
        'phone' => '1234567890',
        'address' => 'Old Address',
    ]);

    $this->withToken(loginToken($user))
        ->patchJson('/api/v1/users', ['name' => 'Patched Name'])
        ->assertOk();

    $user->refresh();

    expect($user->name)->toBe('Patched Name')
        ->and($user->phone)->toBe('1234567890')
        ->and($user->address)->toBe('Old Address');
});

it('allows keeping the current email', function () {
    $user = User::factory()->create();

    $this->withToken(loginToken($user))->putJson('/api/v1/users', [
        'name' => $user->name,
        'email' => $user->email,
    ])->assertOk();
});

it('rejects an email used by another user', function () {
    $user = User::factory()->create();
    User::factory()->create(['email' => 'taken@example.com']);

    $response = $this->withToken(loginToken($user))->putJson('/api/v1/users', [
        'name' => $user->name,
        'email' => 'taken@example.com',
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('does not update the password through the profile endpoint', function () {
    $user = User::factory()->create();

    $this->withToken(loginToken($user))->patchJson('/api/v1/users', [
        'name' => 'Patched Name',
        'password' => 'new-password',
    ])->assertOk();

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('rejects a full update without required fields', function () {
    $user = User::factory()->create();

    $response = $this->withToken(loginToken($user))->putJson('/api/v1/users', []);

    $response->assertUnprocessable()->assertJsonValidationErrors(['name', 'email']);
});
