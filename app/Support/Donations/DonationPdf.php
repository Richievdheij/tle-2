<?php

declare(strict_types=1);

namespace App\Support\Donations;

use App\Models\Donation;
use App\Models\User;
use App\Support\PdfDocument;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** The receipt of one donation, or the annual statement of all donations in a year, in the style of the impact report. */
final class DonationPdf
{
    /** @param  Collection<int, Donation>  $entries */
    public static function download(User $user, Collection $entries, ?int $year): Response
    {
        $html = view('reports.donations', [
            'user' => $user,
            'entries' => new EloquentCollection($entries->all())->loadMissing('event:id,title'),
            'year' => $year,
            'totals' => DonationHistory::totals($entries),
            'statuses' => $entries->pluck('status')->unique(),
        ])->render();

        $reference = $year ?? 'receipt-'.$entries->sole()->id;

        return response(PdfDocument::output(PdfDocument::render($html)), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="oceancleanse-'.$reference.'.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Figtree only has Latin letters, so a name in another script is written in Latin ones. */
    public static function printable(string $text): string
    {
        return preg_match('/[^\p{Latin}\p{Common}\p{Inherited}]/u', $text) === 1 ? Str::ascii($text) : $text;
    }
}
