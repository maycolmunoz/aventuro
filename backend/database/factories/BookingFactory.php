<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'package_id' => Package::inRandomOrder()->value('id') ?? Package::factory(),
            'travel_date' => now()->addMonth()->addDays(fake()->numberBetween(1, 28)),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'status' => fake()->randomElement(BookingStatus::cases())->value,
            'quantity' => fake()->numberBetween(1, 30),
            'total' => 0,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Booking $booking): void {
            if ($booking->total === 0) {
                $package = $booking->package;
                $booking->total = ($package->priced() ?? $package->price) * $booking->quantity;
            }
        });
    }
}
