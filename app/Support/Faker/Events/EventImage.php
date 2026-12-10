<?php

declare(strict_types=1);

namespace App\Support\Faker\Events;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventImage
{
    public function imagePath(): string
    {
        $response = Http::timeout(15)
            ->get('https://picsum.photos/1200/600')
            ->throw();

        $path = 'banners/'.Str::uuid().'.jpg';

        Storage::disk('public')->put($path, $response->body());

        return $path;
    }
}
