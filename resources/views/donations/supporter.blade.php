<x-layouts.app title="Donor details" flush>
    <x-page-header :title="$supporter->name" :intro="$supporter->email"
        :crumbs="[['label' => 'Manage donations', 'href' => route('support.donations.index')], ['label' => 'Donor details']]"
        :back="route('support.donations.index')" />

    <div class="container donations">
        @include('donations.monthly', ['staff' => true])

        <section class="event-page__card">
            <h2 class="event-page__title">Donation history</h2>
            @forelse ($gifts as $gift)
                <div class="donations__row donations__row--center">
                    <div>
                        <strong>{{ $gift->event?->title ?? 'OceanCleanse' }} · €{{ $gift->amount }}</strong>
                        <p class="event-page__hint">OC-{{ $gift->id }} · {{ $gift->created_at->format('j M Y') }} · {{ ucfirst($gift->status) }}</p>
                    </div>
                    <x-button variant="link" icon="download" :href="route('support.donations.receipt', [$supporter, $gift])"
                        :aria-label="'Download receipt OC-'.$gift->id">Receipt PDF</x-button>
                </div>
            @empty
                <p>No completed donations yet.</p>
            @endforelse
            @if ($gifts->hasPages())
                <x-pagination :paginator="$gifts" />
            @endif
        </section>

        <section class="event-page__card">
            <h2 class="event-page__title">Event history</h2>
            @forelse ($events as $entry)
                <div class="donations__row donations__row--center">
                    <div>
                        <strong>{{ $entry->event->title }}</strong>
                        <p class="event-page__hint">{{ $entry->event->starts_at->format('j M Y') }}</p>
                    </div>
                    <x-tag :tone="$entry->status->tone()">{{ $entry->status->label() }}</x-tag>
                </div>
            @empty
                <p>No events yet.</p>
            @endforelse
            @if ($events->hasPages())
                <x-pagination :paginator="$events" />
            @endif
        </section>
    </div>
</x-layouts.app>
