@php
    $count = $event->participantCount();
    $named = $event->participants->filter(
        fn($participant) => $participant->status->tookPart() && $participant->show_name
    );
    $anonymous = $count - $named->count();
    $ended = $event->status === 'ended';
    $isPublic = in_array($event->status, ['published', 'ended'], true);
    $started = $event->hasStarted();
    $open = $event->isOpenForSignUp();
    $remaining = $event->capacity === null ? null : max(0, $event->capacity - $count);
    $start = $event->starts_at;
    $end = $event->ends_at;
    $minutes = $end && $end->gt($start) ? (int) $start->diffInMinutes($end) : 0;
    $duration = trim(implode(' ', array_filter([
        $minutes >= 60 ? intdiv($minutes, 60) . ' hr' : null,
        $minutes % 60 ? ($minutes % 60) . ' min' : null,
    ])));
    $lead = match (true) {
        $ended => 'Discover what we achieved together.',
        $event->isOngoing() => 'This event is taking place now.',
        $hasJoined => 'Thank you for being part of this clean-up!',
        $open => 'Come on your own or bring a friend. Every pair of hands helps.',
        default => null,
    };
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($event->location);
    $calendar = null;

    if ($event->status === 'published' && !$started) {
        $escapeIcs = static fn(string $text) => strtr($text, [
            '\\' => '\\\\',
            ',' => '\\,',
            ';' => '\\;',
            "\r\n" => '\\n',
            "\n" => '\\n',
            "\r" => '\\n',
        ]);
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//OceanCleanse//Events//EN',
            'BEGIN:VEVENT',
            'UID:clean-up-' . $event->getKey() . '@' . request()->getHost(),
            'DTSTAMP:' . now('UTC')->format('Ymd\THis\Z'),
            'DTSTART:' . $start->copy()->utc()->format('Ymd\THis\Z'),
            $minutes > 0 ? 'DTEND:' . $end->copy()->utc()->format('Ymd\THis\Z') : null,
            'SUMMARY:' . $escapeIcs($event->title),
            'LOCATION:' . $escapeIcs($event->location),
            'URL:' . route('events.show', $event),
            'END:VEVENT',
            'END:VCALENDAR',
        ];
        $ics = '';
        foreach (array_filter($lines) as $line) {
            while (strlen($line) > 75) {
                $part = mb_strcut($line, 0, 75, 'UTF-8');
                $ics .= $part . "\r\n";
                $line = ' ' . substr($line, strlen($part));
            }
            $ics .= $line . "\r\n";
        }
        $calendar = 'data:text/calendar;charset=utf-8;base64,' . base64_encode($ics);
    }
@endphp

