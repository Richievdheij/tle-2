<x-layouts.app title="Dashboard" flush>
    <div class="dashboard">
        <header class="dashboard__header">
            <div class="container dashboard__intro">
                <h1 class="dashboard__heading">Hi {{ $user->first_name }}</h1>
                <p class="dashboard__lead">The events you host and the events you joined, all in one place.</p>
                <div>
                    <x-button variant="accent" :href="route('host.events.create')" arrow>Host an event</x-button>
                </div>
            </div>

            <x-wave-edge to="page" />
        </header>

        <div class="container dashboard__body">
            <section class="dashboard__section" aria-labelledby="hosted-title">
                <h2 class="dashboard__title" id="hosted-title">Events you host</h2>

                @if ($hostedEvents->isEmpty())
                    <div class="dashboard__empty">
                        <p>You do not host any events yet. Pick a spot and a date, and anyone nearby can join you.</p>
                        <x-button variant="secondary" :href="route('host.events.create')">Host an event</x-button>
                    </div>
                @else
                    <x-table caption="Events you host, the latest first">
                        <x-slot:head>
                            <x-table.row header>
                                <x-table.column-header width="6rem">Date</x-table.column-header>
                                <x-table.column-header>Event</x-table.column-header>
                                <x-table.column-header>Status</x-table.column-header>
                                <x-table.column-header>Participants</x-table.column-header>
                                <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                            </x-table.row>
                        </x-slot:head>
                        @foreach ($hostedEvents as $event)
                            @php($status = $event->statusTag())
                            <x-table.row>
                                <x-table.date-cell><x-date-block :date="$event->starts_at" /></x-table.date-cell>
                                <x-table.cell type="event" :text="$event->title" :subtext="$event->location" />
                                <x-table.cell type="tag"><x-tag :tone="$status['tone']">{{ $status['label'] }}</x-tag></x-table.cell>
                                <x-table.cell :text="$event->capacity ? $event->participantCount().' of '.$event->capacity : (string) $event->participantCount()" />
                                <x-table.cell type="action" align="end">
                                    <div class="dashboard__actions">
                                        @can('wrapUp', $event)
                                            <x-button :href="route('host.events.wrap-up.edit', $event)" :aria-label="'Wrap up '.$event->title">Wrap up</x-button>
                                        @endcan
                                        <x-button variant="secondary" :href="route('events.show', $event)" :aria-label="'View '.$event->title">View</x-button>
                                    </div>
                                </x-table.cell>
                            </x-table.row>
                        @endforeach
                    </x-table>
                @endif
            </section>

            <section class="dashboard__section" aria-labelledby="joined-title">
                <h2 class="dashboard__title" id="joined-title">Events you joined</h2>

                @if ($joinedEvents->isEmpty())
                    <div class="dashboard__empty">
                        <p>You have not joined an event yet. Find one near you and help clean up.</p>
                        <x-button variant="secondary" :href="route('events.index')">Find an event</x-button>
                    </div>
                @else
                    <x-table caption="Events you joined, the latest first">
                        <x-slot:head>
                            <x-table.row header>
                                <x-table.column-header width="6rem">Date</x-table.column-header>
                                <x-table.column-header>Event</x-table.column-header>
                                <x-table.column-header>Organizer</x-table.column-header>
                                <x-table.column-header>Status</x-table.column-header>
                                <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                            </x-table.row>
                        </x-slot:head>
                        @foreach ($joinedEvents as $event)
                            @php($status = $event->statusTag())
                            <x-table.row>
                                <x-table.date-cell><x-date-block :date="$event->starts_at" /></x-table.date-cell>
                                <x-table.cell type="event" :text="$event->title" :subtext="$event->location" />
                                <x-table.cell><x-organizer :name="$event->host->name" /></x-table.cell>
                                <x-table.cell type="tag"><x-tag :tone="$status['tone']">{{ $status['label'] }}</x-tag></x-table.cell>
                                <x-table.cell type="action" align="end">
                                    <x-button variant="secondary" :href="$event->status === 'ended' ? route('events.impact', $event) : route('events.show', $event)" :aria-label="'View '.$event->title">{{ $event->status === 'ended' ? 'See the impact' : 'View' }}</x-button>
                                </x-table.cell>
                            </x-table.row>
                        @endforeach
                    </x-table>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
