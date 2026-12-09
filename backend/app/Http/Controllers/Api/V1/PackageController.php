<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\PackageFilter;
use App\Http\Resources\Api\V1\PackageResource;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController
{
    /**
     * Display a listing of the resource.
     */
    /**
     * @unauthenticated
     */
    public function index(Request $request)
    {
        $filter = new PackageFilter;
        $queryItems = $filter->transform($request);

        $packages = Package::with(['offer', 'category'])
            ->where($queryItems)
            ->whereAny([
                'title', 'destination',
            ], 'LIKE', '%'.$request->query('q').'%')
            ->paginate(9)
            ->appends($request->query());

        return PackageResource::collection($packages);
    }

    /**
     * Display the specified resource.
     */
    /**
     * @unauthenticated
     */
    public function show(string $slug)
    {
        $package = Package::with('category', 'items', 'offer')
            ->where('slug', $slug)->firstOrFail();

        return response()->json([
            'package' => new PackageResource($package),
        ]);
    }
}
