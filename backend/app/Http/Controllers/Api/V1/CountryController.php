<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Package;
use Illuminate\Http\JsonResponse;

class CountryController
{
    /**
     * @unauthenticated
     */
    public function index(): JsonResponse
    {
        $countries = Package::query()
            ->select(['id', 'country_code', 'title', 'slug', 'image', 'price', 'duration'])
            ->with('offer:id,package_id,discount,start_date,end_date')
            ->get()
            ->groupBy('country_code')
            ->map(function ($packages, string $code): ?array {
                $country = config("countries.{$code}");

                if (! $country) {
                    return null;
                }

                $featured = $packages
                    ->sortBy(fn (Package $package): int => $package->priced() ?? $package->price)
                    ->first();

                return [
                    'code' => $code,
                    'name' => $country['name'],
                    'latitude' => $country['latitude'],
                    'longitude' => $country['longitude'],
                    'packages' => $packages->count(),
                    'from' => $featured->priced() ?? $featured->price,
                    'featured' => [
                        'title' => $featured->title,
                        'slug' => $featured->slug,
                        'image' => asset('/storage/packages/'.$featured->image),
                        'price' => $featured->price,
                        'priced' => $featured->priced(),
                        'duration' => $featured->duration,
                    ],
                ];
            })
            ->filter()
            ->sortBy([
                ['packages', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        return response()->json($countries);
    }
}
