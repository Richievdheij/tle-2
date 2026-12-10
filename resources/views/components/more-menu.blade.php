{{--
    More menu: a three-dots <details> that opens an <x-dropdown-menu>. resources/js/app.js adds Escape and click-outside.

    <x-more-menu>
        <x-menu-item icon="download">Export</x-menu-item>
        <x-slot:footer><x-menu-item tone="danger" icon="trash" command="show-modal" commandfor="delete-event">Delete</x-menu-item></x-slot:footer>
    </x-more-menu>

    <x-more-menu label="Manage event" labelled>…</x-more-menu> shows the label beside a water-filled circle, for a menu that has to stand out.

    Props: open, label (default "More actions"), labelled (visible label beside the dots), align: end|start, $footer slot.
--}}
@props([
    'open' => false,
    'label' => null,
    'labelled' => false,
    'align' => 'end',
])

<details {{ $attributes->class(['more-menu', 'more-menu--start' => $align === 'start', 'more-menu--labelled' => $labelled]) }} data-disclosure @if ($open) open @endif>
    <summary class="more-menu__trigger">
        @if ($labelled)
            <span class="more-menu__bubble"><x-icon class="more-menu__dots" name="more" /></span>
            <span class="more-menu__label">{{ $label ?? 'More actions' }}</span>
        @else
            <x-icon name="more" />
            <span class="sr-only">{{ $label ?? 'More actions' }}</span>
        @endif
    </summary>

    <x-dropdown-menu class="more-menu__panel">
        {{ $slot }}

        @isset($footer)
            <x-slot:footer>{{ $footer }}</x-slot:footer>
        @endisset
    </x-dropdown-menu>
</details>
