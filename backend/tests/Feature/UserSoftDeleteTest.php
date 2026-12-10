<?php

use App\Models\Booking;
use App\Models\User;

it('soft deletes users and keeps their bookings', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->create(['user_id' => $user->id]);

    $user->delete();

    $this->assertDatabaseHas('users', ['id' => $user->id]);
    $this->assertDatabaseHas('bookings', ['id' => $booking->id]);

    expect($user->trashed())->toBeTrue();
});
