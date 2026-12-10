<x-layouts.app title="Review events">
    <x-slot:header>
        <h1>Review upcoming events</h1>
        <p>Approve or reject events submitted for review.</p>
    </x-slot:header>

    <p>Event details are not yet available.</p>

    @if ($events->isEmpty())
        <p>There are no events awaiting review.</p>
    @else
        <x-table caption="Events awaiting review">
            <x-slot:head>
                <x-table.row header>
                    <x-table.column-header>Event</x-table.column-header>
                    <x-table.column-header>Location</x-table.column-header>
                    <x-table.column-header>Date</x-table.column-header>
                    <x-table.column-header>Actions</x-table.column-header>
                </x-table.row>
            </x-slot:head>
            @foreach ($events as $event)
                <x-table.row>
                    <x-table.cell :text="$event->title" />
                    <x-table.cell :text="$event->location" />
                    <x-table.cell :text="$event->starts_at?->format('d M Y, H:i')" />
                    <x-table.cell type="action">
                        <x-button variant="secondary" :href="route('events.show', $event)" :aria-label="'View details for '.$event->title">Details</x-button>
                        <form method="POST" action="{{ route('support.events.approve', $event) }}">
                            @csrf
                            @method('PATCH')
                            <x-button type="submit" :aria-label="'Approve '.$event->title">Approve</x-button>
                        </form>
                        <form method="POST" action="{{ route('support.events.reject', $event) }}">
                            @csrf
                            @method('PATCH')
                            <x-button variant="danger" type="submit" :aria-label="'Reject '.$event->title">Reject</x-button>
                        </form>
                    </x-table.cell>
                </x-table.row>
            @endforeach
        </x-table>
    @endif
</x-layouts.app>
