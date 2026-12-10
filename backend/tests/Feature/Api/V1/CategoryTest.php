<?php

it('returns all categories', function () {
    $beach = createCategory('Beach');
    $city = createCategory('City Tours');

    $response = $this->getJson('/api/v1/categories');

    $response
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['id' => $beach->id, 'name' => 'Beach'])
        ->assertJsonFragment(['id' => $city->id, 'name' => 'City Tours']);
});

it('returns json errors for api routes without an accept header', function () {
    $this->get('/api/v1/packages/does-not-exist')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('rate limits api requests', function () {
    for ($attempt = 0; $attempt < 60; $attempt++) {
        $this->getJson('/api/v1/categories')->assertOk();
    }

    $this->getJson('/api/v1/categories')->assertStatus(429);
});
