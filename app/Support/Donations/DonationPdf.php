<?php

declare(strict_types=1);

namespace App\Support\Donations;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** Fixed-layout A4 records using the PDF standard fonts, without external services. */
final class DonationPdf
{
    /** @param  Collection<int, Donation>  $entries */
    public static function download(User $user, Collection $entries, ?int $year): Response
    {
        $totals = DonationHistory::totals($entries);
        $pages = $entries->values()->chunk(24);
        $title = $year === null ? 'Donation receipt' : 'Annual statement  /  '.$year;
        $reference = $year ?? 'receipt-'.$entries->sole()->id;
        $streams = [];
        foreach ($pages as $index => $rows) {
            $page = "0.01 0.21 0.30 rg 0 713 595 129 re f\n0.02 0.80 0.84 rg 0 708 595 5 re f\n1 1 1 rg\n";
            $page .= self::text(38, 803, 'OceanCleanse', 15, true);
            $page .= self::text(426, 803, 'Issued '.now()->format('d M Y'));
            $page .= self::text(38, 756, $title, 24, true);
            $page .= "0.01 0.21 0.30 rg\n";
            $page .= self::text(38, 678, 'Account #'.$user->id.'   /   '.Str::limit($user->name, 44), 11, true);
            $page .= self::text(38, 653, 'Paid total: EUR '.$totals['paid'], 12, true);
            $page .= self::text(290, 653, 'Simulated total: EUR '.$totals['simulated'], 12, true);
            $page .= "0.88 0.97 0.98 rg 32 605 531 27 re f\n0.01 0.21 0.30 rg\n";
            foreach ([38 => 'Date', 130 => 'Reference', 230 => 'Destination', 355 => 'Status', 460 => 'Amount (EUR)'] as $x => $label) {
                $page .= self::text($x, 614, $label, 10, true);
            }
            $y = 588;
            foreach ($rows as $gift) {
                $page .= self::text(38, $y, $gift->created_at?->format('d M Y') ?? '');
                $page .= self::text(130, $y, 'OC-'.$gift->id);
                $page .= self::text(230, $y, $gift->event_id ? 'Event #'.$gift->event_id : 'OceanCleanse');
                $page .= self::text(355, $y, ucfirst($gift->status));
                $page .= self::text(460, $y, Donation::euros($gift->cents()), 10, true);
                $y -= 21;
            }
            $page .= "0.02 0.71 0.75 rg 38 76 518 1 re f\n0.01 0.21 0.30 rg\n";
            $page .= self::text(38, 56, 'Simulated entries are examples only. No money was transferred for these entries.', 10, true);
            $page .= self::text(38, 37, 'For personal records only. This document does not establish tax deductibility.', 9);
            $page .= self::text(488, 37, 'Page '.($index + 1).' / '.$pages->count(), 9);
            $streams[] = $page;
        }

        return response(self::document($streams), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="oceancleanse-'.$reference.'.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private static function text(int $x, int $y, string $value, int $size = 10, bool $bold = false): string
    {
        $font = $bold ? 'F2' : 'F1';
        $text = Str::squish($value);
        $encoded = mb_convert_encoding($text, 'Windows-1252', 'UTF-8');
        if (mb_convert_encoding($encoded, 'UTF-8', 'Windows-1252') !== $text) {
            $encoded = Str::ascii($text);
        }

        $safe = strtr($encoded, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);

        return "BT /$font $size Tf $x $y Td ($safe) Tj ET\n";
    }

    /** @param  list<string>  $streams */
    private static function document(array $streams): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];
        $kids = [];
        foreach ($streams as $stream) {
            $id = count($objects) + 1;
            $kids[] = "$id 0 R";
            $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.($id + 1).' 0 R >>';
            $objects[] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream.'endstream';
        }
        $objects[2] = '<< /Type /Pages /Count '.count($kids).' /Kids ['.implode(' ', $kids).'] >>';
        $pdf = "%PDF-1.4\n";
        $size = count($objects) + 1;
        $xref = "xref\n0 $size\n0000000000 65535 f \n";
        foreach ($objects as $n => $body) {
            $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= "$n 0 obj\n$body\nendobj\n";
        }

        return $pdf.$xref."trailer\n<< /Size $size /Root 1 0 R >>\nstartxref\n".strlen($pdf)."\n%%EOF\n";
    }
}
