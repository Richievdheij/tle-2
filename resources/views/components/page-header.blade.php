{{--
    Page header: breadcrumb, the page's H1, intro, a details row, an aside card and actions at the top right.

    <x-page-header title="Events" intro="…" :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events']]" :back="false">
        <x-slot:details>
            <x-tag tone="success" icon="check">Completed</x-tag>
            <x-meta-item icon="calendar">{{ $event->date }}</x-meta-item>
        </x-slot:details>
        <x-slot:aside><x-organizer-card … /></x-slot:aside>
    </x-page-header>

    Props: title (required), intro, crumbs, back (passed to the breadcrumb). Slots: $details, $aside, $actions.
--}}
@props([
    'title',
    'intro' => null,
    'crumbs' => [],
    'back' => true,
])

<header {{ $attributes->class('page-header') }}>
    <div class="container page-header__inner">
        <div class="page-header__content">
            @if ($crumbs)
                <x-breadcrumb :crumbs="$crumbs" :back="$back" />
            @endif

            <h1 class="page-header__title">{{ $title }}</h1>

            @if ($intro)
                <p class="page-header__intro">{{ $intro }}</p>
            @endif

            @isset($details)
                <div class="page-header__details">
                    <div class="page-header__detail-list">{{ $details }}</div>
                </div>
            @endisset

            @if ($slot->isNotEmpty())
                <div class="page-header__extra">{{ $slot }}</div>
            @endif
        </div>

        @isset($aside)
            <div class="page-header__aside">{{ $aside }}</div>
        @endisset

        @isset($actions)
            <div class="page-header__actions">{{ $actions }}</div>
        @endisset
    </div>
</header>
