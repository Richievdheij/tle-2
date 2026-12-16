<?php

declare(strict_types=1);

namespace App\Support\Events;

use App\Models\Event;
use GdImage;
use Illuminate\Support\Facades\Storage;

/**
 * The one photo that stands for an event outside the site: in the mail and in the preview of a shared link.
 */
final readonly class CoverPhoto
{
    private const int LOGO_EDGE = 112;

    private const int LOGO_HEIGHT = 64;

    /**
     * The cover of the results, else the event's own photo, else the ocean. Leave the results out while they are a draft.
     */
    public static function path(Event $event, bool $withResults = true): string
    {
        $disk = Storage::disk('public');

        foreach ([$withResults ? $event->photos()->value('path') : null, $event->image_path] as $path) {
            if (is_string($path) && $path !== '' && $disk->exists($path)) {
                return $disk->path($path);
            }
        }

        return public_path('images/mail/ocean.jpg');
    }

    /**
     * The photo cut to one size, from the middle; null when it cannot be read.
     *
     * @param  int<1, max>  $width
     * @param  int<1, max>  $height
     */
    public static function crop(string $path, int $width, int $height): ?GdImage
    {
        $image = @imagecreatefromstring(file_get_contents($path) ?: '');

        if ($image === false) {
            return null;
        }

        $scale = max($width / imagesx($image), $height / imagesy($image));
        $cropWidth = (int) round($width / $scale);
        $cropHeight = (int) round($height / $scale);

        $photo = imagecreatetruecolor($width, $height);
        imagecopyresampled($photo, $image, 0, 0, intdiv(imagesx($image) - $cropWidth, 2), intdiv(imagesy($image) - $cropHeight, 2), $width, $height, $cropWidth, $cropHeight);

        return $photo;
    }

    /**
     * The waves run into a white edge with the logo, so a shared photo always says who it is from.
     */
    public static function withLogo(GdImage $photo): GdImage
    {
        $logo = imagecreatefrompng(public_path('images/brand/oceancleanse-logo.png'));
        $waves = imagecreatefrompng(public_path('images/mail/wave-photo.png'));

        if ($logo === false || $waves === false) {
            return $photo;
        }

        $width = imagesx($photo);
        $edge = imagesy($photo) - self::LOGO_EDGE;
        $logoWidth = (int) round(imagesx($logo) / imagesy($logo) * self::LOGO_HEIGHT);

        imagecopy($photo, $waves, 0, $edge - imagesy($waves), 0, 0, imagesx($waves), imagesy($waves));
        imagefilledrectangle($photo, 0, $edge, $width, imagesy($photo), (int) imagecolorallocate($photo, 255, 255, 255));
        imagecopyresampled($photo, $logo, intdiv($width - $logoWidth, 2), $edge + intdiv(self::LOGO_EDGE - self::LOGO_HEIGHT, 2), 0, 0, $logoWidth, self::LOGO_HEIGHT, imagesx($logo), imagesy($logo));

        return $photo;
    }

    public static function toJpeg(GdImage $photo): string
    {
        ob_start();
        imagejpeg($photo, null, 82);

        return (string) ob_get_clean();
    }
}
