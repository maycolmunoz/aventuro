<?php

namespace Tests\Feature\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_and_resource_pages_render(): void
    {
        $admin = $this->superAdmin();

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
    }

    public function test_all_resource_index_pages_render(): void
    {
        $admin = $this->superAdmin();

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
    }

    public function test_package_form_rejects_missing_fields(): void
    {
        $admin = $this->superAdmin();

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
    }

    private function superAdmin(): User
    {
        $this->artisan('launch:permissions')->assertSuccessful();

        $admin = User::factory()->create();
        $admin->assignRole(Role::findByName('Super Admin', 'moonshine'));

        return $admin;
    }
}
