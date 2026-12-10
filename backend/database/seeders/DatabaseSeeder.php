<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Item;
use App\Models\Offer;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (File::files(database_path('seeders/images/packages')) as $image) {
            Storage::disk('packages')->put($image->getFilename(), $image->getContents());
        }

        User::factory(15)->create();

        $this->call(CategorySeeder::class);
        Package::factory(50)
            ->has(Item::factory()->count(5))
            ->has(Offer::factory()->count(1))
            ->create();

        Booking::factory(30)->create();
    }
}
