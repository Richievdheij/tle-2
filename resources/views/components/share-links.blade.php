{{--
    Share links: one button per app, which opens a ready-made post there. The apps are listed in App\Support\Events\ShareMessage.

    <x-share-links :share="$share" labelled />

    Props: share (required; a ShareMessage), labelled (the name of the app under its icon), only (the names of the apps to show; all of them without it).
    An app that takes no text gets data-copy-text: resources/js/components/share.js copies the text on the way there.
--}}
@props([
    'share',
    'labelled' => false,
    'only' => null,
])

<ul {{ $attributes->class(['share-links', 'share-links--labelled' => $labelled]) }} role="list">
    @foreach (collect($share->channels())->when($only, fn ($channels) => $channels->whereIn('name', $only)) as $channel)
        @php
            $link = new Illuminate\View\ComponentAttributeBag([
                'target' => $channel['name'] === 'Email' ? null : '_blank',
                'rel' => $channel['name'] === 'Email' ? null : 'noopener noreferrer',
                'data-copy-text' => $channel['takesText'] ? null : $share->text,
            ]);
        @endphp

        <li>
            @if ($labelled)
                <a {{ $link->class('share-links__link') }} href="{{ $channel['href'] }}">
                    <span class="share-links__icon"><x-icon :name="$channel['icon']" size="24" /></span>
                    <span><span class="sr-only">Share via </span>{{ $channel['name'] }}</span>
                </a>
            @else
                <x-icon-button :attributes="$link" :icon="$channel['icon']" :label="'Share via '.$channel['name']" variant="secondary" :href="$channel['href']" />
            @endif
        </li>
    @endforeach
    {{ $slot }}
</ul>
