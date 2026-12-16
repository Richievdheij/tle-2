{{--
    The page of every PDF: waves, logo, footer and the shared styles. App\Support\PdfDocument turns it into a PDF. Tables, because dompdf knows no flexbox or grid.

    <x-layouts.report title="Impact report | Beach cleanup" heading="Impact report" footer="Beach cleanup">…</x-layouts.report>

    Props: title (of the file), heading (top right), footer (bottom left), $styles slot (CSS for this document only).
--}}
@props(['title', 'heading', 'footer', 'styles' => null])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <meta name="author" content="OceanCleanse">
    <style>
        @font-face { font-family: 'Figtree'; font-weight: 400; src: url('{{ resource_path('fonts/figtree-regular.ttf') }}'); }
        @font-face { font-family: 'Figtree'; font-weight: 600; src: url('{{ resource_path('fonts/figtree-semibold.ttf') }}'); }

        @page { margin: 116px 56px 76px 128px; }

        body { margin: 0; overflow-wrap: break-word; color: #003755; font: 400 13px/20px 'Figtree', 'DejaVu Sans', sans-serif; }
        h1, h2, p { margin: 0; }
        h1, h2, strong { font-weight: 600; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        td { padding: 0; vertical-align: top; }
        a { color: #006e7d; text-decoration: none; }

        .waves { position: fixed; top: -116px; left: -128px; width: 76px; height: 1123px; }
        .header { position: fixed; top: -68px; left: 0; width: 610px; height: 36px; }
        .header__title { padding-top: 8px; font-size: 16px; font-weight: 600; line-height: 20px; text-align: right; }
        .footer { position: fixed; top: 940px; left: 0; width: 610px; padding-top: 12px; border-top: 1px solid #dde4e8; color: #506775; font-size: 13px; }
        .footer__title { width: 500px; height: 18px; overflow: hidden; }

        .together { page-break-inside: avoid; }

        .title { font-size: 30px; line-height: 34px; }
        .title--long { font-size: 18px; line-height: 22px; }

        .details { margin-top: 18px; border-bottom: 1px solid #dde4e8; }
        .details td { padding: 6px 16px 6px 0; border-top: 1px solid #dde4e8; font-weight: 600; }
        .details .details__label { padding-right: 0; color: #506775; font-weight: 400; }

        .method { color: #506775; font-size: 11px; line-height: 17px; }

        {{ $styles }}
    </style>
</head>
<body>
    <img class="waves" src="{{ resource_path('reports/waves.svg') }}" alt="">

    <div class="header">
        <table>
            <tr>
                <td><img src="{{ resource_path('reports/logo.svg') }}" width="229" height="36" alt="OceanCleanse"></td>
                <td class="header__title">{{ $heading }}</td>
            </tr>
        </table>
    </div>

    <div class="footer"><div class="footer__title">{{ Str::limit($footer, 60) }}</div></div>

    {{ $slot }}
</body>
</html>
