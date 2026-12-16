{{--
    Event card: photo, tag, title, date, location and a "View event" cue. The whole card is one link (the title).

    <x-event-card :href="route('events.show', $event)" :title="$event->title" :date="$date" :location="$event->location" :image="$event->photo_url" :alt="$event->photo_alt" tag="Cleanup" />

    Props: title (required), href (required), date, location, image, alt (required with image), badge (short date on the photo), host, going (number of people), tag, tagTone (default category), linkLabel, level (default 3).
--}}
@props([
    'title',
    'href',
    'date' => null,
    'location' => null,
    'image' => null,
    'alt' => null,
    'badge' => null,
    'host' => null,
    'going' => null,
    'tags' => null,
    'tagTone' => 'category',
    'linkLabel' => null,
    'level' => 3,
])

@php
    if ($image && $alt === null) {
        throw new InvalidArgumentException('<x-event-card> needs `alt` text for its image.');
    }
@endphp

<article {{ $attributes->class('event-card') }}>
    <div class="event-card__media">
        @if ($image)
            <img class="event-card__photo" src="{{ $image }}" alt="{{ $alt }}" width="960" height="640" loading="lazy">
        @endif

        @if ($badge)
            <span class="event-card__badge" aria-hidden="true">{{ $badge }}</span>
        @endif
    </div>

    <div class="event-card__content">
        @if ($tags?->isNotEmpty())
            @foreach ($tags as $tag)
                <span class="event-card__tag"><x-tag :tone="$tagTone">{{ $tag->name }}</x-tag></span>
            @endforeach
        @endif

        <h{{ $level }} class="event-card__title">
            <a class="event-card__link" href="{{ $href }}">{{ $title }}</a>
        </h{{ $level }}>

        @if ($date)
            <p class="event-card__meta">
                <x-icon class="event-card__meta-icon" name="calendar" />
                <span>{{ $date }}</span>
            </p>
        @endif

        @if ($location)
            <p class="event-card__meta">
                <x-icon class="event-card__meta-icon" name="map-pin" />
                <span>{{ $location }}</span>
            </p>
        @endif

        @if ($host)
            <p class="event-card__meta">
                <x-icon class="event-card__meta-icon" name="users" />
                <span>Hosted by <strong class="event-card__host">{{ $host }}</strong>@if ($going) | {{ $going }} going @endif</span>
            </p>
        @endif

        <span class="event-card__cta" aria-hidden="true">
            <span class="event-card__circle"><x-icon name="arrow-right" /></span>
            <span class="event-card__cta-label">{{ $linkLabel ?? 'View event' }}</span>
        </span>
    </div>
</article>
