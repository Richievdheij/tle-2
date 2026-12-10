@use('App\Enums\ResultType')

@php
    $host = $event->host;
    $ocean = asset('images/home/hero-ocean.webp');
@endphp

<x-layouts.app :title="'Impact of '.$event->title" flush>
    <div @class(['impact', 'impact--waiting' => ! $result])>
        <section class="impact__hero" aria-labelledby="impact-title">
            <div class="container impact__topbar">
                <x-breadcrumb
                    :crumbs="[
                        ['label' => 'Home', 'href' => route('home')],
                        ['label' => 'Events', 'href' => route('events.index')],
                        ['label' => $event->title],
                    ]"
                />

                @if (auth()->id() === $event->host_id)
                    <x-more-menu label="Manage event" labelled>
                        @can('wrapUp', $event)
                            <x-menu-item icon="edit" :href="route('host.events.wrap-up.edit', $event)">Edit event</x-menu-item>
                        @endcan
                        <x-slot:footer>
                            <x-menu-item tone="danger" icon="trash" placeholder>Delete event</x-menu-item>
                        </x-slot:footer>
                    </x-more-menu>
                @endif
            </div>

            <div class="container impact__hero-inner">
                <div class="impact__intro">
                    <div class="impact__meta">
                        @if ($result)
                            <x-tag tone="success" icon="check">Completed</x-tag>
                        @elseif ($event->hasStarted())
                            <x-tag>Ended</x-tag>
                        @else
                            <x-tag tone="info">Coming up</x-tag>
                        @endif
                        <x-meta-item icon="calendar">{{ $event->starts_at->format('D j M Y') }}</x-meta-item>
                        <x-meta-item icon="map-pin">{{ $event->location }}</x-meta-item>
                    </div>

                    @if ($result)
                        <h1 class="impact__heading" id="impact-title">Look what we did <span class="impact__highlight impact__line">together</span></h1>
                        <p class="impact__lead">{{ $result->summary }}</p>
                    @elseif ($event->hasStarted())
                        <h1 class="impact__heading" id="impact-title">The results are on their <span class="impact__highlight">way</span></h1>
                        <p class="impact__lead">{{ $host->first_name }} is choosing the best photos and writing a few words about what you did together. Come back soon to see the result.</p>
                    @else
                        <h1 class="impact__heading" id="impact-title">This event is still to <span class="impact__highlight">come</span></h1>
                        <p class="impact__lead">After the event, {{ $host->first_name }} shares here what everyone did together. Want to be part of it?</p>
                    @endif

                    @if ($result)
                        <h2 class="sr-only">What we achieved</h2>
                        <ul class="impact__stats" role="list">
                            @if ($figures->tookPart > 0)
                                <li class="impact__stat">
                                    <span class="impact__stat-icon"><x-icon class="impact__stat-glyph" name="users" size="24" /></span>
                                    <span class="impact__value">{{ $figures->tookPart }}</span>
                                    <span class="impact__label">{{ $figures->tookPart === 1 ? 'person took part' : 'people took part' }}</span>
                                </li>
                            @endif
                            @if ($figures->raised() > 0)
                                <li class="impact__stat">
                                    <span class="impact__stat-icon impact__stat-icon--text" aria-hidden="true">€</span>
                                    <span class="impact__value">{{ ResultType::Euro->format($figures->raised()) }}</span>
                                    <span class="impact__label">raised for OceanCleanse</span>
                                </li>
                            @endif
                            @if ($figures->volunteerHours() > 0)
                                <li class="impact__stat">
                                    <span class="impact__stat-icon"><x-icon class="impact__stat-glyph" name="heart" size="24" /></span>
                                    <span class="impact__value">{{ ResultType::Number->format($figures->volunteerHours()) }}</span>
                                    <span class="impact__label">volunteer hours</span>
                                </li>
                            @endif
                            @if ($figures->hours > 0)
                                <li class="impact__stat">
                                    <span class="impact__stat-icon"><x-icon class="impact__stat-glyph" name="clock" size="24" /></span>
                                    <span class="impact__value">{{ ResultType::Hours->format($figures->hours) }}</span>
                                    <span class="impact__label">event duration</span>
                                </li>
                            @endif
                            @foreach ($result->own_results ?? [] as $own)
                                @if (ResultType::tryFrom($own['type']) && (float) $own['amount'] > 0)
                                    <li class="impact__stat">
                                        <span class="impact__stat-icon"><x-icon class="impact__stat-glyph" name="check" size="24" /></span>
                                        <span class="impact__value">{{ ResultType::from($own['type'])->format((float) $own['amount']) }}</span>
                                        <span class="impact__label">{{ $own['name'] }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>

                        <p class="impact__confirmed">
                            <x-avatar :name="$host->name" size="xs" tone="primary" />
                            <span class="impact__confirmed-item">Confirmed by <strong>{{ $host->name }}</strong></span>
                            <span class="impact__confirmed-item">Organizer</span>
                            <span class="impact__confirmed-item">The result of the whole event</span>
                        </p>

                        <div class="impact__actions">
                            <x-button icon="download" :href="route('events.impact.report', $event)" target="_blank">Download report<span class="sr-only"> (PDF, opens in a new tab)</span></x-button>
                            <x-button variant="secondary" icon="share" disabled>Share the result</x-button>
                        </div>
                    @elseif (! $event->hasStarted())
                        <div class="impact__actions">
                            <x-button variant="accent" :href="route('events.show', $event)" arrow>View event</x-button>
                        </div>
                    @endif
                </div>

                {{-- Polaroids with sonar rings --}}
                <div @class(['impact__stack', 'impact__stack--'.min($photos->count(), 3) => $photos->isNotEmpty(), 'impact__stack--waiting' => ! $result])>
                    <svg class="impact__rings" viewBox="0 0 900 900" aria-hidden="true" focusable="false">
                        @for ($radius = 70; $radius <= 434; $radius += 52)
                            <circle cx="450" cy="450" r="{{ $radius }}" />
                        @endfor
                    </svg>

                    @if ($photos->isNotEmpty())
                        @foreach ($photos->take(3) as $photo)
                            <figure class="impact__polaroid" aria-hidden="true">
                                <img src="{{ $photo->url }}" alt="" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                @if ($loop->first)
                                    <figcaption class="impact__polaroid-caption">{{ $event->starts_at->format('j M Y') }}</figcaption>
                                @endif
                            </figure>
                        @endforeach

                        @if ($photos->count() > 3)
                            <span class="impact__medal" aria-hidden="true">
                                <span class="impact__medal-count">+{{ $photos->count() - 3 }}</span> photos
                            </span>
                        @endif
                    @else
                        <figure class="impact__polaroid" aria-hidden="true">
                            <img src="{{ $event->image_url ?? $ocean }}" alt="" fetchpriority="high">
                            <figcaption class="impact__polaroid-caption">{{ $event->starts_at->format('j M Y') }}</figcaption>
                        </figure>

                        @unless ($result)
                            <figure class="impact__polaroid impact__polaroid--waiting" aria-hidden="true">
                                <img src="{{ $ocean }}" alt="">
                                <x-icon class="impact__waiting-icon" name="clock" size="24" />
                                <figcaption class="impact__polaroid-caption">Coming soon</figcaption>
                            </figure>
                        @endunless
                    @endif
                </div>
            </div>

            @unless ($result)
                <x-wave-edge to="inverse" />
            @endunless
        </section>

        @if ($result)
            <section class="container impact__section" id="thank-you" aria-labelledby="thank-you-title">
                <div class="impact__section-intro">
                    <h2 class="impact__title" id="thank-you-title">A thank-you from <span class="impact__highlight">{{ $host->first_name }}</span></h2>
                    <p class="impact__text">Written by the organizer after the event{{ $photos->isNotEmpty() ? ', with photos from the day' : '' }}.</p>
                </div>

                <div @class(['impact__thanks', 'impact__thanks--solo' => $photos->isEmpty()])>
                    <article class="impact__letter">
                        <svg class="impact__letter-wave" viewBox="0 0 400 16" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                            <path d="M0 0H400V6C330 14 270 2 200 8C130 14 70 2 0 9Z" />
                        </svg>

                        <div class="impact__letter-body">
                            <p>To everyone who took part,</p>
                            @foreach (preg_split('/\R\s*\R/', trim($result->message)) as $paragraph)
                                <p class="impact__paragraph">{{ $paragraph }}</p>
                            @endforeach
                        </div>

                        <footer class="impact__signature">
                            <p>With thanks,</p>
                            <div class="impact__signer">
                                <x-avatar :name="$host->name" size="md" tone="primary" />
                                <p>
                                    <strong class="impact__signer-name">{{ $host->name }}</strong>
                                    <span class="impact__small">Organizer of {{ $event->title }} | Sent {{ $result->published_at->format('j M Y') }}</span>
                                </p>
                            </div>
                        </footer>
                    </article>

                    @if ($photos->isNotEmpty())
                        <div class="impact__gallery">
                            <h3 class="impact__subtitle">Photos from the day</h3>

                            {{-- A contact sheet of small photos, so a short letter never sits next to one huge photo --}}
                            <ul @class(['impact__photos', 'impact__photos--few' => $photos->count() < 3]) role="list">
                                @foreach ($photos->take(6) as $photo)
                                    <li>
                                        <button class="impact__photo-button" type="button" command="show-modal" commandfor="photos" data-photo-index="{{ $loop->index }}">
                                            <img src="{{ $photo->url }}" alt="Open photo {{ $loop->iteration }} of {{ $photos->count() }}" loading="lazy">
                                            @if ($loop->last && $photos->count() > 6)
                                                <span class="impact__photo-more">+{{ $photos->count() - 6 }}</span>
                                            @endif
                                        </button>
                                    </li>
                                @endforeach
                            </ul>

                            <button class="impact__view-all" type="button" command="show-modal" commandfor="photos" data-photo-index="0">
                                <span class="impact__view-all-circle" aria-hidden="true"><x-icon name="arrow-right" /></span>
                                View all {{ $photos->count() }} {{ $photos->count() === 1 ? 'photo' : 'photos' }}
                            </button>
                        </div>
                    @endif
                </div>
            </section>

            @if ($figures->tookPart > 0 || $figures->otherDonors > 0)
                <section class="container impact__section impact__people" aria-labelledby="people-title">
                    <div class="impact__section-intro">
                        <h2 class="impact__title" id="people-title">Who made it <span class="impact__highlight">happen</span></h2>
                        <p class="impact__text">
                            {{ $figures->tookPart === 1 ? '1 person joined' : $figures->tookPart.' people joined' }}{{ $figures->otherDonors > 0 ? ' and '.$figures->otherDonors.' more donated' : '' }}.
                            Every one of them is part of this result.
                        </p>

                        @if ($named->isNotEmpty())
                            <ul class="impact__names" role="list">
                                @foreach ($named->take(5) as $participant)
                                    <li class="impact__name">{{ $participant->public_name }}</li>
                                @endforeach
                                @if ($figures->tookPart > min($named->count(), 5))
                                    <li class="impact__name impact__name--more">{{ $figures->tookPart - min($named->count(), 5) }} others</li>
                                @endif
                            </ul>
                        @endif

                        <p class="impact__small">You only see the names people chose to show. Everyone else is counted, not named.</p>
                    </div>

                    <div class="impact__bubbles" aria-hidden="true">
                        @foreach ($named->take(9) as $participant)
                            <x-avatar class="impact__bubble" :name="$participant->public_name" size="lg" :tone="['accent', 'primary', 'subtle'][$loop->index % 3]" />
                        @endforeach
                        @if ($figures->tookPart > $named->take(9)->count())
                            <x-avatar class="impact__bubble" :initials="'+'.($figures->tookPart - $named->take(9)->count())" size="lg" tone="neutral" />
                        @endif
                    </div>
                </section>
            @endif

            <section class="container impact__section" aria-labelledby="next-title">
                <div class="impact__section-intro">
                    <h2 class="impact__title" id="next-title">Keep the <span class="water-text">wave</span> going</h2>
                    <p class="impact__text">Enjoyed being part of this? Here is how you keep it going.</p>
                </div>

                <div class="impact__next">
                    @if ($nextEvent)
                        <article class="impact__card">
                            <h3 class="impact__subtitle">{{ $isHostsNextEvent ? 'Join '.$host->first_name."'s next event" : 'Join the next event' }}</h3>
                            <div class="impact__next-event">
                                <x-date-block :date="$nextEvent->starts_at" next />
                                <div>
                                    <p class="impact__next-title">{{ $nextEvent->title }}</p>
                                    <p class="impact__small">{{ $nextEvent->location }} | {{ $nextEvent->starts_at->format('H:i') }}{{ $nextEvent->ends_at ? '–'.$nextEvent->ends_at->format('H:i') : '' }}</p>
                                </div>
                            </div>
                            <x-button class="impact__card-button" variant="secondary" :href="route('events.show', $nextEvent)">View event</x-button>
                        </article>
                    @else
                        <article class="impact__card">
                            <h3 class="impact__subtitle">Host the next one</h3>
                            <p class="impact__small">No new event is planned yet. Pick a spot and a date, and anyone nearby can join you.</p>
                            <x-button class="impact__card-button" variant="secondary" :href="route('host.events.create')">Start your own event</x-button>
                        </article>
                    @endif

                    @if ($result->donations_open)
                        <article class="impact__card impact__card--donate">
                            <h3 class="impact__subtitle">Donate to OceanCleanse</h3>
                            <p>Couldn't make it, or want to do a bit more? You can still donate through this event.</p>
                            <p class="impact__note"><x-icon name="heart" /> {{ $host->first_name }} keeps the donation link open. Every euro goes to cleanups like this one.</p>
                            <x-button class="impact__card-button" variant="accent" :href="Route::has('donate') ? route('donate') : null" :disabled="! Route::has('donate')">Donate</x-button>
                        </article>
                    @endif

                    {{-- Sharing comes with US-14, so the link and buttons are disabled for now. --}}
                    <article class="impact__card">
                        <h3 class="impact__subtitle">Bring a friend next time</h3>
                        <p class="impact__small">Send this event to someone who would like to join the next one.</p>
                        <div class="impact__copy">
                            <label class="sr-only" for="friend-link">Link to share</label>
                            <input class="impact__copy-input" id="friend-link" type="text" value="{{ $nextEvent ? route('events.show', $nextEvent) : route('events.index') }}" readonly disabled>
                            <button class="impact__copy-button" type="button" disabled>
                                <x-icon name="copy" />
                                Copy
                            </button>
                        </div>
                        <div class="impact__share">
                            <span class="impact__small">Or send it via</span>
                            <div class="impact__share-links">
                                <x-icon-button icon="facebook" label="Share on Facebook" variant="secondary" disabled />
                                <x-icon-button icon="mail" label="Send by email" variant="secondary" disabled />
                                <x-icon-button icon="share" label="More ways to share" variant="secondary" disabled />
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <section class="upcoming upcoming--compact" aria-labelledby="upcoming-heading">
                <div class="container">
                    <div class="upcoming__intro">
                        <div class="upcoming__text">
                            <h2 class="upcoming__heading" id="upcoming-heading">Upcoming <span class="upcoming__highlight">events</span></h2>
                            <p class="upcoming__lead">Join the next one near you. Most take a few hours, and everyone is welcome.</p>
                        </div>

                        <x-arrow-link :href="route('events.index')">View all events</x-arrow-link>
                    </div>

                    <ul class="upcoming__list" role="list">
                        @foreach ($upcoming as $upcomingEvent)
                            <li>
                                <x-event-card
                                    :href="route('events.show', $upcomingEvent)"
                                    :title="$upcomingEvent->title"
                                    :badge="$upcomingEvent->starts_at->format('j M')"
                                    :date="$upcomingEvent->starts_at->format('D j M | H:i').($upcomingEvent->ends_at ? '–'.$upcomingEvent->ends_at->format('H:i') : '')"
                                    :location="$upcomingEvent->location"
                                    :host="$upcomingEvent->host->name"
                                    :going="$upcomingEvent->going ?: null"
                                    :image="$upcomingEvent->image_url ?? asset('images/home/event-beach.webp')"
                                    alt=""
                                />
                            </li>
                        @endforeach

                        <li class="upcoming__start">
                            <h3 class="upcoming__start-title">Want to organize your own?</h3>
                            <p class="upcoming__start-text">Pick a spot, choose a date and share your link. Anyone nearby can join you.</p>
                            <x-arrow-link class="upcoming__start-link" :href="route('host.events.create')" stretched>Start your own event</x-arrow-link>
                        </li>
                    </ul>
                </div>
            </section>

            <x-wave-edge to="inverse" />
        @else
            <section class="impact__wait" aria-label="While you wait">
                <div class="container impact__wait-inner">
                    <div>
                        <p class="impact__overline">While you wait</p>
                        @if ($nextEvent)
                            <p class="impact__wait-text">{{ $isHostsNextEvent ? 'Join '.$host->first_name."'s next event" : 'Join the next event' }}: <strong>{{ $nextEvent->title }}</strong>, {{ $nextEvent->starts_at->format('D j M | H:i') }}{{ $nextEvent->ends_at ? '–'.$nextEvent->ends_at->format('H:i') : '' }}</p>
                        @else
                            <p class="impact__wait-text">Find another event near you and keep the wave going.</p>
                        @endif
                    </div>
                    <x-button variant="accent" :href="$nextEvent ? route('events.show', $nextEvent) : route('events.index')" arrow>{{ $nextEvent ? 'View event' : 'View all events' }}</x-button>
                </div>
            </section>
        @endif
    </div>

    @if ($photos->isNotEmpty())
        <dialog class="photo-viewer" id="photos" closedby="any" aria-labelledby="photos-title" data-modal data-photo-viewer>
            <div class="photo-viewer__bar">
                <div>
                    <h2 class="photo-viewer__title" id="photos-title">Photos from {{ $event->title }}</h2>
                    <p class="photo-viewer__meta"><span data-photo-viewer-counter>{{ $photos->count() === 1 ? '1 photo' : $photos->count().' photos' }}</span> | Shared by {{ $host->name }}</p>
                </div>
                <div class="photo-viewer__tools">
                    <x-button variant="inverse" icon="share" disabled>Share</x-button>
                    <button class="photo-viewer__round photo-viewer__round--close" type="button" command="close" commandfor="photos">
                        <x-icon name="close" size="24" label="Close" />
                    </button>
                </div>
            </div>

            <div class="photo-viewer__stage">
                <ul class="photo-viewer__list" role="list" tabindex="0" aria-label="Photos, scroll sideways" data-photo-viewer-list>
                    @foreach ($photos as $photo)
                        <li class="photo-viewer__item">
                            <img src="{{ $photo->url }}" alt="Photo {{ $loop->iteration }} of {{ $photos->count() }} from {{ $event->title }}" loading="lazy">
                            <span class="photo-viewer__count">{{ $loop->iteration }} of {{ $photos->count() }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($photos->count() > 1)
                    <button class="photo-viewer__round photo-viewer__round--previous" type="button" hidden data-photo-viewer-control data-photo-viewer-previous>
                        <x-icon name="arrow-left" size="24" label="Previous photo" />
                    </button>
                    <button class="photo-viewer__round photo-viewer__round--next" type="button" hidden data-photo-viewer-control data-photo-viewer-next>
                        <x-icon name="arrow-right" size="24" label="Next photo" />
                    </button>
                @endif
            </div>

            @if ($photos->count() > 1)
                <ul class="photo-viewer__thumbs" role="list" hidden data-photo-viewer-control>
                    @foreach ($photos as $photo)
                        <li>
                            <button class="photo-viewer__thumb" type="button" data-photo-viewer-thumb>
                                <img src="{{ $photo->url }}" alt="Show photo {{ $loop->iteration }}" loading="lazy">
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </dialog>
    @endif
</x-layouts.app>
