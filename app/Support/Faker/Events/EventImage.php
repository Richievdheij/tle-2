<?php

declare(strict_types=1);

namespace App\Support\Faker\Events;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class EventImage
{
    private const array PHOTOS = ['event-beach.webp', 'event-collection.webp', 'event-river.webp'];

    /**
     * Copies one of the event photos that ship with the site to the public disk, so seeding needs no network.
     */
    public function imagePath(): string
    {
        $photo = self::PHOTOS[random_int(0, count(self::PHOTOS) - 1)];
        $path = 'banners/'.$photo;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, File::get(public_path('images/home/'.$photo)));
        }

        return $path;
    }
}
