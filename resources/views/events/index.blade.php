<x-layouts.app flush>
    <x-page-header
        title="Events"
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')]]"
    >
        <x-slot:actions>
            <x-button variant="accent" icon="plus" iconPosition="start" :href="route('host.events.create')">Host an event</x-button>
        </x-slot:actions>
    </x-page-header>
    <div class="container tw:flex tw:flex-col tw:gap-8 tw:pb-10">
        <div class="tw:-mt-4 tw:desktop:-mt-8 tw:flex tw:flex-col tw:gap-2 tw:tablet:flex-row tw:tablet:items-center tw:tablet:gap-3">
            <form method="GET" action="{{ url()->current() }}" class="tw:flex tw:flex-wrap tw:items-center tw:justify-between tw:gap-3">
                <div class="tw:flex tw:w-full tw:gap-2 tw:tablet:max-w-md">
                    <label class="sr-only" for="event-search">Search events by title or location</label>
                    <input id="event-search" type="text" name="searchValue" value="{{ request('searchValue') }}" placeholder="Search for event-title or location"
                           class="tw:min-w-0 tw:flex-1 tw:rounded-(--radius-xs) tw:border tw:border-(--color-border-strong) tw:bg-(--color-bg-surface) tw:px-3 tw:py-2 tw:text-xs tw:text-(--color-text-primary) tw:placeholder:text-(--color-text-secondary) tw:focus:border-(--color-border-primary)">
                    <x-button variant="primary" type="submit">Search</x-button>
                </div>
                <div class="tw:flex tw:flex-wrap tw:items-center tw:gap-2">
                    @foreach ($filters as $key => $value)
                        @if (is_array($value))
                            @foreach ($value as $tagName)
                                <label class="tw:cursor-pointer tw:rounded-(--radius-xs) tw:border tw:border-(--color-border-subtle) tw:bg-(--color-bg-surface) tw:px-3 tw:py-2 tw:text-xs tw:font-semibold tw:uppercase tw:tracking-wide tw:text-(--color-text-primary) tw:transition
                          tw:hover:border-(--color-border-accent) tw:hover:bg-(--color-bg-accent-subtle)
                          tw:has-checked:border-(--color-border-primary) tw:has-checked:bg-(--color-bg-primary) tw:has-checked:text-(--color-text-inverse)
                          tw:has-focus-visible:outline-2 tw:has-focus-visible:outline-offset-2 tw:has-focus-visible:outline-(--color-focus-ring)">
                                    <input type="checkbox" name="{{ $key }}[]" value="{{ $tagName }}" class="sr-only"
                                           @checked(in_array($tagName, (array) request($key, []))) onchange="this.form.submit()">
                                    {{ $tagName }}
                                </label>
                            @endforeach
                        @else
                            <label class="tw:cursor-pointer tw:rounded-(--radius-xs) tw:border tw:border-(--color-border-subtle) tw:bg-(--color-bg-surface) tw:px-3 tw:py-2 tw:text-xs tw:font-semibold tw:uppercase tw:tracking-wide tw:text-(--color-text-primary) tw:transition
                      tw:hover:border-(--color-border-accent) tw:hover:bg-(--color-bg-accent-subtle)
                      tw:has-checked:border-(--color-border-primary) tw:has-checked:bg-(--color-bg-primary) tw:has-checked:text-(--color-text-inverse)
                      tw:has-focus-visible:outline-2 tw:has-focus-visible:outline-offset-2 tw:has-focus-visible:outline-(--color-focus-ring)">
                                <input type="checkbox" name="{{ $key }}" value="1" class="sr-only"
                                       @checked(request()->boolean($key)) onchange="this.form.submit()">
                                {{ $value }}
                            </label>
                        @endif
                    @endforeach
                    <x-button variant="secondary" :href="url()->current()">
                        Clear filters
                    </x-button>
                </div>
            </form>
        </div>
        <div class="tw:grid tw:grid-cols-1 tw:gap-4 tw:tablet:grid-cols-2 tw:tablet:gap-5 tw:desktop:grid-cols-3 tw:desktop:gap-6">
            @forelse($events as $event)
                @php
                    $formatted_start_time = $event->starts_at?->format('Y-m-d H:i');
                    $formatted_end_time = $event->ends_at?->format('H:i');
                    $formatted_date = "$formatted_start_time - $formatted_end_time"
                @endphp
                <div class="tw:h-full tw:min-w-0">
                    <x-event-card
                        :title="$event->title"
                        :href="route('events.show', $event)"
                        :date="$formatted_date"
                        :location="$event->location"
                        :image="$event->image_url ?? asset('images/home/event-beach.webp')"
                        :alt="$event->title"
                        :tags="$event->tags"
                    />
                </div>
            @empty
                <div class="tw:col-span-full tw:flex tw:flex-col tw:items-center tw:gap-4 tw:text-center">
                    <x-alert tone="warning" title="No results">No events found</x-alert>
                    <x-button variant="secondary" :href="url()->current()">
                        Refresh without filters
                    </x-button>
                </div>
            @endforelse
        </div>
        <section class="tw:flex tw:flex-col tw:items-center tw:gap-3 tw:border-t tw:border-(--color-border-subtle) tw:pt-8 tw:text-center">
            <p class="field__label">Haven't found a suitable event? Make your own</p>
            <x-button variant="secondary" :href="route('host.events.create')">here</x-button>
        </section>
    </div>
</x-layouts.app>
