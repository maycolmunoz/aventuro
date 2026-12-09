<?php

use App\Models\Category;
use App\Models\Package;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

function loginToken(User $user): string
{
    return test()
        ->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
        ->assertOk()
        ->json('token');
}

function createSuperAdmin(): User
{
    test()->artisan('launch:permissions')->assertSuccessful();

    $admin = User::factory()->create();
    $admin->assignRole(Role::findByName('Super Admin', 'moonshine'));

    return $admin;
}

function createCategory(string $name = 'Beach'): Category
{
    return Category::create([
        'name' => $name,
        'description' => "{$name} packages",
    ]);
}

/**
 * @param  array<string, mixed>  $attributes
 */
function createPackage(Category $category, array $attributes = []): Package
{
    return Package::factory()->create([
        'category_id' => $category->id,
        ...$attributes,
    ]);
}
