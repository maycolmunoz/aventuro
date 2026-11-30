<?php

namespace App\MoonShine\Services;

use App\MoonShine\Resources\AdminResource;
use App\MoonShine\Resources\RoleResource;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;
use Sweet1s\MoonshineRBAC\Components\MenuRBAC;
use Sweet1s\MoonshineRBAC\Resource\PermissionResource;

class Launch
{
    public function getResources(): array
    {
        return [
            AdminResource::class,
            RoleResource::class,
            PermissionResource::class,
        ];
    }

    public function getMenu(): array
    {
        return MenuRBAC::menu(
            MenuGroup::make('system', [
                MenuItem::make(AdminResource::class, 'admins_title')
                    ->translatable('ui.resource'),

                MenuItem::make(RoleResource::class, 'role')
                    ->translatable('ui.resource'),

                MenuItem::make(PermissionResource::class, 'permissions')
                    ->translatable('moonshine-rbac::ui')
                    ->icon('s.shield-check'),
            ])
                ->translatable('moonshine::ui.resource')
                ->icon('m.cube')
        );
    }
}
