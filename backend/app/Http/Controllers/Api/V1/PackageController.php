<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\PackageFilter;
use App\Http\Resources\Api\V1\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class PackageController
{
    /**
     * @unauthenticated
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['q'] ?? '');

        $packages = Package::with(['offer', 'category'])
            ->where((new PackageFilter)->transform($request))
            ->when($search !== '', function ($query) use ($search) {
                $needle = Str::lower(Str::ascii($search));

                $countryCodes = collect(config('countries'))
                    ->filter(fn (array $country): bool => str_contains(Str::lower(Str::ascii($country['name'])), $needle))
                    ->keys();

                $query->where(fn ($query) => $query
                    ->whereAny(['title', 'description'], 'LIKE', "%{$search}%")
                    ->when($countryCodes->isNotEmpty(), fn ($query) => $query->orWhereIn('country_code', $countryCodes))
                );
            })
            ->paginate(9)
            ->appends($request->query());

        return PackageResource::collection($packages);
    }

    /**
     * @unauthenticated
     */
    public function show(string $slug): JsonResponse
    {
        $package = Package::with('category', 'items', 'offer')
            ->where('slug', $slug)->firstOrFail();

        return response()->json([
            'package' => new PackageResource($package),
        ]);
    }
}
