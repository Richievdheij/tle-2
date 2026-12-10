<x-layouts.app title="Dashboard">
    <x-slot:header>
        <h1>Dashboard</h1>
    </x-slot:header>

    <section class="card">
        <p>You're logged in!</p>
    </section>

    @if ($reviewEvents !== null)
        <section class="tw:mt-8 tw:flex tw:flex-col tw:gap-4" aria-labelledby="review-events-heading">
            <h2 id="review-events-heading">Events awaiting review</h2>

            @if ($reviewEvents->isEmpty())
                <p>There are no upcoming events awaiting review.</p>
            @else
                <x-table caption="Upcoming events awaiting review">
                    <x-slot:head>
                        <x-table.row header>
                            <x-table.column-header>Event</x-table.column-header>
                            <x-table.column-header>Date</x-table.column-header>
                            <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                        </x-table.row>
                    </x-slot:head>
                    @foreach ($reviewEvents as $event)
                        <x-table.row>
                            <x-table.cell type="event" :text="$event->title" :subtext="$event->location" />
                            <x-table.cell :text="$event->starts_at->format('d M Y, H:i')" />
                            <x-table.cell type="action" align="end">
                                <x-button variant="secondary" :href="route('support.events.show', $event)" arrow :aria-label="'Review '.$event->title">Review</x-button>
                            </x-table.cell>
                        </x-table.row>
                    @endforeach
                </x-table>
            @endif

            <div>
                <x-button variant="secondary" :href="route('support.events.index')">Review all events</x-button>
            </div>
        </section>
    @endif

    <section class="tw:mt-8 tw:flex tw:flex-col tw:gap-4" aria-labelledby="hosted-events-heading">
        <h2 id="hosted-events-heading">Your events</h2>

        @if ($hostedEvents->isEmpty())
            <p>You do not host any events yet.</p>
        @else
            <x-table caption="Events you host">
                <x-slot:head>
                    <x-table.row header>
                        <x-table.column-header>Event</x-table.column-header>
                        <x-table.column-header>Date</x-table.column-header>
                        <x-table.column-header>Status</x-table.column-header>
                        <x-table.column-header>Participants</x-table.column-header>
                        <x-table.column-header>Actions</x-table.column-header>
                    </x-table.row>
                </x-slot:head>
                @foreach ($hostedEvents as $event)
                    <x-table.row>
                        <x-table.cell :text="$event->title" />
                        <x-table.cell :text="$event->starts_at->format('d M Y, H:i')" />
                        <x-table.cell type="tag"><x-tag :tone="$event->status === 'rejected' ? 'error' : ($event->status === 'review' ? 'warning' : 'success')">{{ ucfirst($event->status) }}</x-tag></x-table.cell>
                        <x-table.cell :text="$event->capacity ? $event->participantCount().' of '.$event->capacity : (string) $event->participantCount()" />
                        <x-table.cell type="action">
                            <div class="tw:flex tw:justify-end tw:gap-2">
                                <x-button variant="secondary" :href="route('events.show', $event)" :aria-label="'View '.$event->title">View</x-button>
                                @can('wrapUp', $event)
                                    <x-button :href="route('host.events.wrap-up.edit', $event)" :aria-label="'Wrap up '.$event->title">Wrap up</x-button>
                                @endcan
                            </div>
                        </x-table.cell>
                    </x-table.row>
                @endforeach
            </x-table>
        @endif

        <div>
            <x-button variant="accent" :href="route('host.events.create')" arrow>Create an event</x-button>
        </div>
    </section>
</x-layouts.app>
