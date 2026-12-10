<?php

use App\Models\Booking;
use App\Models\Category;
use App\Models\Package;

it('creates models from factories without pre-existing records', function () {
    expect(Package::factory()->create())->toBeInstanceOf(Package::class)
        ->and(Category::factory()->create())->toBeInstanceOf(Category::class)
        ->and(Booking::factory()->create())->toBeInstanceOf(Booking::class);
});

it('calculates the booking total when creating it from the factory', function () {
    $package = Package::factory()->create(['price' => 2500]);

    $booking = Booking::factory()->create([
        'package_id' => $package->id,
        'quantity' => 2,
    ]);

    expect($booking->total)->toBe(5000);
});
