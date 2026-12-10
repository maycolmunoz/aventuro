<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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
        ->assertSee('data-reactive-column="title"', false)
        ->assertSee('data-reactive-column="slug"', false);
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
            'destination' => $package->destination,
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
            'destination' => 'Cancún',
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
    $package = createPackage(createCategory(), ['country_code' => null]);

    $this->actingAs($admin, 'moonshine')
        ->put("/admin/resource/package-resource/crud/{$package->id}", [
            'category_id' => $package->category_id,
            'title' => $package->title,
            'slug' => $package->slug,
            'description' => $package->description,
            'destination' => $package->destination,
            'country_code' => 'XX',
            'duration' => $package->duration,
            'price' => $package->price,
        ])
        ->assertSessionHasErrors('country_code', null, 'package-resource');

    expect($package->fresh()->country_code)->toBeNull();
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
            'destination',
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
