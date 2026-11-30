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
                MenuItem::make(CategoryResource::class, 'Categories'),

                MenuItem::make(PackageResource::class, 'Packages'),

                MenuItem::make(OfferResource::class, 'Offers'),

                MenuItem::make(BookingResource::class, 'Bookings'),

            ])->icon('s.paper-airplane'),

            MenuItem::make(CustomerResource::class, 'Customers'),
        );
    }
}
