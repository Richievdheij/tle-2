@use('App\Models\EventResult')

@php
    $isPublished = $result->published_at !== null;
    $signedUp = $event->participants->count();
    $selected = old() === [] ? $event->participants->where('gets_thank_you', true)->count() : count((array) old('recipients'));
    $total = $selected + $figures->otherDonors;
@endphp

<x-layouts.app title="Wrap up your event" flush>
    <div class="wrap-up">
        <header class="wrap-up__header">
            <img
                @class(['wrap-up__photo', 'wrap-up__photo--ocean' => $event->image_url === null])
                src="{{ $event->image_url ?? asset('images/home/hero-ocean.webp') }}"
                alt=""
                fetchpriority="high"
            >

            <div class="container wrap-up__intro">
                <div class="wrap-up__crumbs">
                    <x-breadcrumb
                        :crumbs="[
                            ['label' => 'My events', 'href' => route('dashboard')],
                            ['label' => $event->title],
                        ]"
                        :back="route('events.show', $event)"
                    />
                </div>

                <h1 class="wrap-up__heading">Wrap up your event</h1>
                <p class="wrap-up__lead">Nice work, {{ $event->host->first_name }}! Say thank you and show what you did together. It takes about five minutes.</p>

                <div class="wrap-up__meta">
                    @if ($isPublished)
                        <x-tag tone="success">Published</x-tag>
                    @elseif ($event->isOngoing())
                        <x-tag tone="info">Going on now</x-tag>
                    @else
                        <x-tag tone="info">Ended, not published yet</x-tag>
                    @endif
                    <div class="wrap-up__when">
                        <x-meta-item icon="calendar">{{ $event->starts_at->format('D j M Y') }}</x-meta-item>
                        <x-meta-item icon="clock">
                            {{ $event->starts_at->format('H:i') }}
                            @if ($event->ends_at)
                                – {{ $event->ends_at->format('H:i') }}
                            @endif
                        </x-meta-item>
                    </div>
                </div>
            </div>

            <x-wave-edge to="page" />
        </header>

        <div class="container wrap-up__body">
            @if ($errors->any())
                <x-alert tone="error" title="Not saved yet">Check the fields marked in red below and try again.</x-alert>
            @endif

            <form class="wrap-up__form" id="wrap-up" method="POST" action="{{ route('host.events.wrap-up.update', $event) }}" data-field-errors data-wrap-up>
                @csrf
                @method('PUT')

                <div class="wrap-up__main">
                    <section @class(['wrap-up__card', 'wrap-up__recipients', 'is-chosen' => $result->recipients_chosen_at !== null]) aria-labelledby="recipients-summary" data-recipients-card>
                        <span class="wrap-up__recipients-icon">
                            <x-icon class="wrap-up__before" name="mail" size="20" />
                            <x-icon class="wrap-up__after" name="check" size="20" />
                        </span>

                        @if ($signedUp > 0)
                            <div class="wrap-up__recipients-text" role="status">
                                <h2 class="wrap-up__subtitle" id="recipients-summary">
                                    Your thank-you goes to <span data-recipients-total data-others="{{ $figures->otherDonors }}">{{ Str::plural('person', $total, prependCount: true) }}</span>
                                </h2>
                                <p class="wrap-up__hint">
                                    <span data-recipients-chosen>{{ $selected }}</span> of {{ $signedUp }} who signed up{{ $figures->otherDonors > 0 ? ', and '.$figures->otherDonors.' who only donated' : '' }}.
                                    <span class="wrap-up__before">Nobody gets it until you choose.</span>
                                    <strong class="wrap-up__after wrap-up__saved">Your choice is saved.</strong>
                                </p>
                            </div>
                            <x-button class="wrap-up__button" variant="secondary" command="show-modal" commandfor="recipients" data-recipients-open>
                                <span class="wrap-up__before">Choose who gets it</span>
                                <span class="wrap-up__after">Change</span>
                            </x-button>
                        @elseif ($total > 0)
                            <div class="wrap-up__recipients-text">
                                <h2 class="wrap-up__subtitle" id="recipients-summary">Your thank-you goes to {{ Str::plural('person', $total, prependCount: true) }}</h2>
                                <p class="wrap-up__hint">Nobody signed up, but everyone who donated gets it.</p>
                            </div>
                        @else
                            <div class="wrap-up__recipients-text">
                                <h2 class="wrap-up__subtitle" id="recipients-summary">Nobody to email yet</h2>
                                <p class="wrap-up__hint">Nobody signed up or donated. Everyone can still read your thank-you on the impact page.</p>
                            </div>
                        @endif
                    </section>

                    <div class="wrap-up__card">
                        <div class="wrap-up__section">
                            <x-textarea
                                name="summary"
                                label="What did you do together?"
                                hint="Everyone can read this on the impact page. Your own words are enough."
                                :maxlength="EventResult::MAX_SUMMARY"
                                :value="$result->summary"
                                placeholder="Where were you, and what did you get done?"
                                data-required="Tell in a few words what you did together."
                                required
                            />
                        </div>

                        <div class="wrap-up__section">
                            <x-textarea
                                name="message"
                                label="Say thank you"
                                hint="Everyone can read this on the impact page, and the people you choose get it by email. Keep it friendly and personal."
                                :maxlength="EventResult::MAX_MESSAGE"
                                :value="$result->message"
                                placeholder="What made the day special, and who do you want to thank?"
                                data-required="Write a thank-you before you publish."
                                required
                                large
                            />
                        </div>

                        <div class="wrap-up__section">
                            @include('host.wrap-up.partials.photos')
                        </div>

                        <div class="wrap-up__section">
                            <x-switch
                                name="donations_open"
                                label="Keep your donation link open"
                                hint="People can still donate through your event after reading your thank-you. You can close it any time."
                                :checked="$result->donations_open"
                            />
                        </div>
                    </div>
                </div>

                <aside class="wrap-up__aside">
                    @include('host.wrap-up.partials.results')
                </aside>

                <div class="wrap-up__actions">
                    @if ($isPublished)
                        <x-button class="wrap-up__button" variant="accent" type="submit" name="action" value="publish">Save changes</x-button>
                    @else
                        <p class="wrap-up__hint wrap-up__note">Publishing ends your event. You can still change everything afterwards.</p>
                        <x-button class="wrap-up__button wrap-up__draft" variant="secondary" type="submit" name="action" value="draft" formnovalidate>Save as draft</x-button>
                        <x-button class="wrap-up__button" variant="accent" type="submit" name="action" value="publish" arrow>Publish</x-button>
                    @endif
                </div>
            </form>

            {{-- Forms cannot nest, so these sit outside and are linked with the form attribute. --}}
            <form id="photo-upload" method="POST" action="{{ route('host.events.wrap-up.photos.store', $event) }}" enctype="multipart/form-data">@csrf</form>
            <form id="photo-update" method="POST">@csrf @method('PUT')</form>
            <form id="photo-remove" method="POST">@csrf @method('DELETE')</form>
            <form id="photo-remove-all" method="POST" action="{{ route('host.events.wrap-up.photos.destroy-all', $event) }}">@csrf @method('DELETE')</form>
            <form id="recipient-tools" method="POST" action="{{ route('host.events.wrap-up.recipients.update', $event) }}">@csrf @method('PUT')</form>

            @include('host.wrap-up.partials.photo-dialogs')

            @if ($signedUp > 0)
                @include('host.wrap-up.partials.recipients')
            @endif

            @unless ($isPublished)
                <x-modal name="confirm-publish" stack title="End and publish your event?" :text="($event->isOngoing() ? 'Your event is planned until '.$event->ends_at->format('H:i').'. Publishing ends it now.' : 'This ends your event.').' You can still change your story, photos and results afterwards.'" :show="session('confirm-publish', false)">
                    <x-slot:actions>
                        <x-button variant="secondary" command="close" commandfor="confirm-publish">Cancel</x-button>
                        <x-button variant="primary" type="submit" form="wrap-up" name="action" value="confirm">Yes, publish</x-button>
                    </x-slot:actions>
                </x-modal>
            @endunless
        </div>

        <x-wave-edge to="inverse" />
    </div>
</x-layouts.app>
