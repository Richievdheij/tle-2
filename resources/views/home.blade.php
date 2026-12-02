{{-- Homepage. Links use url() until other / route pages gets added. --}}
@php
    // Three pieces of one wave, so the line runs on from card to card.
    $joinWave = 'M28.9 0.0C27.9 4.2 26.4 8.3 24.8 12.5C23.2 16.7 21.3 20.8 19.6 25.0C17.8 29.2 15.9 33.3 14.4 37.5C12.9 41.7 11.5 45.8 10.6 50.0C9.7 54.2 9.1 58.3 9.0 62.5C8.9 66.7 9.3 70.8 10.0 75.0C10.7 79.2 12.0 83.3 13.4 87.5C14.7 91.7 16.6 95.8 18.3 100.0';
    $hostWave = 'M20.1 0.0C21.8 4.2 23.8 8.3 25.3 12.5C26.8 16.7 28.3 20.8 29.2 25.0C30.2 29.2 30.8 33.3 31.0 37.5C31.1 41.7 30.8 45.8 30.1 50.0C29.4 54.2 28.2 58.3 26.9 62.5C25.5 66.7 23.7 70.8 22.0 75.0C20.3 79.2 18.3 83.3 16.7 87.5C15.0 91.7 13.3 95.8 12.1 100.0';
    $donateWave = 'M11.0 0.0C10.0 4.2 9.3 8.3 9.1 12.5C8.9 16.7 9.1 20.8 9.8 25.0C10.4 29.2 11.6 33.3 12.9 37.5C14.2 41.7 16.0 45.8 17.7 50.0C19.4 54.2 21.3 58.3 23.0 62.5C24.7 66.7 26.4 70.8 27.6 75.0C28.9 79.2 29.9 83.3 30.5 87.5C31.0 91.7 31.1 95.8 30.8 100.0';
@endphp

