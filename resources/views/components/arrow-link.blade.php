{{--
    Arrow link: a text link with a cyan arrow circle. Always navigates; for an action use <x-button>.
    <x-arrow-link :href="route('projects.index')">View all projects</x-arrow-link>
    Props: href (without it renders a non-clickable placeholder), stretched (the whole card is clickable), inverse (on a photo or navy).
--}}
@props([
    'href' => null,
    'stretched' => false,
    'inverse' => false,
])

<a {{ $attributes->class(['arrow-link', 'arrow-link--inverse' => $inverse, 'arrow-link--stretched' => $stretched]) }} @if ($href) href="{{ $href }}" @endif>
    <span class="arrow-link__circle" aria-hidden="true">
        <x-icon name="arrow-right" />
    </span>
    <span class="arrow-link__label">{{ $slot }}</span>
</a>
