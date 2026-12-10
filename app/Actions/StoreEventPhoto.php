<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Event;
use App\Models\EventResultImage;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StoreEventPhoto
{
    private const int MAX_EDGE = 2400;

    public function __construct(private readonly CropEventPhoto $cropPhoto) {}

    /**
     * Saves a smaller JPG copy of the original and the part the host chose. Redrawing it also drops the location a phone stores in a photo.
     *
     * @param  array{x: float, y: float, width: float}|null  $crop
     */
    public function handle(Event $event, UploadedFile $file, ?array $crop = null): EventResultImage
    {
        $path = "event-results/{$event->id}/".Str::random(40).'.jpg';

        Storage::disk('public')->put($path, $this->redraw($file));

        $result = $event->results()->firstOrCreate();

        $photo = $result->images()->create([
            'path' => $path,
            'original_path' => $path,
            'position' => ($result->images->last()->position ?? -1) + 1,
        ]);

        return $this->cropPhoto->handle($photo, $crop);
    }

    private function redraw(UploadedFile $file): string
    {
        $source = @imagecreatefromstring($file->getContent());

        if (! $source instanceof GdImage) {
            throw ValidationException::withMessages(['photos.0' => 'This photo could not be read.']);
        }

        $source = $this->upright($source, $file);
        $scale = min(1, self::MAX_EDGE / max(imagesx($source), imagesy($source)));
        $width = max(1, (int) round(imagesx($source) * $scale));
        $height = max(1, (int) round(imagesy($source) * $scale));

        $copy = imagecreatetruecolor($width, $height);
        imagefill($copy, 0, 0, (int) imagecolorallocate($copy, 255, 255, 255));
        imagecopyresampled($copy, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));

        ob_start();
        imagejpeg($copy, null, 88);

        return (string) ob_get_clean();
    }

    /**
     * Phones save a turned photo as it is, with the rotation in the metadata.
     */
    private function upright(GdImage $image, UploadedFile $file): GdImage
    {
        $metadata = function_exists('exif_read_data') && $file->getMimeType() === 'image/jpeg'
            ? @exif_read_data($file->getPathname())
            : false;

        $angle = match ($metadata['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }
}
