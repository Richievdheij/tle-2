<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    //

    /** The text in a PDF, whose streams are compressed and hold two bytes per character. */
    protected function pdfText(string $pdf): string
    {
        preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf, $streams);
        $text = implode("\n", array_map(fn (string $stream): string => (string) @gzuncompress($stream), $streams[1]));

        return str_replace(["\x20\xAC", "\0"], ['€', ''], $text);
    }
}
