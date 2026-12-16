<x-layouts.app
    title="Events"
    :preview="[
        'title' => 'Events',
        'text' => 'Find a cleanup or collection drive near you. Sign up in a minute, no account needed.',
        'image' => asset('images/brand/share.jpg'),
    ]"
    flush
>
    <x-page-header
        title="Events"
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')]]"
    >
        <x-slot:actions>
            <x-button variant="accent" icon="plus" iconPosition="start" :href="route('host.events.create')">Host an event</x-button>
        </x-slot:actions>
    </x-page-header>
    <div class="container tw:flex tw:flex-col tw:gap-8 tw:pb-10">
        <p class="sr-only" role="status" data-event-filters-status></p>

        {{-- Filtering swaps this part, so the page stays where you are. --}}
        <div class="tw:flex tw:flex-col tw:gap-8" data-event-filters>
            <div class="tw:-mt-4 tw:desktop:-mt-8 tw:flex tw:flex-col tw:gap-3">
                <form method="GET" action="{{ route('events.index') }}" class="tw:flex tw:w-full tw:gap-2 tw:tablet:max-w-md">
                    <div class="field field--flush tw:min-w-0 tw:flex-1">
                        <label class="sr-only" for="event-search">Search events by title or location</label>
                        <input class="field__control" id="event-search" type="text" name="searchValue" value="{{ request('searchValue') }}" placeholder="Search title or location">
                    </div>
                    {{-- A new search keeps the chosen filter. --}}
                    @foreach ($tags as $tag)
                        <input type="hidden" name="tags[]" value="{{ $tag }}">
                    @endforeach
                    @if ($isThisWeek)
                        <input type="hidden" name="thisWeek" value="1">
                    @endif
                    <x-button variant="primary" type="submit">Search</x-button>
                </form>

                <x-quick-filters label="Filter events" :filters="$filters" :clear-href="route('events.index')" :searched="request()->filled('searchValue')" />
            </div>
            <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:tablet:grid-cols-2 tw:tablet:gap-5 tw:desktop:grid-cols-3 tw:desktop:gap-6">
                @forelse($events as $event)
                    @php
                        $formatted_start_time = $event->starts_at?->format('Y-m-d H:i');
                        $formatted_end_time = $event->ends_at?->format('H:i');
                        $formatted_date = "$formatted_start_time - $formatted_end_time"
                    @endphp
                    <div class="tw:h-full tw:min-w-0" data-event-result>
                        <x-event-card
                            :title="$event->title"
                            :href="route('events.show', $event)"
                            :date="$formatted_date"
                            :location="$event->location"
                            :image="$event->image_url ?? asset('images/home/event-beach.webp')"
                            :alt="$event->title"
                            :tags="$event->tags"
                            :level="2"
                        />
                    </div>
                @empty
                    <div class="tw:col-span-full tw:flex tw:flex-col tw:items-center tw:gap-4 tw:text-center">
                        <x-alert tone="warning" title="No results" :dismissible="false">No events found</x-alert>
                        <x-button variant="secondary" :href="url()->current()">
                            Refresh without filters
                        </x-button>
                    </div>
                @endforelse
            </div>
        </div>
        <section class="tw:flex tw:flex-col tw:items-center tw:gap-3 tw:border-t tw:border-(--color-border-subtle) tw:pt-8 tw:text-center">
            <p class="field__label">Haven't found a suitable event?</p>
            <x-button variant="secondary" :href="route('host.events.create')">Host your own event</x-button>
        </section>
    </div>
</x-layouts.app>
