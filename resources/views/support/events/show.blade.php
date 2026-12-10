@php
    $inReview = $event->status === 'review';
    $date = $event->starts_at->format('l j F Y');
@endphp

<x-layouts.app :title="'Review '.$event->title" flush>
    <x-page-header
        :title="$event->title"
        :intro="'Submitted by '.$event->host->name.($event->created_at ? ' on '.$event->created_at->format('j F Y') : '').'. Check everything below before you decide.'"
        :crumbs="[['label' => 'Dashboard', 'href' => route('dashboard')], ['label' => 'Review events', 'href' => route('support.events.index')], ['label' => $event->title]]"
        :back="route('support.events.index')"
    >
        <x-slot:details>
            <x-tag :tone="match ($event->status) { 'review' => 'warning', 'rejected' => 'error', default => 'success' }">{{ $inReview ? 'In review' : ucfirst($event->status) }}</x-tag>
            <x-meta-item icon="calendar">{{ $date }}</x-meta-item>
            <x-meta-item icon="clock">{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) – {{ $event->ends_at->format('H:i') }}@endif</x-meta-item>
            <x-meta-item icon="map-pin">{{ $event->location }}</x-meta-item>
        </x-slot:details>
    </x-page-header>

    <div class="container tw:grid tw:items-start tw:gap-6 tw:pb-16 tw:desktop:grid-cols-[minmax(0,1fr)_22rem]">
        <article class="card tw:flex tw:flex-col tw:gap-8">
            @if ($event->image_url)
                <img class="tw:aspect-[2/1] tw:w-full tw:rounded-(--radius-sm) tw:object-cover" src="{{ $event->image_url }}" alt="Cover photo of {{ $event->title }}">
            @else
                <p class="tw:rounded-(--radius-sm) tw:bg-(--color-bg-subtle) tw:p-6 tw:text-center tw:text-(--color-text-secondary)">The host did not add a cover photo.</p>
            @endif

            <section class="tw:flex tw:flex-col tw:gap-2">
                <h2 class="text-heading-5">Goal</h2>
                <p>{{ $event->goal }}</p>
            </section>

            <section class="tw:flex tw:flex-col tw:gap-2">
                <h2 class="text-heading-5">Impact</h2>
                <p>{{ $event->impact }}</p>
            </section>

            <dl class="tw:grid tw:gap-6 tw:border-t tw:border-(--color-border-subtle) tw:pt-6 tw:tablet:grid-cols-3">
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <dt class="text-overline tw:text-(--color-text-secondary)">Host</dt>
                    <dd><x-organizer :name="$event->host->name" /></dd>
                </div>
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <dt class="text-overline tw:text-(--color-text-secondary)">Spots</dt>
                    <dd>{{ $event->capacity ? $event->capacity.' participants' : 'No limit' }}</dd>
                </div>
                <div class="tw:flex tw:flex-col tw:gap-2">
                    <dt class="text-overline tw:text-(--color-text-secondary)">Tags</dt>
                    <dd class="tw:flex tw:flex-wrap tw:gap-2">
                        @forelse ($event->tags as $tag)
                            <x-tag tone="info">{{ $tag->name }}</x-tag>
                        @empty
                            None
                        @endforelse
                    </dd>
                </div>
            </dl>
        </article>

        <aside class="card tw:desktop:sticky tw:desktop:top-6" aria-labelledby="decision-heading">
            <div class="card__header">
                <h2 class="card__title" id="decision-heading">Your decision</h2>
            </div>

            @if ($inReview)
                <p class="card__intro">Approve the event when everything is correct and fits the guidelines; it then goes on the events page right away. Reject it when something is wrong.</p>

                <div class="tw:flex tw:flex-col tw:gap-3">
                    <x-button icon="check" iconPosition="start" command="show-modal" commandfor="approve-event" block>Approve event</x-button>
                    <x-button variant="secondary" icon="close" iconPosition="start" command="show-modal" commandfor="reject-event" block>Reject event</x-button>
                </div>

                <div class="card__footer">
                    <p class="tw:mb-2 tw:font-semibold">Before you approve, check that</p>
                    <ul class="tw:flex tw:list-disc tw:flex-col tw:gap-1 tw:pl-5">
                        <li>the date, time and location are real;</li>
                        <li>the goal and impact are clear and respectful;</li>
                        <li>the photo fits the event.</li>
                    </ul>
                </div>
            @else
                <x-alert tone="info" title="Already reviewed" :dismissible="false">This event is {{ $event->status }}, so there is nothing to decide.</x-alert>
            @endif

        </aside>
    </div>

    @if ($inReview)
        <x-modal name="approve-event" stack title="Approve this event?" :text="$event->title.' on '.$date.'. It goes on the events page right away, and anyone can join.'">
            <form class="modal__actions" method="POST" action="{{ route('support.events.approve', $event) }}">
                @csrf
                @method('PATCH')
                <x-button variant="secondary" command="close" commandfor="approve-event">Cancel</x-button>
                <x-button type="submit" icon="check" iconPosition="start">Yes, approve</x-button>
            </form>
        </x-modal>

        <x-modal name="reject-event" stack title="Reject this event?" :text="$event->title.' goes back to the host as rejected. You cannot undo this.'">
            <form class="modal__actions" method="POST" action="{{ route('support.events.reject', $event) }}">
                @csrf
                @method('PATCH')
                <x-button variant="secondary" command="close" commandfor="reject-event">Cancel</x-button>
                <x-button variant="danger" type="submit" icon="close" iconPosition="start">Yes, reject</x-button>
            </form>
        </x-modal>
    @endif
</x-layouts.app>
