<?php

use App\Models\Offer;
use App\Models\Package;

it('returns only countries with packages, cheapest trip first', function () {
    $cheap = Package::factory()->create([
        'country_code' => 'JP',
        'price' => 2000,
        'title' => 'Tokyo',
        'slug' => 'tokyo',
    ]);
    Package::factory()->create([
        'country_code' => 'JP',
        'price' => 3000,
        'title' => 'Kyoto',
        'slug' => 'kyoto',
    ]);
    Package::factory()->create(['country_code' => 'ZZ', 'price' => 1000]);

    Offer::factory()->create([
        'package_id' => $cheap->id,
        'discount' => 10,
        'start_date' => now()->subDay(),
        'end_date' => now()->addWeek(),
    ]);

    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.code', 'JP')
        ->assertJsonPath('0.name', 'Japón')
        ->assertJsonPath('0.packages', 2)
        ->assertJsonPath('0.from', 1800)
        ->assertJsonPath('0.featured.slug', 'tokyo')
        ->assertJsonPath('0.featured.priced', 1800);
});
