@php
    $count = $event->participantCount();
    $named = $event->participants->filter(fn ($participant) => $participant->status->tookPart() && $participant->show_name);
    $anonymous = $count - $named->count();
    $isPublic = in_array($event->status, ['published', 'ended'], true);
@endphp

<x-layouts.app :title="$event->title" flush>
    <div class="event-page">
        <x-event-header
            :event="$event"
            :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title]]"
            :back="route('events.index')"
        >
            <x-slot:tags>
                @unless ($isPublic)
                    <x-tag :tone="$event->status === 'rejected' ? 'error' : 'warning'">{{ $event->status === 'review' ? 'In review' : ucfirst($event->status) }}</x-tag>
                @endunless
                @if ($event->isOngoing())
                    <x-tag tone="info">Going on now</x-tag>
                @elseif ($event->status === 'ended')
                    <x-tag tone="success" icon="check">Completed</x-tag>
                @endif
                @foreach ($event->tags as $tag)
                    <x-tag tone="accent">{{ $tag->name }}</x-tag>
                @endforeach
            </x-slot:tags>
        </x-event-header>

        <div class="container event-page__body">
            <div class="event-page__main">
                <section class="event-page__card" aria-labelledby="goal-title">
                    <div class="event-page__section">
                        <h2 class="event-page__title" id="goal-title">The goal</h2>
                        <p class="event-page__text">{{ $event->goal }}</p>
                    </div>

                    <div class="event-page__section">
                        <h2 class="event-page__title">Why it matters</h2>
                        <p class="event-page__text">{{ $event->impact }}</p>
                    </div>
                </section>

                <section class="event-page__card" aria-labelledby="people-title">
                    <h2 class="event-page__title" id="people-title">{{ $event->hasStarted() ? 'Who took part' : 'Who is joining' }}</h2>

                    @if ($count === 0)
                        <p class="event-page__hint">Nobody has joined yet.</p>
                    @else
                        <p class="event-page__hint">
                            {{ $count === 1 ? '1 person joined' : $count.' people joined' }}{{ $anonymous > 0 ? ', '.$anonymous.' of them anonymously' : '' }}. You only see the names people chose to show.
                        </p>

                        @if ($named->isNotEmpty())
                            <ul class="event-page__people" role="list">
                                @foreach ($named as $participant)
                                    <li class="event-page__person">
                                        <x-avatar :name="$participant->public_name" size="sm" :tone="['accent', 'primary', 'subtle'][$loop->index % 3]" />
                                        {{ $participant->public_name }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </section>
            </div>

            <aside class="event-page__aside" aria-label="Taking part">
                <section class="event-page__signup" aria-labelledby="signup-title">
                    <div class="event-page__signup-top">
                        <x-date-block :date="$event->starts_at" />
                        <div>
                            <h2 class="event-page__signup-title" id="signup-title">{{ $event->hasStarted() ? 'When and where' : 'Take part' }}</h2>
                            <p class="event-page__signup-text">{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) – {{ $event->ends_at->format('H:i') }}@endif | {{ $event->location }}</p>
                        </div>
                    </div>

                    <div class="event-page__spots">
                        <p class="event-page__count">
                            <strong class="event-page__number">{{ $count }}</strong>
                            {{ $event->capacity ? 'of '.$event->capacity.' spots taken' : ($count === 1 ? 'person joined' : 'people joined') }}
                        </p>
                        @if ($event->capacity)
                            <progress class="event-page__bar" max="{{ $event->capacity }}" value="{{ min($count, $event->capacity) }}" aria-hidden="true"></progress>
                        @endif
                    </div>

                    @if ($hasJoined)
                        <p class="event-page__status"><x-icon name="check" /> You're signed up. See you there!</p>
                        <script type="text/javascript">
                            function copyPageUrl() {
                                navigator.clipboard.writeText(window.location.href)
                                    .then(() => {
                                        alert('URL copied to clipboard!');
                                    })
                                    .catch(() => {
                                        alert('Unable to copy URL.');
                                    });
                            }
                        </script>
                        <button type="button" onclick="copyPageUrl()">
                            Copy Page URL
                        </button>
                    @elseif ($event->isOpenForSignUp())
                        <x-button variant="accent" :href="route('events.participants.create', $event)" arrow block>Join event</x-button>
                        <p class="event-page__signup-text">Free to join. Donating is not required.</p>
                    @elseif ($event->status === 'ended')
                        <x-button variant="inverse" :href="route('events.impact', $event)" arrow block>See what we achieved</x-button>
                    @elseif ($event->hasStarted())
                        <p class="event-page__status">This event has started, so sign-up is closed.</p>
                    @elseif ($event->isFull())
                        <p class="event-page__status">This event is full.</p>
                    @else
                        <p class="event-page__status">Sign-up opens once the event is approved.</p>
                    @endif

                    <x-wave-edge to="water" />
                </section>

                <x-organizer-card :name="$event->host->name" fact="Organizer" />

                @can('wrapUp', $event)
                    <section class="event-page__card" aria-labelledby="host-title">
                        <h2 class="event-page__title" id="host-title">Your event</h2>
                        <p class="event-page__hint">Say thank you and show what you achieved together.</p>
                        <x-button :href="route('host.events.wrap-up.edit', $event)" block>Wrap up your event</x-button>
                    </section>
                @endcan
            </aside>
        </div>
    </div>
</x-layouts.app>
