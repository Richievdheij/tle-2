{{-- The impact report of one event, turned into a PDF by App\Support\Events\ImpactReport. Tables, because dompdf knows no flexbox or grid. --}}
@use('App\Enums\ResultType')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Impact report | {{ $event->title }}</title>
    <meta name="author" content="OceanCleanse">
    <style>
        @font-face { font-family: 'Figtree'; font-weight: 400; src: url('{{ resource_path('fonts/figtree-regular.ttf') }}'); }
        @font-face { font-family: 'Figtree'; font-weight: 600; src: url('{{ resource_path('fonts/figtree-semibold.ttf') }}'); }

        @page { margin: 116px 56px 76px 128px; }

        body { margin: 0; overflow-wrap: break-word; color: #003755; font: 400 {{ $layout['text'] }}px/{{ $layout['text'] === 13 ? 20 : 18 }}px 'Figtree', 'DejaVu Sans', sans-serif; }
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
        .intro { margin-top: {{ $layout['gap'] }}px; }
        .intro__photo { display: block; border-radius: 10px; }
        .intro__summary { padding-right: 28px; font-size: 15px; line-height: 23px; }
        .intro__summary--long { font-size: 13px; line-height: 20px; }

        .details { margin-top: 18px; border-bottom: 1px solid #dde4e8; }
        .details td { padding: 6px 16px 6px 0; border-top: 1px solid #dde4e8; font-weight: 600; }
        .details .details__label { padding-right: 0; color: #506775; font-weight: 400; }

        .section { position: relative; margin-top: {{ $layout['gap'] }}px; padding: {{ $layout['gap'] }}px 0 0 130px; border-top: 1px solid #dde4e8; }
        .section__title { position: absolute; top: {{ $layout['gap'] }}px; left: 0; width: 112px; color: #006e7d; font-size: 14px; line-height: 20px; }
        .section p + p { margin-top: 8px; }
        .section--plain { padding-top: 0; border-top: 0; }
        .section--plain .section__title { top: 0; }
        .section--new-page { margin-top: 0; page-break-before: always; }
        .section--wide { padding-left: 0; }
        .section--wide .section__title { position: static; width: auto; margin-bottom: 12px; }

        .results { margin-top: {{ $layout['gap'] }}px; padding: 20px 24px 22px; border-radius: 10px; background-color: #f2f5f6; }
        .results__title { margin-bottom: 12px; color: #006e7d; font-size: 14px; line-height: 20px; }
        .stats + .stats { margin-top: 18px; }
        .stat { padding-right: 8px; }
        .stat__value { font-size: 28px; font-weight: 600; line-height: 36px; }
        .stats--four .stat { padding-right: 4px; }
        .stats--four .stat__value { font-size: 23px; line-height: 32px; }
        .stat__source { color: #506775; font-size: 11px; line-height: 17px; }

        .donors { margin-top: 10px; }
        .donors td { padding: 4px 0; }
        .donors__track { margin-top: 6px; height: 8px; border-radius: 4px; background-color: #dde4e8; }
        .donors__bar { height: 8px; border-radius: 4px; background-color: #01cbe1; }
        .donors__amount { font-weight: 600; text-align: right; }

        .letter__paragraph { white-space: pre-line; }
        .letter__together { page-break-before: avoid; }
        .letter--large { font-size: 15px; line-height: 24px; }
        .letter--large p + p { margin-top: 14px; }

        .photos { width: 618px; margin-bottom: 8px; }
        .photos img { display: block; border-radius: 6px; }

        .online-space { height: {{ 110 + $layout['gap'] }}px; page-break-inside: avoid; }
        .online { position: absolute; top: 818px; left: 0; width: 610px; border-radius: 10px; background-color: #003755; color: #ffffff; table-layout: auto; }
        .online table { table-layout: auto; }
        .online__cell { padding: 14px 20px; vertical-align: middle; }
        .online .online__qr { width: 78px; padding-right: 0; }
        .online__qr img { display: block; width: 68px; height: 68px; padding: 5px; border-radius: 6px; background-color: #ffffff; }
        .online__title { margin-bottom: 4px; font-size: 14px; line-height: 20px; }
        .online__label { width: 106px; color: #b3c2ca; }
        .online__value { font-weight: 600; }
        .online a { color: #33d5e7; }

        .method { color: #506775; font-size: 11px; line-height: 17px; }
    </style>
</head>
<body>
    <img class="waves" src="{{ resource_path('reports/waves.svg') }}" alt="">

    <div class="header">
        <table>
            <tr>
                <td><img src="{{ resource_path('reports/logo.svg') }}" width="229" height="36" alt="OceanCleanse"></td>
                <td class="header__title">Impact report</td>
            </tr>
        </table>
    </div>

    <div class="footer"><div class="footer__title">{{ Str::limit($event->title, 60) }}</div></div>

    <h1 @class(['title', 'title--long' => mb_strlen($event->title) > 70])>{{ $event->title }}</h1>

    <table class="details">
        <tr>
            <td class="details__label" width="21.3%">Date</td>
            <td width="36.8%">{{ $event->starts_at->format('l j F Y') }}</td>
            <td class="details__label" width="12.1%">Time</td>
            <td width="29.8%">{{ $event->starts_at->format('H:i') }}{{ $event->ends_at ? '–'.$event->ends_at->format($event->starts_at->isSameDay($event->ends_at) ? 'H:i' : 'j M Y H:i') : '' }}</td>
        </tr>
        <tr>
            <td class="details__label">Location</td>
            <td colspan="3">{{ $event->location }}</td>
        </tr>
        <tr>
            <td class="details__label">Organizer</td>
            <td @if ($event->tags->isEmpty()) colspan="3" @endif>{{ $host->name }}</td>
            @if ($event->tags->isNotEmpty())
                <td class="details__label">{{ $event->tags->count() === 1 ? 'Theme' : 'Themes' }}</td>
                <td>{{ $event->tags->pluck('name')->join(', ') }}</td>
            @endif
        </tr>
    </table>

    @if ($cover)
        <table class="intro">
            <tr>
                <td @class(['intro__summary', 'intro__summary--long' => mb_strlen($result->summary) > 160]) width="40%">
                    <h2 class="results__title">Summary</h2>
                    <p>{{ $result->summary }}</p>
                </td>
                <td width="60%"><img class="intro__photo" src="{{ $cover['src'] }}" width="{{ $cover['width'] }}" height="{{ $cover['height'] }}" alt=""></td>
            </tr>
        </table>
    @else
        <div class="section section--plain">
            <h2 class="section__title">Summary</h2>
            <p>{{ $result->summary }}</p>
        </div>
    @endif

    <div class="section together">
        <h2 class="section__title">Why we did it</h2>
        <p><strong>Our goal.</strong> {{ $event->goal }}</p>
        <p><strong>Why it matters.</strong> {{ $event->impact }}</p>
    </div>

    @if ($stats)
        <div class="results together">
            <h2 class="results__title">What we achieved together</h2>
            @foreach ($stats as $row)
                <table @class(['stats', 'stats--four' => count($row) === 4])>
                    <tr>
                        @foreach ($row as $stat)
                            <td class="stat" width="{{ count($row) === 4 ? 25 : 33.3 }}%">
                                <p class="stat__value">{{ $stat['value'] }}</p>
                                <p>{{ $stat['label'] }}</p>
                                @if ($stat['source'])
                                    <p class="stat__source">{{ $stat['source'] }}</p>
                                @endif
                            </td>
                        @endforeach
                        @if (count($row) < 3)
                            <td></td>
                        @endif
                    </tr>
                </table>
            @endforeach
        </div>
    @endif

    @if ($showsAverage)
        <div class="section section--plain together">
            <h2 class="section__title">Donations</h2>
            <p><strong>{{ $figures->donationCount }} donations</strong> came in, <strong>{{ ResultType::Euro->format(round($figures->raised() / $figures->donationCount, 2)) }}</strong> on average.</p>
            @if ($showsDonors)
                <table class="donors">
                    <tr>
                        <td width="30%">People who took part</td>
                        <td width="54%"><div class="donors__track"><div class="donors__bar" style="width: {{ round($figures->raisedByParticipants / $figures->raised() * 100) }}%"></div></div></td>
                        <td class="donors__amount" width="16%">{{ ResultType::Euro->format($figures->raisedByParticipants) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $figures->otherDonors }} other donors</td>
                        <td><div class="donors__track"><div class="donors__bar" style="width: {{ round($figures->raisedByVisitors / $figures->raised() * 100) }}%"></div></div></td>
                        <td class="donors__amount">{{ ResultType::Euro->format($figures->raisedByVisitors) }}</td>
                    </tr>
                </table>
            @endif
        </div>
    @endif

    <div @class(['section', 'section--plain' => $layout['split'] || ($stats && ! $showsAverage), 'section--new-page' => $layout['split'], 'letter--large' => $layout['split'] && ! $photos])>
        <h2 class="section__title">A thank-you from {{ $host->first_name }}</h2>
        <p>To everyone who took part,</p>
        @foreach ($paragraphs as $paragraph)
            <p class="letter__paragraph">{{ $paragraph }}</p>
        @endforeach
        <p class="letter__together">With thanks, <strong>{{ $host->name }}</strong></p>
    </div>

    @if ($photos)
        @foreach ($photos as $row)
            <div @class(['together', 'section section--wide' => $loop->first])>
                @if ($loop->first)
                    <h2 class="section__title">Photos from the day</h2>
                @endif
                <table class="photos">
                    <tr>
                        @foreach ($row as $photo)
                            <td><img src="{{ $photo['src'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" alt=""></td>
                        @endforeach
                    </tr>
                </table>
            </div>
        @endforeach
    @endif

    <div class="section together">
        <h2 class="section__title">About the figures</h2>
        <p class="method">Confirmed by <strong>{{ $host->name }}</strong>, the organizer, on {{ $result->published_at->format('j F Y') }}. Cancellations and no-shows are left out, volunteer hours are people times the length of the event, and only paid donations count.{{ $hasOwnResults ? ' The organizer counted the other results.' : '' }} People are counted, not named. Report made on {{ now()->format('j F Y') }}.</p>
    </div>

    <div class="online-space">
        <table class="online">
            <tr>
                <td class="online__cell online__qr"><img src="{{ $qr }}" alt=""></td>
                <td class="online__cell">
                    <h2 class="online__title">Keep the wave going</h2>
                    <table>
                        <tr>
                            <td class="online__label">This result</td>
                            <td class="online__value"><a href="{{ route('events.impact', $event) }}">{{ Str::after(route('events.impact', $event), '://') }}</a></td>
                        </tr>
                        @if ($nextEvent)
                            <tr>
                                <td class="online__label">Next event</td>
                                <td class="online__value"><a href="{{ route('events.show', $nextEvent) }}">{{ Str::limit($nextEvent->title, 50) }}</a></td>
                            </tr>
                            <tr>
                                <td class="online__label">When and where</td>
                                <td class="online__value">{{ $nextEvent->starts_at->format('D j M Y, H:i') }}, {{ Str::limit($nextEvent->location, 28) }}</td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
