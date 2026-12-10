<?php

use App\Http\Filters\PackageFilter;
use App\Models\Item;
use App\Models\Offer;
use App\Models\Package;
use Illuminate\Http\Request;

it('paginates packages with nine per page', function () {
    $category = createCategory();

    Package::factory()->count(10)->create(['category_id' => $category->id]);

    $response = $this->getJson('/api/v1/packages');

    $response
        ->assertOk()
        ->assertJsonCount(9, 'list')
        ->assertJsonPath('meta.per_page', 9)
        ->assertJsonPath('meta.total', 10);
});

it('filters packages by category', function () {
    $beach = createCategory('Beach');
    $city = createCategory('City Tours');
    createPackage($beach);
    createPackage($city);

    $response = $this->getJson("/api/v1/packages?categoryId[eq]={$beach->id}");

    $response
        ->assertOk()
        ->assertJsonCount(1, 'list')
        ->assertJsonPath('list.0.category', 'Beach');
});

it('filters packages by price range', function () {
    $category = createCategory();
    createPackage($category, ['title' => 'Cheap', 'price' => 1000]);
    createPackage($category, ['title' => 'Mid', 'price' => 5000]);
    createPackage($category, ['title' => 'Expensive', 'price' => 9000]);

    $response = $this->getJson('/api/v1/packages?price[gt]=2000&price[lt]=8000');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'list')
        ->assertJsonPath('list.0.title', 'Mid');
});

it('searches packages by title, description or country', function (string $term, string $expectedTitle) {
    $category = createCategory();
    createPackage($category, [
        'title' => 'Beach Paradise',
        'description' => 'Sunny coast',
        'country_code' => 'MX',
    ]);
    createPackage($category, [
        'title' => 'Mountain Escape',
        'description' => 'Andes trek',
        'country_code' => 'PE',
    ]);

    $response = $this->getJson('/api/v1/packages?q='.$term);

    $response
        ->assertOk()
        ->assertJsonCount(1, 'list')
        ->assertJsonPath('list.0.title', $expectedTitle);
})->with([
    'title' => ['Beach', 'Beach Paradise'],
    'description' => ['Andes', 'Mountain Escape'],
    'country' => ['Mexico', 'Beach Paradise'],
]);

it('filters packages by country code', function () {
    $category = createCategory();
    createPackage($category, ['title' => 'Mexico', 'country_code' => 'MX']);
    createPackage($category, ['title' => 'Peru', 'country_code' => 'PE']);

    $this->getJson('/api/v1/packages?countryCode[eq]=MX')
        ->assertOk()
        ->assertJsonCount(1, 'list')
        ->assertJsonPath('list.0.title', 'Mexico');
});

it('returns a package by slug with its items and offer', function () {
    $category = createCategory();
    $package = createPackage($category, [
        'slug' => 'beach-paradise',
        'title' => 'Beach Paradise',
        'price' => 1000,
    ]);

    Item::factory()->for($package)->count(2)->create();
    Offer::factory()->create([
        'package_id' => $package->id,
        'discount' => 20,
        'start_date' => now()->subDay(),
        'end_date' => now()->addDay(),
    ]);

    $response = $this->getJson('/api/v1/packages/beach-paradise');

    $response
        ->assertOk()
        ->assertJsonPath('package.slug', 'beach-paradise')
        ->assertJsonPath('package.category', 'Beach')
        ->assertJsonCount(2, 'package.items')
        ->assertJsonPath('package.offer.discount', 20)
        ->assertJsonPath('package.priced', 800);
});

it('returns a null offer when the package has no offer', function () {
    $category = createCategory();
    createPackage($category, ['slug' => 'no-offer']);

    $response = $this->getJson('/api/v1/packages/no-offer');

    $response
        ->assertOk()
        ->assertJsonStructure(['package' => ['offer', 'priced']])
        ->assertJsonPath('package.offer', null)
        ->assertJsonPath('package.priced', null);
});

it('returns the country and its map coordinates', function () {
    $category = createCategory();
    createPackage($category, ['slug' => 'mexico', 'country_code' => 'MX']);

    $country = config('countries.MX');

    $response = $this->getJson('/api/v1/packages/mexico');

    $response
        ->assertOk()
        ->assertJsonPath('package.country', $country['name'])
        ->assertJsonPath('package.country_code', 'MX')
        ->assertJsonPath('package.latitude', $country['latitude'])
        ->assertJsonPath('package.longitude', $country['longitude'])
        ->assertJsonMissingPath('package.destination');
});

it('returns 404 for an unknown package slug', function () {
    $this->getJson('/api/v1/packages/does-not-exist')->assertNotFound();
});

it('rejects a non-string search term', function () {
    $this->getJson('/api/v1/packages?q[]=beach')
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('rejects a search term longer than one hundred characters', function () {
    $this->getJson('/api/v1/packages?q='.str_repeat('a', 101))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('q');
});

it('ignores malformed filter values instead of failing', function () {
    $category = createCategory();
    createPackage($category);

    $this->getJson('/api/v1/packages?price[gt][]=1')
        ->assertOk()
        ->assertJsonCount(1, 'list');

    $request = Request::create('/api/v1/packages', 'GET', ['price' => ['gt' => [1]]]);

    expect((new PackageFilter)->transform($request))->toBe([]);
});

it('returns all packages when the search term is blank', function () {
    $category = createCategory();
    createPackage($category);

    $this->getJson('/api/v1/packages?q=%20')
        ->assertOk()
        ->assertJsonCount(1, 'list');
});