<x-layouts.app flush>
    <x-hero
        wave="accent"
        image="images/home/hero-ocean.webp"
        intro="OceanCleanse brings people together to clean up beaches, rivers and seas. Join an event, host your own for a cause you care about, or donate. You make an impact, even without giving money.">

        <x-slot:title>Join the largest <span class="water-text water-text--inverse">ocean</span> cleanup in history</x-slot:title>

        <x-slot:actions>
            <x-button variant="accent" :href="url('events')" arrow>Find an event</x-button>
            <x-button variant="inverse" :href="url('donate')">Donate</x-button>
        </x-slot:actions>
    </x-hero>

    <section class="help-routes" aria-labelledby="help-routes-heading">
        <div class="container help-routes__intro">
            <h2 class="help-routes__heading" id="help-routes-heading">Help <span class="help-routes__highlight">your way</span></h2>
            <p class="help-routes__lead">You don't need money to make a difference. Give a few hours, organise an event
                for a cause you care about or chip in: pick what fits your week, your skills or your budget.</p>
        </div>

        <ul class="container help-routes__list" role="list">
            <li class="help-routes__item help-routes__item--join">
                <span class="help-routes__photo"></span>

                <svg class="help-routes__line" viewBox="0 0 40 100" preserveAspectRatio="none" aria-hidden="true"
                    focusable="false">
                    <path d="{{ $joinWave }}" stroke-width="1" vector-effect="non-scaling-stroke" />
                </svg>

                <div class="help-routes__content">
                    <h3 class="help-routes__title">
                        <span class="help-routes__word">Join</span>
                        <span class="help-routes__label">an event near you</span>
                    </h3>

                    <div class="help-routes__body">
                        <p class="help-routes__text">Grab a friend, sign up in a minute and spend a few hours
                            making a difference. No account needed.</p>
                        <x-arrow-link :href="url('events')" inverse stretched>Find an event</x-arrow-link>
                    </div>
                </div>
            </li>

            <li class="help-routes__item help-routes__item--host">
                <span class="help-routes__photo"></span>

                <svg class="help-routes__line" viewBox="0 0 40 100" preserveAspectRatio="none" aria-hidden="true"
                    focusable="false">
                    <path d="{{ $hostWave }}" stroke-width="1" vector-effect="non-scaling-stroke" />
                </svg>

                <div class="help-routes__content">
                    <h3 class="help-routes__title">
                        <span class="help-routes__word">Host</span>
                        <span class="help-routes__label">your own event</span>
                    </h3>

                    <div class="help-routes__body">
                        <p class="help-routes__text">A clean-up, a collection drive or something of your own? Pick
                            a cause and a date, and invite others to join you.</p>
                        <x-arrow-link :href="url('host/events/create')" inverse stretched>Host an event</x-arrow-link>
                    </div>
                </div>
            </li>

            <li class="help-routes__item help-routes__item--donate">
                <span class="help-routes__photo"></span>

                <svg class="help-routes__line" viewBox="0 0 40 100" preserveAspectRatio="none" aria-hidden="true"
                    focusable="false">
                    <path d="{{ $donateWave }}" stroke-width="1" vector-effect="non-scaling-stroke" />
                </svg>

                <div class="help-routes__content">
                    <h3 class="help-routes__title">
                        <span class="help-routes__word">Donate</span>
                        <span class="help-routes__label">to fund the next one</span>
                    </h3>

                    <div class="help-routes__body">
                        <p class="help-routes__text">Can't make it to an event? A donation helps the next one
                            happen.</p>
                        <x-arrow-link :href="url('donate')" inverse stretched>Donate</x-arrow-link>
                    </div>
                </div>
            </li>
        </ul>

    </section>

    <section class="together" aria-labelledby="together-heading">
        <div class="together__card">
            <div class="container together__inner">
                <div class="together__totals">
                    <h2 class="together__heading" id="together-heading">Since 2026, <span
                            class="together__highlight">together</span></h2>

                    <dl class="together__stats">
                        <div class="together__stat">
                            <dt class="together__label">donated in total</dt>
                            <dd class="together__value">€24,870</dd>
                        </div>

                        <div class="together__stat">
                            <dt class="together__label">events held</dt>
                            <dd class="together__value">148</dd>
                        </div>

                        <div class="together__stat">
                            <dt class="together__label">people took part</dt>
                            <dd class="together__value">2,316</dd>
                        </div>
                    </dl>

                    <p class="together__source">From payments and event reports, each event confirmed by its host.
                        <span class="together__period">Mid-November 2026 to @today</span>
                    </p>

                    <x-arrow-link :href="url('about')" inverse>See where the money goes</x-arrow-link>
                </div>

                <div class="together__contribution">
                    <fieldset class="together__choices">
                        <legend class="together__question">And what does one contribution do?</legend>

                        <input class="together__input" type="radio" name="contribution" id="contribution-morning"
                            value="morning" checked>
                        <label class="together__choice" for="contribution-morning">A morning</label>

                        <input class="together__input" type="radio" name="contribution" id="contribution-10"
                            value="10">
                        <label class="together__choice" for="contribution-10">€10</label>

                        <input class="together__input" type="radio" name="contribution" id="contribution-25"
                            value="25">
                        <label class="together__choice" for="contribution-25">€25</label>

                        <input class="together__input" type="radio" name="contribution" id="contribution-50"
                            value="50">
                        <label class="together__choice" for="contribution-50">€50</label>
                    </fieldset>

                    <div class="together__answers">
                        <p class="together__answer together__answer--morning">A few hours at an event near you, together with
                            others. Your part counts towards what the event achieves.</p>
                        <p class="together__answer together__answer--10">Covers gloves, bags and grabbers for a few
                            volunteers at the next event.</p>
                        <p class="together__answer together__answer--25">Pays for the materials of a whole event, from
                            bags to safely disposing of what was collected.</p>
                        <p class="together__answer together__answer--50">Helps OceanCleanse start events in new places
                            and keeps joining free for everyone.</p>
                    </div>

                    <x-arrow-link :href="url('faq')" inverse>How we count impact</x-arrow-link>
                </div>
            </div>
        </div>

    </section>

    {{-- Upcoming events: the next three events, then a card to start your own. --}}
    <section class="upcoming" aria-labelledby="upcoming-heading">
        <div class="container">
            <div class="upcoming__intro">
                <div class="upcoming__text">
                    <h2 class="upcoming__heading" id="upcoming-heading">Upcoming <span
                            class="upcoming__highlight">events</span></h2>
                    <p class="upcoming__lead">Most take a few hours, and everyone is welcome. You don't need an account
                        or any experience to join.</p>
                </div>

                <x-arrow-link :href="url('events')">View all events</x-arrow-link>
            </div>

            <ul class="upcoming__list" role="list">
                <li>
                    <x-event-card :href="url('events')" title="Beach cleanup Hoek van Holland" tag="Cleanup"
                        badge="6 Dec" date="Sun 6 Dec | 10:00–13:00" location="Strandweg, Hoek van Holland"
                        host="John Doe" going="14" :image="asset('images/home/event-beach.webp')"
                        alt="A boy in a red cap and a volunteer pick up bottles on the beach" />
                </li>

                <li>
                    <x-event-card :href="url('events')" title="Collection drive Rotterdam city centre"
                        tag="Collection drive"
                        badge="8 Dec"
                        date="Tue 8 Dec | 10:00–13:00"
                        location="Afrikaanderwijk, Rotterdam"
                        host="OceanCleanse"
                        going="9"
                        :image="asset('images/home/event-collection.webp')"
                        alt="Plastic bottles in the sand next to a volunteer with a bag" />
                </li>

                <li>
                    <x-event-card :href="url('events')" title="Cleanup Amsterdam"
                        tag="Cleanup"
                        badge="10 Dec"
                        date="Thu 10 Dec | 10:00–13:00"
                        location="City centre, Amsterdam"
                        host="John Doe"
                        going="22"
                        :image="asset('images/home/event-river.webp')"
                        alt="A volunteer and a boy fish litter out of the water with a net" />
                </li>

                <li class="upcoming__start">
                    <h3 class="upcoming__start-title">Nothing near you?</h3>
                    <p class="upcoming__start-text">Start one yourself, it takes three steps. We send you a checklist,
                        and anyone nearby can join you.</p>

                    <ol class="upcoming__steps" role="list">
                        <li class="upcoming__step">Pick a spot</li>
                        <li class="upcoming__step">Choose a date</li>
                        <li class="upcoming__step">Share your link</li>
                    </ol>

                    <x-arrow-link class="upcoming__start-link" :href="url('host/events/create')"
                        stretched>Start an event
                    </x-arrow-link>
                </li>
            </ul>

            <ul class="upcoming__promises" role="list">
                <li class="upcoming__promise"><x-icon class="upcoming__promise-icon" name="check" />Everything you
                    need is ready</li>
                <li class="upcoming__promise"><x-icon class="upcoming__promise-icon" name="check" />All details from
                    your host beforehand</li>
                <li class="upcoming__promise"><x-icon class="upcoming__promise-icon" name="check" />Bring a friend,
                    there's room for everyone</li>
            </ul>
        </div>

    </section>

    {{-- Your own impact page: how it works on the left, an example result on the right. --}}
    <section class="impact-page" aria-labelledby="impact-page-heading">
        <div class="container impact-page__inner">
            <div class="impact-page__about">
                <h2 class="impact-page__heading" id="impact-page-heading">Your own <span
                        class="impact-page__highlight">impact</span> page</h2>
                <p class="impact-page__lead">Everyone who contributes gets a page that shows what they did, whether
                    they joined an event, hosted one or donated. Your details are never shown to other
                    participants, and you decide what you share.</p>

                <ol class="impact-page__steps" role="list">
                    <li class="impact-page__step">
                        <h3 class="impact-page__step-title">Every event ends with your contribution</h3>
                        <p class="impact-page__step-text">Add what you did, with a photo if you like. It appears on the
                            impact page of everyone who took part, like a small hall of fame.</p>
                    </li>

                    <li class="impact-page__step">
                        <h3 class="impact-page__step-title">The host confirms you took part</h3>
                        <p class="impact-page__step-text">Then it counts as an official contribution, next to any
                            donations you made. The result, from the goal to the hours, arrives the same day.</p>
                    </li>

                    <li class="impact-page__step">
                        <h3 class="impact-page__step-title">Share it if you like</h3>
                        <p class="impact-page__step-text">Download a report or share the result. Friends who join
                            through your link count too.</p>
                    </li>
                </ol>

                <ul class="impact-page__extras" role="list">
                    <li class="impact-page__extra">
                        <x-icon class="impact-page__extra-icon" name="award" />
                        <p><strong>Badges along the way:</strong> your first event, your first event as a host, a year
                            of support. Your page also counts every event you joined. No rankings, just your own
                            story.</p>
                    </li>

                    <li class="impact-page__extra">
                        <x-icon class="impact-page__extra-icon" name="heart" />
                        <p><strong>Hosting an event?</strong> Add a collection for the next one. Your donation link
                            stays open until you close it, with no minimum and no target unless you set one yourself.
                        </p>
                    </li>
                </ul>

                <div class="impact-page__actions">
                    <x-button variant="secondary" :href="route('register')">Set up your page</x-button>
                    <x-arrow-link :href="url('faq')">How impact pages work</x-arrow-link>
                </div>
            </div>

            <figure class="impact-page__example">
                <img class="impact-page__example-image" src="{{ asset('images/home/impact-page-example.webp') }}"
                    width="1232" height="858" loading="lazy"
                    alt="Example result for your event: completed, 35% of the goal reached, 38 participants, 114 volunteer hours and 3 hours long, confirmed by your host, with buttons to download a report or share the result.">
                <figcaption class="impact-page__caption">Example of what every event adds to your page</figcaption>
            </figure>
        </div>

        <x-wave-edge to="inverse" />
    </section>
</x-layouts.app>
