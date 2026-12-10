<x-layouts.app title="Dashboard">
    <x-slot:header>
        <h1>Dashboard</h1>
    </x-slot:header>

    <section class="card">
        <p>You're logged in!</p>
    </section>

    @if ($reviewEvents !== null)
        <section aria-labelledby="review-events-heading">
            <h2 id="review-events-heading">Events awaiting review</h2>

            @if ($reviewEvents->isEmpty())
                <p>There are no upcoming events awaiting review.</p>
            @else
                <x-table caption="Upcoming events awaiting review">
                    <x-slot:head>
                        <x-table.row header>
                            <x-table.column-header>Event</x-table.column-header>
                            <x-table.column-header>Location</x-table.column-header>
                            <x-table.column-header>Date</x-table.column-header>
                        </x-table.row>
                    </x-slot:head>
                    @foreach ($reviewEvents as $event)
                        <x-table.row>
                            <x-table.cell :text="$event->title" />
                            <x-table.cell :text="$event->location" />
                            <x-table.cell :text="$event->starts_at?->format('d M Y, H:i')" />
                        </x-table.row>
                    @endforeach
                </x-table>
            @endif

            <x-button variant="secondary" :href="route('support.events.index')">Review all events</x-button>
        </section>
    @endif
</x-layouts.app>
