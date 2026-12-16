{{--
    Event status: the tag that says where an event stands, with the same name and colour on every page.

    <x-event-status :event="$event" />

    Props: event (required), host (true on the host's own pages: an ended event is then "Ready to wrap up").
--}}
@props([
    'event',
    'host' => false,
])

@php
    $status = $event->statusTag($host);
@endphp

<x-tag {{ $attributes }} :tone="$status['tone']" :icon="$status['icon']">{{ $status['label'] }}</x-tag>
