<?php

use App\Models\User;

it('authenticates users with valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', $user->email)
        ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);

    expect($response->json('token'))->toBeString();
});

it('returns 401 when the password is invalid', function () {
    $user = User::factory()->create();

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertUnauthorized()->assertJson(['error' => 'Unauthorized']);

    $this->assertGuest('api');
});

it('rejects login without credentials', function () {
    $this->postJson('/api/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

it('rate limits login after five failed attempts', function () {
    $user = User::factory()->create();

    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertUnauthorized();
    }

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

it('logs out and invalidates the token', function () {
    $user = User::factory()->create();

    $token = loginToken($user);

    $this->withToken($token)->postJson('/api/logout')->assertOk();

    $this->withToken($token)->getJson('/api/v1/users')->assertUnauthorized();
});
