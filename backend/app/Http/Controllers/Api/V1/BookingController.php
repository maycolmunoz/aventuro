<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\BookingStoreRequest;
use App\Http\Resources\Api\V1\BookingResource;
use App\Models\Package;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BookingController
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $bookings = $request->user()->bookings()
            ->with('package:id,title,slug')
            ->orderBy('id', 'desc')->paginate(9);

        return BookingResource::collection($bookings);
    }

    public function store(BookingStoreRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $package = Package::findOrFail($validated['package_id']);

        $request->user()->bookings()->create([
            'package_id' => $package->id,
            'travel_date' => $validated['travel_date'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'quantity' => $validated['quantity'],
            'total' => ($package->priced() ?? $package->price) * $validated['quantity'],
        ]);

        return response()->json(status: 201);
    }
}
