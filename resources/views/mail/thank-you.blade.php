{{-- Thank-you mail after an event, for light and dark mode. Tables and inline styles, because mail apps ignore most CSS. --}}
@php
    $font = "font-family: Figtree, system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>Look what we did together</title>
    <style>
        :root { color-scheme: light dark; supported-color-schemes: light dark; }

        @media (max-width: 620px) {
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .heading { font-size: 30px !important; line-height: 36px !important; }
            .lead { font-size: 17px !important; line-height: 26px !important; }
        }

        @media (prefers-color-scheme: dark) {
            body, .page { background-color: #01283c !important; }
            .text { color: #ffffff !important; }
            .muted { color: #b3c2ca !important; }
            .link { color: #33d5e7 !important; }
            .avatar { background-color: #2e5670 !important; color: #ffffff !important; }
            .fade-1 { color: #b3c2ca !important; }
            .fade-2 { color: #738793 !important; }
            .fade-3 { color: #506775 !important; }
            .fade-4 { color: #2e5670 !important; }
            .logo-light { display: none !important; }
            .logo-dark { display: block !important; max-height: none !important; }
        }

        [data-ogsc] .logo-light { display: none !important; }
        [data-ogsc] .logo-dark { display: block !important; max-height: none !important; }
        [data-ogsc] .text { color: #ffffff !important; }
        [data-ogsc] .muted { color: #b3c2ca !important; }
        [data-ogsc] .link { color: #33d5e7 !important; }
    </style>
</head>
<body class="page" style="margin: 0; padding: 0; background-color: #ffffff;">
    <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
        {{ $host->first_name }} wrapped up {{ $event->title }} and wrote you a thank-you.
    </div>

    <table class="page" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px;">

                    {{-- Logo: on a white badge that only shows when an app darkens the mail, or the white logo where the app supports dark mode --}}
                    <tr>
                        <td align="center" style="padding: 28px 24px 0;">
                            <a href="{{ route('home') }}" style="display: inline-block; text-decoration: none;">
                                <img class="logo-light" src="{{ $message->embed(public_path('images/mail/logo.png')) }}" width="195" height="64" alt="OceanCleanse" style="display: block; border: 0;">
                                <img class="logo-dark" src="{{ $message->embed(public_path('images/mail/logo-dark.png')) }}" width="171" height="40" alt="OceanCleanse" style="display: none; max-height: 0; margin: 12px; border: 0; mso-hide: all;">
                            </a>
                        </td>
                    </tr>

                    {{-- Heading and a personal line --}}
                    <tr>
                        <td class="px" align="center" style="padding: 36px 72px 0; {{ $font }}">
                            <h1 class="heading text" style="margin: 0; color: #003755; font-size: 38px; line-height: 44px; font-weight: 600; letter-spacing: -0.02em; {{ $font }}">
                                You made waves{{ $firstName ? ', '.$firstName : '' }}.
                            </h1>
                            <p class="lead muted" style="margin: 16px 0 0; color: #506775; font-size: 18px; line-height: 28px; {{ $font }}">
                                @if ($role === 'joined')
                                    You were there at {{ $event->title }}. Thanks to you, the water is a little cleaner today.
                                @elseif ($role === 'donated')
                                    Your donation helped make {{ $event->title }} happen. Thank you for being part of it.
                                @else
                                    You couldn't make it to {{ $event->title }} this time, but you were part of the crew all the same.
                                @endif
                            </p>
                        </td>
                    </tr>

                    {{-- Photo of the day, with the waves along the bottom --}}
                    <tr>
                        <td style="padding-top: 40px; line-height: 0; font-size: 0;">
                            <a href="{{ route('events.impact', $event) }}">
                                <img src="{{ $message->embedData($photo, 'photo.jpg', 'image/jpeg') }}" width="600" alt="Photo of {{ $event->title }}" style="display: block; width: 100%; height: auto; border: 0;">
                            </a>
                        </td>
                    </tr>

                    {{-- The start of the host's thank-you, fading out: the rest is on the impact page --}}
                    @if ($teaser)
                        <tr>
                            <td class="px" align="center" style="padding: 48px 72px 0; {{ $font }}">
                                <div class="avatar" style="width: 48px; height: 48px; line-height: 48px; margin: 0 auto; border-radius: 24px; background-color: #e0f8fb; color: #003755; font-size: 16px; font-weight: 600; text-align: center; {{ $font }}">{{ Str::upper(Str::substr($host->first_name, 0, 1).Str::substr($host->last_name ?? '', 0, 1)) }}</div>
                                <p class="text" style="margin: 12px 0 0; color: #003755; font-size: 16px; line-height: 22px; font-weight: 600; {{ $font }}">{{ $host->first_name }} wrote you a thank-you</p>
                                <p class="muted" style="margin: 2px 0 0; color: #506775; font-size: 14px; line-height: 20px; {{ $font }}">Organizer of {{ $event->title }}</p>

                                <p class="text" style="margin: 24px 0 0; color: #003755; font-size: 17px; line-height: 28px; {{ $font }}">
                                    “{{ $teaser['text'] }}
                                    @foreach ($teaser['fading'] as $word)
                                        <span class="fade-{{ $loop->iteration }}" style="color: {{ ['#506775', '#738793', '#b3c2ca', '#dde4e8'][$loop->index] ?? '#dde4e8' }};">{{ $word }}{{ $loop->last ? '…' : '' }}</span>
                                    @endforeach
                                </p>
                            </td>
                        </tr>
                    @endif

                    {{-- The way to the impact page, with a reason right under the button --}}
                    <tr>
                        <td class="px" align="center" style="padding: 32px 72px 0; {{ $font }}">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="background-color: #01cbe1; border-radius: 2px;">
                                        <a href="{{ route('events.impact', $event) }}" style="display: inline-block; padding: 16px 32px; color: #003755; font-size: 14px; line-height: 16px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; text-decoration: none; white-space: nowrap; {{ $font }}">{{ $teaser ? 'Read the whole story' : 'See what we did together' }}</a>
                                    </td>
                                </tr>
                            </table>
                            <p class="muted" style="margin: 12px 0 0; color: #506775; font-size: 14px; line-height: 20px; {{ $font }}">
                                @if ($photoCount > 0)
                                    {{ Str::plural('photo', $photoCount, prependCount: true) }} and the results are waiting for you.
                                @else
                                    Everything you did together is waiting for you.
                                @endif
                            </p>
                        </td>
                    </tr>

                    {{-- Next event, set apart by a short line --}}
                    <tr>
                        <td align="center" style="padding: 48px 24px 0;">
                            <table role="presentation" width="48" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="border-top: 2px solid #01cbe1; font-size: 0; line-height: 0;">&nbsp;</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="px muted" align="center" style="padding: 24px 72px 0; color: #506775; font-size: 16px; line-height: 24px; {{ $font }}">
                            Ready for the next one? <a class="link" href="{{ route('events.index') }}" style="color: #006e7d; font-weight: 600;">Find an event</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        {{-- From the page into the dark footer, across the full width as on the site --}}
        <tr>
            <td style="padding-top: 56px; line-height: 0; font-size: 0;">
                <img src="{{ $message->embed(public_path('images/mail/wave-footer.png')) }}" width="600" height="40" alt="" style="display: block; width: 100%; height: auto; border: 0;">
            </td>
        </tr>
        <tr>
            <td class="px" align="center" style="background-color: #003755; padding: 16px 72px 40px; {{ $font }}">
                <img src="{{ $message->embed(public_path('images/mail/logo-dark.png')) }}" width="137" height="32" alt="OceanCleanse" style="display: block; margin: 0 auto; border: 0;">
                <p style="margin: 12px 0 0; color: #ffffff; font-size: 14px; line-height: 20px;">Together we keep rivers and oceans clean.</p>
                <p style="margin: 24px 0 0; color: #b3c2ca; font-size: 12px; line-height: 18px;">
                    You get this email because you {{ match ($role) { 'joined' => 'joined', 'donated' => 'donated to', default => 'signed up for' } }} {{ $event->title }}.<br>
                    © {{ now()->year }} {{ config('app.name') }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
