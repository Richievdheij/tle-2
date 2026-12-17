<?php

declare(strict_types=1);

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

/**
 * The live server refuses requests over 1 MB, which never shows locally.
 * Only a real browser runs the script that makes the cover image smaller.
 */
it('sends a large cover image as a copy that fits the upload limit', function (): void {
    Storage::fake('public');
    actingAs(User::factory()->create());

    // Noise barely compresses, so this file is far over the limit.
    $image = imagecreatetruecolor(1600, 1200);
    for ($x = 0; $x < 1600; $x++) {
        for ($y = 0; $y < 1200; $y++) {
            imagesetpixel($image, $x, $y, random_int(0, 0xFFFFFF));
        }
    }
    $path = sys_get_temp_dir().'/large-cover-image.png';
    imagepng($image, $path);
    expect(filesize($path))->toBeGreaterThan(2 * 1024 * 1024);

    visit(route('host.events.create', absolute: false))
        ->type('title', 'Beach clean-up')
        ->type('date', now()->addWeek()->format('Y-m-d'))
        ->type('location', 'Beach Amsterdam')
        ->type('starts_at', '10:00')
        ->type('ends_at', '13:00')
        ->type('goal', 'Collect 20 kg of plastic waste')
        ->type('impact', 'Cleaner oceans.')
        ->attach('img_link', $path)
        ->click('main form button[type="submit"]')
        ->assertPathIs('/host/events/submitted')
        ->assertNoJavaScriptErrors();

    File::delete($path);

    expect(Storage::disk('public')->size((string) Event::query()->sole()->image_path))->toBeLessThan(1024 * 1024);
});
