<?php

use Illuminate\Support\Facades\Schema;

it('creates indexes for frequent admin and catalog queries', function () {
    expect(Schema::hasIndex('bookings', 'bookings_status_index'))->toBeTrue()
        ->and(Schema::hasIndex('packages', 'packages_price_index'))->toBeTrue();
});
