<?php

declare(strict_types=1);

namespace App\Support\Events;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Writer;

/**
 * A QR code in our navy, as a PNG.
 */
final readonly class QrCode
{
    public static function png(string $url, int $size, int $margin = 4): string
    {
        $renderer = new GDLibRenderer($size, $margin, fill: Fill::uniformColor(new Rgb(255, 255, 255), new Rgb(0, 55, 85)));

        return new Writer($renderer)->writeString($url, ecLevel: ErrorCorrectionLevel::M());
    }
}
