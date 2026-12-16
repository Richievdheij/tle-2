@php
    $count = $event->participantCount();
    $named = $event->participants->filter(fn ($participant) => $participant->status->tookPart() && $participant->show_name);
    $spotsLeft = $event->spotsLeft();
    $open = $event->isOpenForSignUp();
    $started = $event->hasStarted();
    $ended = $event->status === 'ended';
    $isPublic = in_array($event->status, ['published', 'ended'], true);
    $canWrapUp = auth()->user()?->can('wrapUp', $event) ?? false;

    $lead = match (true) {
        $ended => 'Discover what we achieved together.',
        $event->isOngoing() => 'This event is taking place now.',
        $hasJoined => 'Thank you for being part of this clean-up!',
        $open => 'Come on your own or bring a friend. Every pair of hands helps.',
        default => null,
    };
@endphp

<x-layouts.app
    :title="$event->title"
    :preview="[
        'title' => $event->title,
        'text' => $event->starts_at->format('D j M Y, H:i').' | '.$event->location.'. '.$event->goal,
        'image' => route('events.share-image', $event),
    ]"
    flush
>
    <div class="cleanup">
        <x-event-header
            :event="$event"
            :lead="$lead"
            :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title]]"
            :back="route('events.index')"
        >
            <x-slot:tags>
                <x-event-status :event="$event" />
                @foreach ($event->tags as $tag)
                    <x-tag tone="category">{{ $tag->name }}</x-tag>
                @endforeach
            </x-slot:tags>
        </x-event-header>

        <div class="container cleanup__body">
            <section class="cleanup__bar cleanup__panel" aria-label="Event details and registration">
                <div class="cleanup__fact">
                    <span class="cleanup__icon"><x-icon name="calendar" size="24" /></span>
                    <div>
                        <span class="cleanup__label">Date</span>
                        <strong><time datetime="{{ $event->starts_at->toDateString() }}">{{ $event->starts_at->format('D, j F Y') }}</time></strong>
                    </div>
                </div>

                <div class="cleanup__fact">
                    <span class="cleanup__icon"><x-icon name="clock" size="24" /></span>
                    <div>
                        <span class="cleanup__label">Time @if ($event->duration()) | {{ $event->duration() }} @endif</span>
                        <strong>
                            <time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->format('H:i') }}</time>
                            @if ($event->ends_at)
                                – <time datetime="{{ $event->ends_at->toIso8601String() }}">{{ $event->ends_at->format($event->starts_at->isSameDay($event->ends_at) ? 'H:i' : 'j M Y H:i') }}</time>
                            @endif
                        </strong>
                    </div>
                </div>

                <div class="cleanup__fact">
                    <span class="cleanup__icon"><x-icon name="map-pin" size="24" /></span>
                    <div>
                        <span class="cleanup__label">Location</span>
                        <strong>{{ $event->location }}</strong>
                    </div>
                </div>

                <div class="cleanup__action">
                    @if ($ended)
                        <x-button variant="accent" :href="route('events.impact', $event)" arrow block>See our impact</x-button>
                    @elseif ($hasJoined)
                        <x-tag tone="success" icon="check">You're part of the team!</x-tag>
                    @elseif ($open)
                        <x-button variant="accent" :href="route('events.participants.create', $event)" arrow block>Join for free</x-button>
                        <p class="event-page__hint">
                            @auth
                                No donation required.
                            @else
                                No account or donation needed.
                            @endauth
                        </p>
                    @elseif ($started)
                        <strong>Registration closed</strong>
                        <span class="event-page__hint">This event has started.</span>
                    @elseif (! $isPublic)
                        <strong>Registration unavailable</strong>
                        <span class="event-page__hint">This event is not published.</span>
                    @elseif ($event->isFull())
                        <strong>This event is full.</strong>
                        <x-button variant="link" :href="route('events.index')">Explore other events</x-button>
                    @else
                        <strong>Registration closed</strong>
                    @endif
                </div>
            </section>

            <div @class(['cleanup__columns', 'cleanup__columns--host' => $canWrapUp])>
                @if ($canWrapUp)
                    <section class="cleanup__panel cleanup__host">
                        <h2 class="event-page__title">Your event</h2>
                        <p>Say thank you and show what you achieved together.</p>
                        <div class="cleanup__wrap-up">
                            <x-button :href="route('host.events.wrap-up.edit', $event)" block>Wrap up your event</x-button>
                        </div>
                    </section>
                @endif

                <div class="cleanup__main">
                    <article class="cleanup__panel">
                        <section class="cleanup__section">
                            <h2 class="event-page__title">{{ $started ? 'Our goal together' : 'What we’ll do together' }}</h2>
                            <p class="event-page__text">{{ $event->goal }}</p>
                        </section>
                        <section class="cleanup__impact">
                            <h2 class="event-page__title">{{ $started ? 'Why it matters' : 'The difference you’ll make' }}</h2>
                            <p class="event-page__text">{{ $event->impact }}</p>
                            <x-wave-edge to="water" />
                        </section>
                    </article>

                    <section class="cleanup__team cleanup__panel" aria-label="Organizer and participants">
                        <div class="cleanup__person">
                            <x-avatar :name="$event->host->name" size="md" tone="primary" />
                            <div>
                                <p class="event-page__hint">Organized by</p>
                                <strong>{{ $event->host->name }}</strong>
                            </div>
                        </div>
                        @if ($count === 0)
                            <div class="cleanup__person">
                                <span class="cleanup__icon"><x-icon name="users" /></span>
                                <div>
                                    <p class="event-page__hint">{{ $started ? 'Who took part' : 'Who’s joining' }}</p>
                                    <strong>{{ $open ? 'Be the first to join' : 'No participants' }}</strong>
                                </div>
                            </div>
                        @else
                            <x-people
                                :class="$count > 1 ? 'cleanup__people' : ''"
                                :label="$started ? 'Who took part' : 'Who’s joining'"
                                :names="$named->pluck('public_name')"
                                :total="$count"
                            />
                        @endif
                        @if ($event->showsSpots())
                            <div class="event-page__spots cleanup__spots">
                                <p class="event-page__count">
                                    <strong class="event-page__number">{{ $count }}</strong>
                                    of {{ $event->capacity }} spots taken
                                    @if ($open)
                                        <span class="event-page__hint cleanup__left">{{ $spotsLeft === 1 ? '1 spot left' : $spotsLeft.' spots left' }}</span>
                                    @endif
                                </p>
                                <progress class="event-page__bar" max="{{ $event->capacity }}" value="{{ min($count, $event->capacity) }}" aria-hidden="true"></progress>
                            </div>
                        @endif
                    </section>
                </div>

                <aside class="cleanup__panel cleanup__welcome" aria-label="Taking part">
                    @if ($open && ! $hasJoined)
                        <h2 class="event-page__title">First time? Welcome!</h2>
                        <p>You can join on your own and keep your name private.</p>
                        <h3 class="cleanup__label">Why join?</h3>
                        <ul class="cleanup__reasons" role="list">
                            <li class="cleanup__reason">
                                <span class="cleanup__icon"><x-icon name="check" /></span>
                                <p><strong>Help the host prepare.</strong> Let them know you’re coming.</p>
                            </li>
                            <li class="cleanup__reason">
                                <span class="cleanup__icon"><x-icon name="check" /></span>
                                <p><strong>See your impact.</strong> Check back for results after the clean-up.</p>
                            </li>
                            <li class="cleanup__reason">
                                <span class="cleanup__icon"><x-icon name="check" /></span>
                                <p><strong>Meet other volunteers.</strong> Spend time with people who care about clean water.</p>
                            </li>
                        </ul>
                    @elseif ($ended || $started)
                        <h2 class="event-page__title">Our impact together</h2>
                        <p>Once the organizer shares the results, you can see what everyone achieved together.</p>
                    @elseif ($hasJoined)
                        <h2 class="event-page__title">See you there!</h2>
                        <p>Save the date and come back after the event to see the results.</p>
                    @elseif (! $isPublic)
                        <h2 class="event-page__title">Event preview</h2>
                        <p>People can join once the event is published and places are available.</p>
                    @else
                        <h2 class="event-page__title">Join another clean-up</h2>
                        <p>Check the events calendar for another opportunity to take part.</p>
                    @endif

                    <div class="cleanup__links">
                        @if ($event->isComingUp())
                            <a href="{{ route('events.calendar', $event) }}">
                                <x-icon name="calendar" /> Add to calendar
                            </a>
                        @endif
                        <a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($event->location) }}" target="_blank" rel="noopener noreferrer">
                            <x-icon name="map-pin" /> View on map
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.app>
