<?php

declare(strict_types=1);

namespace App\Support\Events;

use App\Models\Event;
use Illuminate\Support\Carbon;

/**
 * An event as an iCalendar file (RFC 5545), which every calendar app can read.
 */
final readonly class CalendarFile
{
    private const int MAX_LINE_BYTES = 75;

    public static function for(Event $event): string
    {
        $url = route('events.show', $event);

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//OceanCleanse//Events//EN',
            'BEGIN:VEVENT',
            'UID:event-'.$event->id.'@'.parse_url($url, PHP_URL_HOST),
            'DTSTAMP:'.self::time(now()),
            'DTSTART:'.self::time($event->starts_at),
            ...($event->ends_at?->gt($event->starts_at) ? ['DTEND:'.self::time($event->ends_at)] : []),
            'SUMMARY:'.self::escape($event->title),
            'LOCATION:'.self::escape($event->location),
            'URL:'.$url,
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode('', array_map(self::fold(...), $lines));
    }

    private static function time(Carbon $time): string
    {
        return $time->copy()->utc()->format('Ymd\THis\Z');
    }

    private static function escape(string $text): string
    {
        return strtr($text, ['\\' => '\\\\', ',' => '\\,', ';' => '\;', "\r\n" => '\\n', "\n" => '\\n', "\r" => '\\n']);
    }

    /**
     * A long line continues on the next one, after a space.
     */
    private static function fold(string $line): string
    {
        $folded = '';

        while (strlen($line) > self::MAX_LINE_BYTES) {
            $part = mb_strcut($line, 0, self::MAX_LINE_BYTES, 'UTF-8');
            $folded .= $part."\r\n";
            $line = ' '.substr($line, strlen($part));
        }

        return $folded.$line."\r\n";
    }
}
