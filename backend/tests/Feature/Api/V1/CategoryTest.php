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
