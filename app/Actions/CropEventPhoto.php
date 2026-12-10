<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\EventResultImage;
use GdImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CropEventPhoto
{
    public const float RATIO = 3 / 2;

    private const int MAX_WIDTH = 1800;

    /**
     * Cuts the chosen part out of the original. Without a choice it takes the middle, as large as it fits.
     *
     * @param  array{x: float, y: float, width: float}|null  $crop  Fractions of the original: the left and top edge, and the width.
     */
    public function handle(EventResultImage $photo, ?array $crop = null): EventResultImage
    {
        $disk = Storage::disk('public');
        $originalPath = $photo->original_path ?? $photo->path;
        $original = @imagecreatefromstring((string) $disk->get($originalPath));

        if (! $original instanceof GdImage) {
            throw ValidationException::withMessages(['crop' => 'This photo could not be read.']);
        }

        $originalWidth = imagesx($original);
        $originalHeight = imagesy($original);
        $largest = min($originalWidth, $originalHeight * self::RATIO);
        $width = $crop === null ? $largest : max(1, min($largest, $crop['width'] * $originalWidth));
        $height = $width / self::RATIO;
        $left = $crop === null ? ($originalWidth - $width) / 2 : max(0, min($originalWidth - $width, $crop['x'] * $originalWidth));
        $top = $crop === null ? ($originalHeight - $height) / 2 : max(0, min($originalHeight - $height, $crop['y'] * $originalHeight));

        $copyWidth = (int) round(min(self::MAX_WIDTH, $width));
        $copyHeight = max(1, (int) round($copyWidth / self::RATIO));
        $copy = imagecreatetruecolor(max(1, $copyWidth), $copyHeight);
        imagecopyresampled($copy, $original, 0, 0, (int) round($left), (int) round($top), max(1, $copyWidth), $copyHeight, (int) round($width), (int) round($height));

        ob_start();
        imagejpeg($copy, null, 82);

        $path = Str::beforeLast($originalPath, '/').'/'.Str::random(40).'.jpg';
        $disk->put($path, (string) ob_get_clean());

        if ($photo->path !== $originalPath) {
            $disk->delete($photo->path);
        }

        $photo->update([
            'path' => $path,
            'original_path' => $originalPath,
            'crop' => [
                'x' => round($left / $originalWidth, 4),
                'y' => round($top / $originalHeight, 4),
                'width' => round($width / $originalWidth, 4),
            ],
        ]);

        return $photo;
    }
}
