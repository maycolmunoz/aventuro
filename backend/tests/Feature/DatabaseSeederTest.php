<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

it('publishes the demo package images when seeding', function () {
    Storage::fake('packages');

    $this->seed();

    $demoImages = collect(File::files(database_path('seeders/images/packages')))
        ->map(fn ($image) => $image->getFilename())
        ->all();

    expect(Storage::disk('packages')->allFiles())->toEqualCanonicalizing($demoImages);
});
