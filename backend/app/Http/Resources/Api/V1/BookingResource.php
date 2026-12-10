<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Booking
 */
class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'package' => $this->package,
            'status' => $this->status,
            'quantity' => $this->quantity,
            'total' => $this->total,
            'travel_date' => $this->travel_date->format('l, F j, Y'),
            'created_at' => $this->created_at->diffForHumans().' '.$this->created_at->format('d/m/y'),
        ];
    }
}
