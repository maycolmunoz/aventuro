<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\PackageFilter;
use App\Http\Resources\Api\V1\PackageResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
            ->when($search !== '', fn ($query) => $query->whereAny(
                ['title', 'destination'], 'LIKE', "%{$search}%"
            ))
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