<x-layouts.app :title="$event->title" flush>
    <div class="cleanup">
        <x-event-header :event="$event" :lead="$lead" :crumbs="[
        ['label' => 'Home', 'href' => route('home')],
        ['label' => 'Events', 'href' => route('events.index')],
        ['label' => $event->title],
    ]" :back="route('events.index')">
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
                        <strong><time
                                datetime="{{ $start->toDateString() }}">{{ $start->format('D, j F Y') }}</time></strong>
                    </div>
                </div>

                <div class="cleanup__fact">
                    <span class="cleanup__icon"><x-icon name="clock" size="24" /></span>
                    <div>
                        <span class="cleanup__label">Time @if ($duration) · {{ $duration }} @endif</span>
                        <strong>
                            <time datetime="{{ $start->toIso8601String() }}">{{ $start->format('H:i') }}</time>
                            @if ($end)
                                – <time
                                    datetime="{{ $end->toIso8601String() }}">{{ $end->format($start->isSameDay($end) ? 'H:i' : 'j M Y H:i') }}</time>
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
                        <x-button variant="accent" :href="route('events.impact', $event)" arrow block>See our
                            impact</x-button>
                    @elseif ($hasJoined)
                        <x-tag tone="success" icon="check">You're part of the team!</x-tag>
                    @elseif ($open)
                        <x-button variant="accent" :href="route('events.participants.create', $event)" arrow block>Join for
                            free</x-button>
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
                    @elseif (!$isPublic)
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

            <div class="cleanup__columns">
                <div class="cleanup__main">
                    <article class="cleanup__panel">
                        <section class="cleanup__section">
                            <h2 class="event-page__title">
                                {{ $started ? 'Our goal together' : 'What we’ll do together' }}</h2>
                            <p class="event-page__text">{{ $event->goal }}</p>
                        </section>
                        <section class="cleanup__impact">
                            <h2 class="event-page__title">
                                {{ $started ? 'Why it matters' : 'The difference you’ll make' }}</h2>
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
                        <div class="cleanup__person">
                            <span class="cleanup__icon"><x-icon name="users" /></span>
                            <div>
                                <p class="event-page__hint">{{ $started ? 'Who took part' : 'Who’s joining' }}</p>
                                <strong>
                                    @if ($count === 0)
                                        {{ $open ? 'Be the first to join' : 'No participants' }}
                                    @elseif ($count === $anonymous)
                                        {{ $count === 1 ? '1 anonymous participant' : $count . ' anonymous participants' }}
                                    @else
                                        {{ $count === 1 ? '1 participant' : $count . ' participants' }}
                                    @endif
                                </strong>
                                @if ($open && $remaining !== null)
                                    <p class="event-page__hint">
                                        {{ $remaining === 1 ? '1 spot left' : $remaining . ' spots left' }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($event->capacity)
                            <div class="event-page__spots cleanup__spots">
                                <p class="event-page__count">
                                    <strong class="event-page__number">{{ $count }}</strong>
                                    of {{ $event->capacity }} spots taken
                                </p>
                                <progress class="event-page__bar" max="{{ $event->capacity }}" value="{{ min($count, $event->capacity) }}" aria-hidden="true"></progress>
                            </div>
                        @endif
                        @if ($named->isNotEmpty())
                            <details class="cleanup__list" open>
                                <summary>View participants</summary>
                                <ul class="cleanup__names" role="list">
                                    @foreach ($named as $participant)
                                        <li class="cleanup__person">
                                            <x-avatar :name="$participant->public_name" size="sm" tone="subtle" />
                                            {{ $participant->public_name }}
                                        </li>
                                    @endforeach
                                    @if ($anonymous)
                                        <li>{{ $anonymous === 1 ? '1 anonymous participant' : $anonymous . ' anonymous participants' }}
                                        </li>
                                    @endif
                                </ul>
                            </details>
                        @endif
                        @if ($count > 0)
                            <p class="event-page__hint cleanup__note">You only see the names people chose to show.</p>
                        @endif
                    </section>

                    @can('wrapUp', $event)
                        <section class="event-page__card">
                            <h2 class="event-page__title">Your event</h2>
                            <p class="event-page__hint">Say thank you and show what you achieved together.</p>
                            <x-button :href="route('host.events.wrap-up.edit', $event)" block>Wrap up your event</x-button>
                        </section>
                    @endcan
                </div>

                <aside class="cleanup__panel cleanup__welcome" aria-label="Taking part">
                    @if ($open && !$hasJoined)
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
                                <p><strong>Meet other volunteers.</strong> Spend time with people who care about clean
                                    water.</p>
                            </li>
                        </ul>
                    @elseif ($ended || $started)
                        <h2 class="event-page__title">Our impact together</h2>
                        <p>Once the organizer shares the results, you can see what everyone achieved together.</p>
                    @elseif ($hasJoined)
                        <h2 class="event-page__title">See you there!</h2>
                        <p>Save the date and come back after the event to see the results.</p>
                    @elseif (!$isPublic)
                        <h2 class="event-page__title">Event preview</h2>
                        <p>People can join once the event is published and places are available.</p>
                    @else
                        <h2 class="event-page__title">Join another clean-up</h2>
                        <p>Check the events calendar for another opportunity to take part.</p>
                    @endif

                    <div class="cleanup__links">
                        @if ($calendar)
                            <a href="{{ $calendar }}" download="oceancleanse-{{ $event->getKey() }}.ics">
                                <x-icon name="calendar" /> Add to calendar
                            </a>
                        @endif
                        <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer">
                            <x-icon name="map-pin" /> View on map
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layouts.app>
