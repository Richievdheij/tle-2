<?php

declare(strict_types=1);

namespace App\Support\Events;

use App\Enums\ResultType;
use App\Models\Event;
use App\Models\EventResultImage;
use Dompdf\Dompdf;
use Dompdf\Options;
use GdImage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The result of an event as a PDF to download, made from the same data as its impact page.
 * It never names a participant; the page only shows names that people chose to show there.
 *
 * @phpstan-type Layout array{pages: int, gap: int, text: int, cover: int<1, max>|null, perRow: int, split: bool}
 */
final readonly class ImpactReport
{
    /**
     * From most to least air: the first one that fits its number of pages is used, so space shrinks only when it has to.
     * `gap` is the space above and below every line, `split` starts the thank-you on a new page.
     *
     * @var non-empty-list<Layout>
     */
    private const array LAYOUTS = [
        ['pages' => 1, 'gap' => 28, 'text' => 13, 'cover' => 240, 'perRow' => 5, 'split' => false],
        ['pages' => 1, 'gap' => 20, 'text' => 13, 'cover' => 160, 'perRow' => 5, 'split' => false],
        ['pages' => 2, 'gap' => 32, 'text' => 13, 'cover' => 300, 'perRow' => 3, 'split' => true],
        ['pages' => 2, 'gap' => 28, 'text' => 13, 'cover' => 240, 'perRow' => 3, 'split' => true],
        ['pages' => 2, 'gap' => 22, 'text' => 13, 'cover' => 240, 'perRow' => 5, 'split' => true],
        ['pages' => 2, 'gap' => 22, 'text' => 13, 'cover' => 190, 'perRow' => 5, 'split' => false],
        ['pages' => 3, 'gap' => 26, 'text' => 13, 'cover' => 220, 'perRow' => 4, 'split' => true],
        ['pages' => 3, 'gap' => 22, 'text' => 13, 'cover' => 190, 'perRow' => 5, 'split' => false],
        ['pages' => 3, 'gap' => 18, 'text' => 12, 'cover' => null, 'perRow' => 5, 'split' => true],
        ['pages' => 3, 'gap' => 18, 'text' => 12, 'cover' => null, 'perRow' => 5, 'split' => false],
    ];

    private const int COVER_WIDTH = 366;

    /** A message in more pieces than this becomes one paragraph, as does any message in the tightest layout. */
    private const int MAX_PARAGRAPHS = 25;

    /** The width and height of a photo, by how many stand next to each other with 8 pixels in between. */
    private const array PHOTO_SIZES = [1 => [610, 220], 2 => [301, 170], 3 => [198, 132], 4 => [146, 98], 5 => [115, 78]];

    /** Fewer donations, or fewer other donors, could give away what one person gave. */
    private const int MIN_DONATIONS = 5;

    private const int MIN_OTHER_DONORS = 3;

    /** Twice as many pixels as points on paper, so photos print sharp. */
    private const int DENSITY = 2;

    /** Figtree is 1.2 times as high as its size; this makes a line exactly as high as the CSS says. */
    private const float FONT_HEIGHT_RATIO = 1 / 1.2;

    /**
     * One page for a small event, else two, and three only when it is really full.
     */
    public static function pdf(Event $event): string
    {
        foreach (self::LAYOUTS as $layout) {
            $pdf = self::render($event, $layout);

            if ($pdf->getCanvas()->get_page_count() <= $layout['pages']) {
                break;
            }
        }

        self::numberPages($pdf);

        return (string) $pdf->output();
    }

    /**
     * Such as "Impact report - Beach cleanup Hoek van Holland - OceanCleanse.pdf", without characters a file name cannot have.
     */
    public static function fileName(Event $event): string
    {
        $title = Str::squish((string) preg_replace('/[\\\\\/:*?"<>|%[:cntrl:]]+/u', ' ', $event->title));

        return 'Impact report - '.Str::limit($title, 100, '').' - OceanCleanse.pdf';
    }

    /**
     * @param  Layout  $layout
     */
    public static function html(Event $event, array $layout = self::LAYOUTS[0]): string
    {
        $event->loadMissing(['host', 'results', 'tags', 'participants']);
        $photos = $event->photos->filter(fn (EventResultImage $photo): bool => Storage::disk('public')->exists($photo->path));
        $figures = EventFigures::for($event);
        $stats = self::stats($event, $figures);
        $message = trim((string) $event->results?->message);

        $cover = $layout['cover'] === null ? null : self::photo(CoverPhoto::path($event), self::COVER_WIDTH, $layout['cover']);

        $paragraphs = preg_split('/\R\s*\R/', $message) ?: [];

        return view('reports.impact', [
            'event' => $event,
            'host' => $event->host,
            'result' => $event->results,
            'layout' => $layout,
            'figures' => $figures,
            'stats' => array_chunk($stats, count($stats) === 4 ? 4 : 3),
            'hasOwnResults' => ($event->results->own_results ?? []) !== [],
            'showsDonors' => $figures->donationCount >= self::MIN_DONATIONS && $figures->otherDonors >= self::MIN_OTHER_DONORS && $figures->raisedByParticipants > 0,
            'showsAverage' => $figures->donationCount >= self::MIN_DONATIONS,
            'cover' => $cover,
            'photos' => self::photoRows($cover === null ? $photos : $photos->skip(1), $layout['perRow']),
            'paragraphs' => $layout['cover'] === null || count($paragraphs) > self::MAX_PARAGRAPHS ? [Str::squish($message)] : $paragraphs,
            'nextEvent' => $event->nextEvent(),
            'qr' => self::dataUri(QrCode::png(route('events.impact', $event), 400, 0), 'image/png'),
        ])->render();
    }

    /**
     * @param  Layout  $layout
     */
    private static function render(Event $event, array $layout): Dompdf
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

        $pdf->loadHtml(self::html($event, $layout), 'UTF-8');
        $pdf->render();

        return $pdf;
    }

    /**
     * The same figures as on the impact page, with where they come from when that adds something.
     *
     * @return list<array{value: string, label: string, source: string|null}>
     */
    private static function stats(Event $event, EventFigures $figures): array
    {
        $hours = ResultType::Hours->format($figures->hours);
        $stats = [];

        if ($figures->tookPart > 0) {
            $stats[] = [
                'value' => ResultType::Number->format($figures->tookPart),
                'label' => $figures->tookPart === 1 ? 'person took part' : 'people took part',
                'source' => $event->showsSpots() ? "{$figures->tookPart} of {$event->capacity} spots taken" : null,
            ];
        }

        if ($figures->raised() > 0) {
            $stats[] = [
                'value' => ResultType::Euro->format($figures->raised()),
                'label' => 'raised for OceanCleanse',
                'source' => $figures->donationCount === 1 ? '1 paid donation' : "{$figures->donationCount} paid donations",
            ];
        }

        if ($figures->volunteerHours() > 0) {
            $stats[] = [
                'value' => ResultType::Number->format($figures->volunteerHours()),
                'label' => 'volunteer hours',
                'source' => ($figures->tookPart === 1 ? '1 person' : "{$figures->tookPart} people")." × {$hours}",
            ];
        }

        if ($figures->hours > 0) {
            $stats[] = [
                'value' => $hours,
                'label' => 'event duration',
                'source' => null,
            ];
        }

        foreach ($event->results->own_results ?? [] as $own) {
            $type = ResultType::tryFrom($own['type']);

            if ($type !== null && (float) $own['amount'] > 0) {
                $stats[] = [
                    'value' => $type->format((float) $own['amount']),
                    'label' => (string) $own['name'],
                    'source' => null,
                ];
            }
        }

        return $stats;
    }

    /**
     * @param  Collection<int, EventResultImage>  $photos
     * @return list<list<array{src: string, width: int, height: int}>>
     */
    private static function photoRows(Collection $photos, int $perRow): array
    {
        return array_map(function (array $row): array {
            [$width, $height] = self::PHOTO_SIZES[count($row)];

            return array_values(array_filter(array_map(
                fn (EventResultImage $photo): ?array => self::photo(Storage::disk('public')->path($photo->path), $width, $height),
                $row,
            )));
        }, self::rows(array_values($photos->all()), $perRow));
    }

    /**
     * Splits items into rows that all fill the full width: five items become two and three, never four and one.
     *
     * @template TItem
     *
     * @param  list<TItem>  $items
     * @return list<list<TItem>>
     */
    private static function rows(array $items, int $perRow): array
    {
        $rows = [];

        for ($left = (int) ceil(count($items) / $perRow); $left > 0; $left--) {
            $rows[] = array_splice($items, 0, intdiv(count($items), $left));
        }

        return $rows;
    }

    /**
     * @param  int<1, max>  $width
     * @param  int<1, max>  $height
     * @return array{src: string, width: int, height: int}|null
     */
    private static function photo(string $path, int $width, int $height): ?array
    {
        return once(function () use ($path, $width, $height): ?array {
            $photo = CoverPhoto::crop($path, $width * self::DENSITY, $height * self::DENSITY);

            return $photo instanceof GdImage
                ? ['src' => self::dataUri(CoverPhoto::toJpeg($photo), 'image/jpeg'), 'width' => $width, 'height' => $height]
                : null;
        });
    }

    private static function dataUri(string $contents, string $type): string
    {
        return "data:{$type};base64,".base64_encode($contents);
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
