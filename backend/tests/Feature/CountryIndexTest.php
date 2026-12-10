<?php

use App\Models\Offer;
use App\Models\Package;

it('groups packages by country, most packages first', function () {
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
    Package::factory()->create([
        'country_code' => 'PE',
        'price' => 1000,
        'title' => 'Lima',
        'slug' => 'lima',
    ]);
    Package::factory()->create(['country_code' => 'ZZ', 'price' => 500]);

    Offer::factory()->create([
        'package_id' => $cheap->id,
        'discount' => 10,
        'start_date' => now()->subDay(),
        'end_date' => now()->addWeek(),
    ]);

    $response = $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonPath('0.code', 'JP')
        ->assertJsonPath('0.name', 'Japón')
        ->assertJsonPath('0.packages', 2)
        ->assertJsonPath('0.from', 1800)
        ->assertJsonPath('0.featured.slug', 'tokyo')
        ->assertJsonPath('0.featured.priced', 1800)
        ->assertJsonPath('1.code', 'PE')
        ->assertJsonPath('1.packages', 1);

    expect(array_keys($response->json('0.featured')))
        ->toBe(['title', 'slug', 'image', 'price', 'priced', 'duration']);
});

it('sorts countries with the same package count by name', function () {
    Package::factory()->create(['country_code' => 'PE']);
    Package::factory()->create(['country_code' => 'JP']);

    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonPath('0.code', 'JP')
        ->assertJsonPath('1.code', 'PE');
});
