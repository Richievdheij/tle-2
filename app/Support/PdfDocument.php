<?php

declare(strict_types=1);

namespace App\Support;

use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\File;

/**
 * Turns a view built on <x-layouts.report> into a PDF.
 */
final class PdfDocument
{
    /** Figtree is 1.2 times as high as its size; this makes a line exactly as high as the CSS says. */
    private const float FONT_HEIGHT_RATIO = 1 / 1.2;

    public static function render(string $html): Dompdf
    {
        $fonts = storage_path('framework/cache/dompdf');
        File::ensureDirectoryExists($fonts);

        $pdf = new Dompdf(new Options([
            'chroot' => [resource_path()],
            'fontDir' => $fonts,
            'fontCache' => $fonts,
            'tempDir' => $fonts,
            'isRemoteEnabled' => false,
            'defaultPaperSize' => 'a4',
            'dpi' => 96,
            'fontHeightRatio' => self::FONT_HEIGHT_RATIO,
        ]));

        $pdf->loadHtml($html, 'UTF-8');
        $pdf->render();

        return $pdf;
    }

    public static function output(Dompdf $pdf): string
    {
        self::numberPages($pdf);

        return (string) $pdf->output();
    }

    /**
     * "Page 1 of 2" in the footer. Only known once every page is there, so not in the template.
     */
    private static function numberPages(Dompdf $pdf): void
    {
        $canvas = $pdf->getCanvas();
        $metrics = $pdf->getFontMetrics();
        $font = $metrics->getFont('Figtree');

        if ($font === null) {
            return;
        }

        $canvas->page_script(function (int $page, int $pages) use ($canvas, $metrics, $font): void {
            $text = "Page {$page} of {$pages}";
            $size = 9.75;
            $right = 738 * 0.75;

            $canvas->text($right - $metrics->getTextWidth($text, $font, $size), 1067.5 * 0.75, $text, $font, $size, [80 / 255, 103 / 255, 117 / 255]);
        });
    }
}
