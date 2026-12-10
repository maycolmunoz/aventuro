<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Support\Carbon;

it('returns 401 when listing bookings without a token', function () {
    $this->getJson('/api/v1/bookings')->assertUnauthorized();
});

it('returns 401 when creating a booking without a token', function () {
    $this->postJson('/api/v1/bookings', [])->assertUnauthorized();
});

it('returns only the authenticated user bookings', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $package = createPackage(createCategory());

    $booking = Booking::factory()->create([
        'user_id' => $user->id,
        'package_id' => $package->id,
    ]);
    Booking::factory()->create([
        'user_id' => $other->id,
        'package_id' => $package->id,
    ]);

    $response = $this->withToken(loginToken($user))->getJson('/api/v1/bookings');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'list')
        ->assertJsonPath('list.0.id', $booking->id)
        ->assertJsonPath('list.0.package.id', $package->id);
});

it('creates a booking with the base price when there is no offer', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 2500]);
    $travelDate = now()->addWeek()->toDateString();

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => $travelDate,
        'quantity' => 3,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ]);

    $response->assertCreated();

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'package_id' => $package->id,
        'travel_date' => $travelDate,
        'quantity' => 3,
        'phone' => '1234567890',
        'address' => '123 Main St',
        'total' => 7500,
    ]);
});

it('applies an active offer to the booking total', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 2000]);

    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 25,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]);

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 2,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ]);

    $response->assertCreated();

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'package_id' => $package->id,
        'quantity' => 2,
        'total' => 3000,
    ]);
});

it('ignores an expired offer when calculating the booking total', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 2000]);

    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 50,
        'start_date' => now()->subMonth(),
        'end_date' => now()->subDay(),
    ]);

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 2,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ]);

    $response->assertCreated();

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'package_id' => $package->id,
        'quantity' => 2,
        'total' => 4000,
    ]);
});

it('applies a one hundred percent offer to the booking total', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 2000]);

    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 100,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]);

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 2,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ]);

    $response->assertCreated();

    $this->assertDatabaseHas('bookings', [
        'user_id' => $user->id,
        'package_id' => $package->id,
        'quantity' => 2,
        'total' => 0,
    ]);
});

it('rejects a booking without required fields', function () {
    $user = User::factory()->create();

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', []);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['package_id', 'travel_date', 'quantity', 'phone', 'address']);

    $this->assertDatabaseCount('bookings', 0);
});

it('rejects invalid booking data', function (array $overrides, string $field) {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 1000]);

    $payload = [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 2,
        'phone' => '1234567890',
        'address' => '123 Main St',
        ...$overrides,
    ];

    $response = $this->withToken(loginToken($user))->postJson('/api/v1/bookings', $payload);

    $response->assertUnprocessable()->assertJsonValidationErrors($field);

    $this->assertDatabaseCount('bookings', 0);
})->with([
    'package does not exist' => [['package_id' => 999999], 'package_id'],
    'travel date in the past' => [['travel_date' => now()->subDay()->toDateString()], 'travel_date'],
    'travel date beyond one year' => [['travel_date' => now()->addYear()->addDay()->toDateString()], 'travel_date'],
    'quantity below minimum' => [['quantity' => 0], 'quantity'],
    'quantity above limit' => [['quantity' => 51], 'quantity'],
    'phone too short' => [['phone' => '123'], 'phone'],
    'phone too long' => [['phone' => '1234567890123456'], 'phone'],
    'address too long' => [['address' => str_repeat('a', 256)], 'address'],
]);

it('rounds the discounted booking total to the nearest integer', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 1001]);

    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 50,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]);

    $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 1,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ])->assertCreated();

    $this->assertDatabaseHas('bookings', ['total' => 501]);
});

it('applies an offer through the end of its last day', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory(), ['price' => 1000]);

    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 10,
        'start_date' => now()->subDay(),
        'end_date' => now()->toDateString(),
    ]);

    $this->withToken(loginToken($user))->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => now()->addWeek()->toDateString(),
        'quantity' => 1,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ])->assertCreated();

    $this->assertDatabaseHas('bookings', ['total' => 900]);
});

it('formats the travel date in english for the client', function () {
    $user = User::factory()->create();
    $package = createPackage(createCategory());
    $travelDate = now()->addWeek();

    $token = loginToken($user);

    $this->withToken($token)->postJson('/api/v1/bookings', [
        'package_id' => $package->id,
        'travel_date' => $travelDate->toDateString(),
        'quantity' => 1,
        'phone' => '1234567890',
        'address' => '123 Main St',
    ])->assertCreated();

    $this->withToken($token)->getJson('/api/v1/bookings')
        ->assertOk()
        ->assertJsonPath('list.0.travel_date', $travelDate->format('l, F j, Y'));
});

it('casts the booking status to an enum and the travel date to a date', function () {
    $booking = Booking::factory()->create([
        'user_id' => User::factory()->create()->id,
        'package_id' => createPackage(createCategory())->id,
    ]);

    expect($booking->status)->toBeInstanceOf(BookingStatus::class)
        ->and($booking->travel_date)->toBeInstanceOf(Carbon::class);
});

it('casts offer dates to dates', function () {
    $offer = Offer::factory()->create([
        'package_id' => createPackage(createCategory())->id,
    ]);

    expect($offer->start_date)->toBeInstanceOf(Carbon::class)
        ->and($offer->end_date)->toBeInstanceOf(Carbon::class);
});
