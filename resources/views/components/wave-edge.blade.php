{{--
    Wave edge: layered waves at the bottom of a section, the front one in the next section's colour.
    <x-wave-edge to="page" />
    Props: to: page|surface|accent|inverse, or water for a layer of water inside a card.
--}}
@props([
    'to' => 'page',
])

<svg {{ $attributes->class(['wave-edge', 'wave-edge--to-'.$to]) }} viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <path class="wave-edge__back" d="M0 34C240 6 480 6 720 30C960 54 1200 58 1440 26V120H0Z"/>
    <path class="wave-edge__middle" d="M0 68C300 42 560 42 840 64C1100 84 1300 82 1440 62V120H0Z"/>
    <path class="wave-edge__front" d="M0 102C360 84 720 84 1080 98C1260 105 1380 104 1440 98V120H0Z"/>
</svg>
