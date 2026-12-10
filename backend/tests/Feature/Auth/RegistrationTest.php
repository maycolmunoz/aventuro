<?php

it('registers a new user', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('user.name', 'Test User')
        ->assertJsonPath('user.email', 'test@example.com')
        ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);

    expect($response->json('token'))->toBeString();

    $this->assertDatabaseHas('users', [
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);
});

it('rejects an email that is already registered', function () {
    $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertOk();

    $response = $this->postJson('/api/register', [
        'name' => 'Another User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors('email');

    $this->assertDatabaseCount('users', 1);
});

it('rate limits registration attempts', function () {
    for ($attempt = 0; $attempt < 10; $attempt++) {
        $this->postJson('/api/register', [])->assertUnprocessable();
    }

    $this->postJson('/api/register', [])->assertStatus(429);
});

it('rejects invalid registration data', function (array $overrides, string $field) {
    $payload = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        ...$overrides,
    ];

    $response = $this->postJson('/api/register', $payload);

    $response->assertUnprocessable()->assertJsonValidationErrors($field);

    $this->assertDatabaseCount('users', 0);
})->with([
    'invalid email' => [['email' => 'not-an-email'], 'email'],
    'weak password' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
    'password confirmation mismatch' => [['password_confirmation' => 'different'], 'password'],
]);
