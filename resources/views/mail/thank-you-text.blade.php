{{-- Plain text version of the thank-you mail, for mail apps without HTML. --}}
You made waves{{ $firstName ? ', '.$firstName : '' }}.

@if ($role === 'joined')
You were there at {{ $event->title }}. Thanks to you, the water is a little cleaner today.
@elseif ($role === 'donated')
Your donation helped make {{ $event->title }} happen. Thank you for being part of it.
@else
You couldn't make it to {{ $event->title }} this time, but you were part of the crew all the same.
@endif

@if ($teaser)
{{ $host->first_name }} wrote you a thank-you:

"{{ trim($teaser['text'].' '.implode(' ', $teaser['fading'])) }}…"

Read the whole story: {{ route('events.impact', $event) }}
@else
See what we did together: {{ route('events.impact', $event) }}
@endif

Ready for the next one? {{ route('events.index') }}

OceanCleanse. Together we keep rivers and oceans clean.
