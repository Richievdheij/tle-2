@php
    $count = $event->participantCount();
@endphp

<x-layouts.app :title="'Join '.$event->title" flush>
    <div class="event-page">
        <x-event-header
            :event="$event"
            :heading="'Join '.$event->title"
            lead="Signing up takes a minute. Taking part is free, and you do not have to donate."
            :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title, 'href' => route('events.show', $event)], ['label' => 'Join']]"
            :back="route('events.show', $event)"
        />

        <div class="container event-page__body">
            <section class="event-page__card" aria-labelledby="details-title">
                <div class="event-page__section">
                    <h2 class="event-page__title" id="details-title">{{ auth()->check() ? 'You join with your account' : 'Your details' }}</h2>
                    <p class="event-page__hint">
                        You help clean up at {{ $event->location }} on {{ $event->starts_at->format('l j F') }}, from {{ $event->starts_at->format('H:i') }}@if ($event->ends_at) to {{ $event->ends_at->format('H:i') }}@endif.
                    </p>
                </div>

                <form class="event-page__form" method="POST" action="{{ route('events.participants.store', $event) }}">
                    @csrf

                    @auth
                        <div class="event-page__person">
                            <x-avatar :name="auth()->user()->name" size="md" tone="primary" />
                            <p><strong>{{ auth()->user()->name }}</strong><br><span class="event-page__hint">{{ auth()->user()->email }}</span></p>
                        </div>
                        @error('email')
                            <x-alert tone="error" :dismissible="false">{{ $message }}</x-alert>
                        @enderror
                    @else
                        <x-field name="name" label="Your name" placeholder="Your first and last name" autocomplete="name" required />
                        <x-field name="email" type="email" label="Email address" placeholder="name@example.com" hint="We only use it for this event." autocomplete="email" required />
                    @endauth

                    <x-checkbox name="anonymous" label="Join anonymously: others see 'Anonymous participant' instead of your name" />

                    <div class="event-page__actions">
                        <x-button variant="accent" type="submit" arrow>Join event</x-button>
                        <x-button variant="secondary" :href="route('events.show', $event)">Cancel</x-button>
                    </div>
                </form>
            </section>

            <aside class="event-page__aside" aria-label="About this event">
                <section class="event-page__signup" aria-labelledby="summary-title">
                    <div class="event-page__signup-top">
                        <x-date-block :date="$event->starts_at" />
                        <div>
                            <h2 class="event-page__signup-title" id="summary-title">{{ $event->title }}</h2>
                            <p class="event-page__signup-text">{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) – {{ $event->ends_at->format('H:i') }}@endif | {{ $event->location }}</p>
                        </div>
                    </div>

                    <div class="event-page__spots">
                        <p class="event-page__count">
                            <strong class="event-page__number">{{ $count }}</strong>
                            {{ $event->showsSpots() ? 'of '.$event->capacity.' spots taken' : ($count === 1 ? 'person joined' : 'people joined') }}
                        </p>
                        @if ($event->showsSpots())
                            <progress class="event-page__bar" max="{{ $event->capacity }}" value="{{ min($count, $event->capacity) }}" aria-hidden="true"></progress>
                        @endif
                    </div>

                    <x-wave-edge to="water" />
                </section>

                <x-organizer-card :name="$event->host->name" fact="Organizer" />
            </aside>
        </div>
    </div>
</x-layouts.app>
