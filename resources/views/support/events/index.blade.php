<x-layouts.app title="Review events" flush>
    <x-page-header
        title="Review events"
        intro="Hosts submitted these events. Open one to check every detail before you approve or reject it."
        :crumbs="[['label' => 'Dashboard', 'href' => route('dashboard')], ['label' => 'Review events']]"
        :back="false"
    >
        <x-slot:details>
            <x-tag :tone="$events->isEmpty() ? 'success' : 'warning'" :icon="$events->isEmpty() ? 'check' : 'spinner'">{{ $events->count() }} waiting for review</x-tag>
        </x-slot:details>
    </x-page-header>

    <div class="container tw:pb-16">
        @if ($events->isEmpty())
            <div class="card tw:flex tw:flex-col tw:items-center tw:gap-4 tw:text-center">
                <x-icon name="check" size="24" />
                <h2 class="card__title">All caught up</h2>
                <p>There are no events awaiting review.</p>
                <x-button variant="secondary" :href="route('dashboard')">Back to the dashboard</x-button>
            </div>
        @else
            <x-table stack caption="Events waiting for review, the soonest first">
                <x-slot:head>
                    <x-table.row header>
                        <x-table.column-header width="6rem">Date</x-table.column-header>
                        <x-table.column-header>Event</x-table.column-header>
                        <x-table.column-header>Host</x-table.column-header>
                        <x-table.column-header>Submitted</x-table.column-header>
                        <x-table.column-header>Spots</x-table.column-header>
                        <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                    </x-table.row>
                </x-slot:head>
                @foreach ($events as $event)
                    <x-table.row>
                        <x-table.date-cell><x-date-block :date="$event->starts_at" /></x-table.date-cell>
                        <x-table.cell type="event" :text="$event->title" :subtext="$event->location" />
                        <x-table.cell><x-organizer :name="$event->host->name" /></x-table.cell>
                        <x-table.cell type="two-line" label="Submitted" :text="$event->created_at?->format('j M Y')" :subtext="$event->created_at?->diffForHumans()" />
                        <x-table.cell :text="$event->capacity ? $event->capacity.' spots' : 'No limit'" />
                        <x-table.cell type="action" align="end">
                            <x-button variant="secondary" :href="route('support.events.show', $event)" arrow :aria-label="'Review '.$event->title">Review</x-button>
                        </x-table.cell>
                    </x-table.row>
                @endforeach
            </x-table>
        @endif
    </div>
</x-layouts.app>
