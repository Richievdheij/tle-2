<x-layouts.app title="My donations" flush>
    <x-page-header
        title="My donations"
        intro="View your history and download a personal record for each calendar year."
        :crumbs="[['label' => 'Dashboard', 'href' => route('dashboard')], ['label' => 'My donations']]"
        :back="false"
    >
        <x-slot:actions>
            <x-button variant="accent" :href="route('donate')" icon="heart" icon-position="start">Donate</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="container donations">
        @include('donations.monthly', ['staff' => false])

        @if ($years)
            <div class="donations__tools donations__tools--filter">
                <form class="donations__search" action="{{ route('donations.index') }}" method="GET">
                    <x-select name="year" label="Year" :options="array_combine($years, $years)" :value="$year" flush />
                    <x-button type="submit" variant="secondary">Show year</x-button>
                </form>

                @if ($gifts->total())
                    <x-button icon="download" :href="route('donations.statement', $year)">Download {{ $year }} PDF</x-button>
                @endif
            </div>
        @endif

        @if ($gifts->total())
            <div class="donations__stats">
                <x-stat-tile :label="'Paid in '.$year" :value="'€'.$totals['paid']" note="Excludes simulated donations" />
                <x-stat-tile :label="'Simulated in '.$year" :value="'€'.$totals['simulated']" note="No money was charged" />
            </div>

            <section class="donations__entries">
                <h2 class="event-page__title">Donation history · {{ $year }}</h2>
                <x-table stack :caption="'Your donations for '.$year">
                    <x-slot:head>
                        <x-table.row header>
                            <x-table.column-header width="6rem">Date</x-table.column-header>
                            <x-table.column-header>Donation</x-table.column-header>
                            <x-table.column-header>Amount</x-table.column-header>
                            <x-table.column-header>Status</x-table.column-header>
                            <x-table.column-header><span class="sr-only">Receipt</span></x-table.column-header>
                        </x-table.row>
                    </x-slot:head>
                    @foreach ($gifts as $gift)
                        <x-table.row>
                            <x-table.date-cell><x-date-block :date="$gift->created_at" /></x-table.date-cell>
                            <x-table.cell type="event" :text="$gift->event?->title ?? 'OceanCleanse'" :subtext="'OC-'.$gift->id" />
                            <x-table.cell type="data" :text="'€'.$gift->amount" />
                            <x-table.cell type="tag">
                                <x-tag :tone="$gift->status === 'paid' ? 'success' : 'info'">{{ ucfirst($gift->status) }}</x-tag>
                            </x-table.cell>
                            <x-table.cell type="action" align="end">
                                <x-button variant="link" icon="download" :href="route('donations.receipt', $gift)" :aria-label="'Download receipt OC-'.$gift->id">Receipt PDF</x-button>
                            </x-table.cell>
                        </x-table.row>
                    @endforeach
                </x-table>
                @if ($gifts->hasPages())
                    <x-pagination :paginator="$gifts" />
                @endif
                <p class="event-page__hint">Simulated donations are examples only. They are not proof of payment for a tax return.</p>
            </section>
        @else
            <div class="event-page__card">
                <h2 class="event-page__title">{{ $years ? 'No donations in '.$year : 'No donations yet' }}</h2>
                <p>After you try a donation, you’ll find a receipt and annual overview here.</p>
                <div><x-button :href="route('donate')">Try a donation</x-button></div>
            </div>
        @endif
    </div>
</x-layouts.app>
