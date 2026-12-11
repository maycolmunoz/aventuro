<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Offer;
use App\Models\Package;
use App\Models\User;
use App\MoonShine\Resources\PackageResource;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

it('renders the admin dashboard and resource pages', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin, 'moonshine')
        ->get('/admin')
        ->assertOk()
        ->assertSee('Categories')
        ->assertSee('/admin/resource/category-resource/index-page');

    $this->actingAs($admin, 'moonshine')
        ->get('/admin/resource/category-resource/index-page')
        ->assertOk();

    $this->actingAs($admin, 'moonshine')
        ->get('/admin/resource/package-resource/form-page')
        ->assertOk()
        ->assertSee('name="country_code"', false)
        ->assertDontSee('name="destination"', false)
        ->assertSee('data-reactive-column="title"', false)
        ->assertSee('data-reactive-column="slug"', false);
});

it('shows the country name in the package index', function () {
    $admin = createSuperAdmin();
    createPackage(createCategory(), ['country_code' => 'MX']);

    $this->actingAs($admin, 'moonshine')
        ->get('/admin/resource/package-resource/index-page')
        ->assertOk()
        ->assertSee('México');
});

it('stores the country of a package from the admin form', function () {
    Storage::fake('packages');

    $admin = createSuperAdmin();
    $package = createPackage(createCategory());

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => 'MX',
            'duration' => $package->duration,
            'price' => $package->price,
            'image' => UploadedFile::fake()->image('package.jpg'),
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($package->fresh()->country_code)->toBe('MX');
});

it('generates a unique slug from the package title', function () {
    Storage::fake('packages');

    $admin = createSuperAdmin();
    $category = createCategory();
    createPackage($category, ['title' => 'Playa Paraíso', 'slug' => 'playa-paraiso']);

    $this->actingAs($admin, 'moonshine')
        ->post('/admin/resource/package-resource/crud', [
            'category_id' => $category->id,
            'title' => 'Playa Paraíso',
            'slug' => '',
            'description' => 'Un paquete de prueba',
            'country_code' => 'MX',
            'duration' => 7,
            'price' => 1000,
            'image' => UploadedFile::fake()->image('package.jpg'),
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect(Package::latest('id')->first()->slug)->toBe('playa-paraiso-1');
});

it('rejects an unknown country code', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory(), ['country_code' => 'MX']);

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => 'XX',
            'duration' => $package->duration,
            'price' => $package->price,
        ])
        ->assertSessionHasErrors('country_code', null, 'package-resource');

    expect($package->fresh()->country_code)->toBe('MX');
});

it('renders every resource index page', function () {
    $admin = createSuperAdmin();

    $resourceUris = [
        'category-resource',
        'customer-resource',
        'booking-resource',
        'package-resource',
        'offer-resource',
        'item-resource',
        'admin-resource',
        'role-resource',
        'permission-resource',
    ];

    foreach ($resourceUris as $resourceUri) {
        $this->actingAs($admin, 'moonshine')
            ->get("/admin/resource/{$resourceUri}/index-page")
            ->assertOk();
    }
});

it('rejects a package form without required fields', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin, 'moonshine')
        ->post('/admin/resource/package-resource/crud', [])
        ->assertSessionHasErrors([
            'category_id',
            'title',
            'description',
            'country_code',
            'duration',
            'price',
            'image',
        ], null, 'package-resource');
});

it('updates a booking status from the admin panel', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());
    $booking = Booking::factory()->create([
        'package_id' => $package->id,
        'status' => BookingStatus::Pending,
    ]);

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/booking-resource/crud/{$booking->id}", [
            'status' => BookingStatus::Payed->value,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($booking->fresh()->status)->toBe(BookingStatus::Payed);
});

it('renders the booking index with existing bookings', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());
    Booking::factory()->create(['package_id' => $package->id]);

    $this->actingAs($admin, 'moonshine')
        ->get('/admin/resource/booking-resource/index-page')
        ->assertOk();
});

