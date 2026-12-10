<?php

namespace App\Http\Resources\Api\V1;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Package
 */
class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $country = config('countries')[$this->country_code] ?? null;

        return [
            'id' => $this->id,
            'category' => $this->category->name,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => asset('/storage/packages/'.$this->image),
            'items' => $this->whenLoaded('items', fn () => $this->items),
            'offer' => $this->whenLoaded('offer', fn () => [
                'discount' => $this->offer->discount,
            ]),
            'country' => $country['name'] ?? null,
            'country_code' => $this->country_code,
            'latitude' => $country['latitude'] ?? null,
            'longitude' => $country['longitude'] ?? null,
            'duration' => $this->duration,
            'price' => $this->price,
            'priced' => $this->priced(),
        ];
    }
}
