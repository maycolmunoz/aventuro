<?php

namespace App\MoonShine\Services;

use App\MoonShine\Resources\BookingResource;
use App\MoonShine\Resources\CategoryResource;
use App\MoonShine\Resources\CustomerResource;
use App\MoonShine\Resources\ItemResource;
use App\MoonShine\Resources\OfferResource;
use App\MoonShine\Resources\PackageResource;
use MoonShine\MenuManager\MenuGroup;
use MoonShine\MenuManager\MenuItem;
use Sweet1s\MoonshineRBAC\Components\MenuRBAC;

class AdminModule
{
    public function getResources(): array
    {
        return [
            CategoryResource::class,
            CustomerResource::class,
            BookingResource::class,
            PackageResource::class,
            OfferResource::class,
            ItemResource::class,
        ];
    }

    public function getMenu(): array
    {

        return MenuRBAC::menu(
            MenuGroup::make('Travels', [
                MenuItem::make('Categories', CategoryResource::class),

                MenuItem::make('Packages', PackageResource::class),

                MenuItem::make('Offers', OfferResource::class),

                MenuItem::make('Bookings', BookingResource::class),

            ])->icon('s.paper-airplane'),

            MenuItem::make('Customers', CustomerResource::class),
        );
    }
}
