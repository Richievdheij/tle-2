@vite(['resources/scss/main.scss', 'resources/css/tailwind.css', 'resources/js/app.js'])
<x-layouts.app>
    @guest
        <x-page-header
            title="Events"
            :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')]]"
            class="-mt-20"
        />

        <div class="container flex flex-col gap-8 pb-10">
            <div class="-mt-8 flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
                <div class="order-1 w-full min-w-0 md:max-w-sm md:flex-1">
                    <x-search-bar open="true"/>
                </div>
                <div class="order-2 flex flex-wrap items-center gap-2">
                    <x-quick-filters :filters="$active_filters" label="test"/>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 lg:gap-6">
                @forelse($events as $event)
                    @php
                        $formatted_link = "/events/{{$event->id}}";
                        $formatted_start_time = $event->starts_at?->format('Y-m-d H:i');
                        $formatted_end_time = $event->ends_at?->format('H:i');
                        $formatted_date = "$formatted_start_time - $formatted_end_time"
                    @endphp
                    <div class="h-full min-w-0">
                        <x-event-card
                            :title="$event->title"
                            :href="$formatted_link"
                            :date="$formatted_date"
                            :location="$event->location"
                            :image="$event->image_path ?? 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSVawl2o0LVsuw0zePGk-WgJPyXGx-1B5YPUIvVkWo2_Q&s=10'"
                            :alt="$event->title"
                            tag="Cleanup"
                        />
                    </div>
                @empty
                    <x-skeleton-card/>
                    <x-skeleton-card/>
                    <x-skeleton-card/>
                    <x-skeleton-card/>
                    <x-skeleton-card/>
                    <x-skeleton-card/>
                @endforelse
            </div>

            <section class="flex flex-col items-center gap-3 border-t border-gray-200 pt-8 text-center">
                <p class="field__label">Haven't found a suitable event? Make your own</p>
                <x-button variant="secondary">
                    <a href="/">here</a>
                </x-button>
            </section>
        </div>
    @endguest
</x-layouts.app>