it('marks an offer as active on its last day in the package index', function () {
    $package = createPackage(createCategory());

    Offer::factory()->create([
        'package_id' => $package->id,
        'start_date' => now()->subDay(),
        'end_date' => now()->toDateString(),
    ]);

    $resource = new PackageResource;
    $method = new ReflectionMethod($resource, 'modifyQueryBuilder');
    $result = $method->invoke($resource, Package::query())
        ->whereKey($package->id)
        ->first();

    expect($result->offer_count)->toBe(1);
});

it('creates a category from the admin panel', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin, 'moonshine')
        ->post('/admin/resource/category-resource/crud', [
            'name' => 'New Category',
            'description' => 'A new category',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->assertDatabaseHas('categories', ['name' => 'New Category']);
});

it('rejects a category name longer than the column', function () {
    $admin = createSuperAdmin();

    $this->actingAs($admin, 'moonshine')
        ->post('/admin/resource/category-resource/crud', [
            'name' => str_repeat('a', 101),
            'description' => 'Too long',
        ])
        ->assertSessionHasErrors('name', null, 'category-resource');
});

it('rejects a fractional package price on update', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => $package->country_code,
            'duration' => $package->duration,
            'price' => '1999.99',
        ])
        ->assertSessionHasErrors('price', null, 'package-resource');
});

it('rejects a non numeric package price on update', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => $package->country_code,
            'duration' => $package->duration,
            'price' => 'not-a-price',
        ])
        ->assertSessionHasErrors('price', null, 'package-resource');
});

it('keeps the current image when updating a package without a new upload', function () {
    Storage::fake('packages');
    $admin = createSuperAdmin();
    $package = createPackage(createCategory(), ['image' => '1.jpg']);

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => $package->country_code,
            'duration' => $package->duration,
            'price' => $package->price,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($package->fresh()->image)->toBe('1.jpg');
});

it('rejects svg package images', function () {
    Storage::fake('packages');
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => $package->country_code,
            'duration' => $package->duration,
            'price' => $package->price,
            'image' => UploadedFile::fake()->create('image.svg', 10, 'image/svg+xml'),
        ])
        ->assertSessionHasErrors('image', null, 'package-resource');
});

it('forbids a customer without a role from opening the admin dashboard', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer, 'moonshine')
        ->get('/admin')
        ->assertForbidden();
});

it('deletes a package that has no bookings', function () {
    $package = createPackage(createCategory());

    $package->delete();

    $this->assertModelMissing($package);
});

it('refuses to delete a package that has bookings', function () {
    $package = createPackage(createCategory());
    $booking = Booking::factory()->create(['package_id' => $package->id]);

    expect(fn () => $package->delete())->toThrow(ValidationException::class);

    $this->assertModelExists($package);
    $this->assertModelExists($booking);
});

it('does not delete a package with bookings from the admin panel', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());
    $booking = Booking::factory()->create(['package_id' => $package->id]);

    $this->actingAs($admin, 'moonshine')
        ->delete("/admin/resource/package-resource/crud/{$package->id}")
        ->assertRedirect();

    $this->assertModelExists($package);
    $this->assertModelExists($booking);
});

it('rejects a second offer for the same package', function () {
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());
    Offer::factory()->create(['package_id' => $package->id]);

    $this->actingAs($admin, 'moonshine')
        ->post('/admin/resource/offer-resource/crud', [
            'package_id' => $package->id,
            'discount' => 10,
            'date' => [
                'start_date' => now()->toDateString(),
                'end_date' => now()->addWeek()->toDateString(),
            ],
        ])
        ->assertSessionHasErrors('package_id', null, 'offer-resource');

    expect(Offer::where('package_id', $package->id)->count())->toBe(1);
});

it('rejects package images larger than two megabytes', function () {
    Storage::fake('packages');
    $admin = createSuperAdmin();
    $package = createPackage(createCategory());

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'country_code' => $package->country_code,
            'duration' => $package->duration,
            'price' => $package->price,
            'image' => UploadedFile::fake()->image('large.jpg')->size(3000),
        ])
        ->assertSessionHasErrors('image', null, 'package-resource');
});
