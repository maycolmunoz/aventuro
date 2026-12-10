<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;

class CountryController
{
    /**
     * @unauthenticated
     */
    public function index(): JsonResponse
    {
        $countries = Package::with(['offer', 'category'])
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
                    'featured' => new PackageResource($featured),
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
