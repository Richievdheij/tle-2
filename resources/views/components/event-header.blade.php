{{--
    Event header: the cover photo behind the breadcrumb, title and when and where, ending in a wave.

    <x-event-header :event="$event" :crumbs="[['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title]]" />

    Props: event (required), crumbs, back (passed to the breadcrumb), heading (defaults to the title), lead. Slot: $tags above the title.
--}}
@props([
    'event',
    'crumbs' => [],
    'back' => true,
    'heading' => null,
    'lead' => null,
])

<header {{ $attributes->class('event-header') }}>
    <img
        @class(['event-header__photo', 'event-header__photo--ocean' => $event->image_url === null])
        src="{{ $event->image_url ?? asset('images/home/hero-ocean.webp') }}"
        alt=""
        fetchpriority="high"
    >

    <div class="container event-header__intro">
        <div class="event-header__crumbs">
            <x-breadcrumb :crumbs="$crumbs" :back="$back" />
        </div>

        @isset($tags)
            <div class="event-header__tags">{{ $tags }}</div>
        @endisset

        <h1 class="event-header__heading">{{ $heading ?? $event->title }}</h1>

        @if ($lead)
            <p class="event-header__lead">{{ $lead }}</p>
        @endif

        <div class="event-header__when">
            <x-meta-item icon="calendar">{{ $event->starts_at->format('l j F Y') }}</x-meta-item>
            <x-meta-item icon="clock">{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) – {{ $event->ends_at->format('H:i') }}@endif</x-meta-item>
            <x-meta-item icon="map-pin">{{ $event->location }}</x-meta-item>
        </div>
    </div>

    <x-wave-edge to="page" />
</header>
