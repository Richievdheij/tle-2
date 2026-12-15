{{--
    Tag: a status label on a light tint with a coloured bar.

    <x-tag tone="success" icon="check">Active</x-tag>

    Props: tone: neutral|strong|info|accent|success|warning|error, or category for what something is instead of its state; icon (spinner turns slowly: something is still being waited for).
    The status of an event goes through <x-event-status>.
--}}
@props([
    'tone' => 'neutral',
    'icon' => null,
])

<span {{ $attributes->class(['tag', 'tag--'.$tone]) }}>
    @if ($icon)
        <x-icon class="tag__icon" :name="$icon" size="14" />
    @endif
    <span class="tag__label">{{ $slot }}</span>
</span>
