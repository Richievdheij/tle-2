@vite(['resources/scss/main.scss', 'resources/css/tailwind.css', 'resources/js/app.js'])
<x-layouts.app>
    <x-page-header
        title="Events"
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')]]"
        class="-mt-20"
    />
    <div class="container flex flex-col gap-8 pb-10">
        <div class="-mt-8 flex flex-col gap-2 md:flex-row md:items-center md:gap-3">
            <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex gap-2">
                    <input type="text" name="searchValue" value="{{ request('searchValue') }}" placeholder="Search for event-title or location"
                           class="rounded-sm border border-[#003B5C]/30 bg-white px-3 py-2 text-xs text-[#003B5C] placeholder:text-[#003B5C]/50 focus:border-[#003B5C] focus:outline-none focus:ring-1 focus:ring-[#00C8E0]">
                    <button type="submit"
                            class="rounded-sm bg-[#003B5C] px-4 py-2 text-xs font-semibold uppercase tracking-wide text-white transition hover:bg-[#00506f] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#00C8E0] focus-visible:ring-offset-1">
                        Zoek
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($filters as $key => $value)
                        @if (is_array($value))
                            @foreach ($value as $tagName)
                                <label class="cursor-pointer rounded-sm border border-[#003B5C]/20 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-wide text-[#003B5C] transition
                          hover:border-[#00C8E0] hover:bg-[#00C8E0]/10
                          has-[:checked]:border-[#003B5C] has-[:checked]:bg-[#003B5C] has-[:checked]:text-white
                          has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#00C8E0] has-[:focus-visible]:ring-offset-1">
                                    <input type="checkbox" name="{{ $key }}[]" value="{{ $tagName }}" class="sr-only"
                                           @checked(in_array($tagName, (array) request($key, []))) onchange="this.form.submit()">
                                    {{ $tagName }}
                                </label>
                            @endforeach
                        @else
                            <label class="cursor-pointer rounded-sm border border-[#003B5C]/20 bg-white px-3 py-2 text-xs font-semibold uppercase tracking-wide text-[#003B5C] transition
                      hover:border-[#00C8E0] hover:bg-[#00C8E0]/10
                      has-[:checked]:border-[#003B5C] has-[:checked]:bg-[#003B5C] has-[:checked]:text-white
                      has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#00C8E0] has-[:focus-visible]:ring-offset-1">
                                <input type="checkbox" name="{{ $key }}" value="1" class="sr-only"
                                       @checked(request()->boolean($key)) onchange="this.form.submit()">
                                {{ $value }}
                            </label>
                        @endif
                    @endforeach
                    <x-button variant="secondary">
                        <a href="{{ url()->current() }}">Clear filters</a>
                    </x-button>
                </div>
            </form>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 lg:gap-6">
            @forelse($events as $event)
                @php
                    $formatted_start_time = $event->starts_at?->format('Y-m-d H:i');
                    $formatted_end_time = $event->ends_at?->format('H:i');
                    $formatted_date = "$formatted_start_time - $formatted_end_time"
                @endphp
                <div class="h-full min-w-0">
                    <x-event-card
                        :title="$event->title"
                        :href="route('events.show', $event)"
                        :date="$formatted_date"
                        :location="$event->location"
                        :image="$event->image_path ?? 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSVawl2o0LVsuw0zePGk-WgJPyXGx-1B5YPUIvVkWo2_Q&s=10'"
                        :alt="$event->title"
                        :tags="$event->tags"
                    />
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center gap-4 text-center">
                    <x-alert tone="warning" title="No results">No events found</x-alert>
                    <x-button variant="secondary">
                        <a href="{{ url()->current() }}">Refresh without filters</a>
                    </x-button>
                </div>
            @endforelse
        </div>
        <section class="flex flex-col items-center gap-3 border-t border-gray-200 pt-8 text-center">
            <p class="field__label">Haven't found a suitable event? Make your own</p>
            <x-button variant="secondary">
                <a href="/">here</a>
            </x-button>
        </section>
    </div>
</x-layouts.app>
