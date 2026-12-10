@php
    $inReview = $event->status === 'review';
    $status = $event->statusTag();
    $date = $event->starts_at->format('l j F Y');
@endphp

<x-layouts.app :title="'Review '.$event->title" flush>
    <div class="event-page">
        <x-event-header
            :event="$event"
            :lead="'Submitted by '.$event->host->name.($event->created_at ? ' on '.$event->created_at->format('j F Y') : '').'.'"
            :crumbs="[['label' => 'Review events', 'href' => route('support.events.index')], ['label' => $event->title]]"
            :back="route('support.events.index')"
        >
            <x-slot:tags>
                <x-tag :tone="$status['tone']">{{ $status['label'] }}</x-tag>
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

                    <dl class="event-page__section event-page__facts">
                        <div>
                            <dt class="event-page__hint">Spots</dt>
                            <dd>{{ $event->capacity ? $event->capacity.' participants' : 'No limit' }}</dd>
                        </div>
                        <div>
                            <dt class="event-page__hint">Cover photo</dt>
                            <dd>{{ $event->image_url ? 'Shown in the header' : 'None added' }}</dd>
                        </div>
                    </dl>
                </section>

                <x-organizer-card :name="$event->host->name" fact="Organizer" />
            </div>

            <aside class="event-page__aside" aria-labelledby="decision-title">
                <section class="event-page__card">
                    <h2 class="event-page__title" id="decision-title">Your decision</h2>

                    @if ($inReview)
                        <p class="event-page__hint">Approve the event when everything is correct and fits the guidelines; it then goes on the events page right away. Reject it when something is wrong.</p>

                        <div class="event-page__form">
                            <x-button icon="check" iconPosition="start" command="show-modal" commandfor="approve-event" block>Approve event</x-button>
                            <x-button variant="secondary" icon="close" iconPosition="start" command="show-modal" commandfor="reject-event" block>Reject event</x-button>
                        </div>

                        <div class="event-page__section">
                            <p class="event-page__status">Before you approve, check that</p>
                            <ul class="event-page__checklist">
                                <li>the date, time and location are real;</li>
                                <li>the goal and impact are clear and respectful;</li>
                                <li>the photo fits the event.</li>
                            </ul>
                        </div>
                    @else
                        <x-alert tone="info" title="Already reviewed" :dismissible="false">This event is {{ strtolower($status['label']) }}, so there is nothing to decide.</x-alert>
                        <x-button variant="secondary" :href="route('events.show', $event)" arrow>View the event page</x-button>
                    @endif
                </section>
            </aside>
        </div>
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
