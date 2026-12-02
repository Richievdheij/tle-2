{{--
    Hero: full-width photo, H1 top-left, intro and actions bottom-right. Use in a flush layout.
    <x-hero title="…" image="images/home/hero-ocean.webp" intro="…"><x-slot:actions>…</x-slot:actions></x-hero>
    Props: title, image, alt, intro, position (of the photo), wave (colour below; null for none).
--}}
@props([
    'title',
    'image',
    'alt' => '',
    'intro' => null,
    'position' => '50% 50%',
    'wave' => 'page',
])

<section {{ $attributes->class('hero') }} aria-labelledby="hero-title">
    <img
        class="hero__photo"
        src="{{ asset($image) }}"
        alt="{{ $alt }}"
        fetchpriority="high"
        style="object-position: {{ $position }}"
    >

    <div class="container hero__inner">
        <h1 class="hero__title" id="hero-title">{{ $title }}</h1>

        <div class="hero__body">
            @if ($intro)
                <p class="hero__intro">{{ $intro }}</p>
            @endif

            @isset($actions)
                <div class="hero__actions">{{ $actions }}</div>
            @endisset
        </div>
    </div>

    @if ($wave)
        <x-wave-edge :to="$wave" />
    @endif
</section>
