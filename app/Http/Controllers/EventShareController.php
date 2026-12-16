<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Event;
use App\Support\Events\CoverPhoto;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Writer;
use GdImage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class EventShareController extends Controller
{
    private const int QR_SIZE = 1024;

    /** The size WhatsApp, X, Facebook and LinkedIn show as a wide preview. */
    private const int IMAGE_WIDTH = 1200;

    private const int IMAGE_HEIGHT = 630;

    /**
     * A QR code that opens the impact page, large enough to print.
     */
    public function qr(Event $event): Response
    {
        Gate::authorize('view', $event);
        abort_if($event->results?->published_at === null, 404);

        $renderer = new GDLibRenderer(self::QR_SIZE, fill: Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(0, 55, 85)));
        $code = new Writer($renderer)->writeString(route('events.impact', $event), ecLevel: ErrorCorrectionLevel::M());

        return response($code, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="qr-oceancleanse-'.Str::slug($event->title).'.png"',
        ]);
    }

    /**
     * The photo with our logo, in the preview of a shared link. A small copy, because WhatsApp skips large files.
     */
    public function image(Event $event): Response
    {
        Gate::authorize('view', $event);

        $path = CoverPhoto::path($event, withResults: $event->results?->published_at !== null);
        $photo = CoverPhoto::crop($path, self::IMAGE_WIDTH, self::IMAGE_HEIGHT);
        abort_if(! $photo instanceof GdImage, 404);

        return response(CoverPhoto::toJpeg(CoverPhoto::withLogo($photo)), 200, ['Content-Type' => 'image/jpeg']);
    }
}
