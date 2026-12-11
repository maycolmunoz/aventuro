<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Validation\ValidationException;

class Package extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleting(function (Package $package): void {
            if ($package->bookings()->exists()) {
                throw ValidationException::withMessages([
                    'package' => 'This package has bookings and cannot be deleted.',
                ]);
            }
        });
    }

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'slug',
        'image',
        'price',
        'country_code',
        'duration',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function offer(): HasOne
    {
        return $this->hasOne(Offer::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function priced(): ?int
    {
        if ($offer = $this->offer) {
            $start = $offer->start_date;
            $end = $offer->end_date;

            if (now()->betweenIncluded($start, $end->copy()->endOfDay())) {
                return (int) round($this->price - (($offer->discount * $this->price) / 100));
            }

            return null;
        }

        return null;
    }
}
