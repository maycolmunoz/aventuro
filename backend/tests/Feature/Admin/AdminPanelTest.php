<?php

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
        ->assertOk();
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
            'slug',
            'description',
            'destination',
            'duration',
            'price',
            'image',
        ], null, 'package-resource');
});
