<x-layouts.app title="Manage donations" flush>
    <x-page-header title="Manage donations" intro="Find a donor to review receipts or manage a monthly donation."
        :crumbs="[['label' => 'Dashboard', 'href' => route('dashboard')], ['label' => 'Manage donations']]" :back="false" />

    <div class="container donations">
        <form class="donations__search" action="{{ route('support.donations.index') }}" method="GET">
            <x-field name="q" label="Donor name or email" type="search" :value="$search" flush />
            <x-button type="submit" variant="accent">Search</x-button>
            @if ($search !== '')
                <x-button :href="route('support.donations.index')" variant="link">Clear</x-button>
            @endif
        </form>

        @if ($supporters->isEmpty())
            <p class="event-page__card">No donors found. Try a different name or email address.</p>
        @else
            <x-table stack caption="Donor accounts">
                <x-slot:head>
                    <x-table.row header>
                        <x-table.column-header>Donor</x-table.column-header>
                        <x-table.column-header>Donation records</x-table.column-header>
                        <x-table.column-header><span class="sr-only">Actions</span></x-table.column-header>
                    </x-table.row>
                </x-slot:head>
                @foreach ($supporters as $person)
                    <x-table.row>
                        <x-table.cell type="event" :text="$person->name" :subtext="$person->email" />
                        <x-table.cell label="Donation records" :text="(string) $person->donations_count" />
                        <x-table.cell type="action" align="end">
                            <x-button :href="route('support.donations.show', $person)" variant="link" :aria-label="'Manage donations for '.$person->name" arrow>Manage</x-button>
                        </x-table.cell>
                    </x-table.row>
                @endforeach
            </x-table>
            @if ($supporters->hasPages())
                <x-pagination :paginator="$supporters" />
            @endif
        @endif
    </div>
</x-layouts.app>
