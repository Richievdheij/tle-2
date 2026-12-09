@props([
    'event',
])
@php
    $formatted_date = $event->starts_at?->format('Y-m-d');
    $formatted_start_time = $event->starts_at?->format('H:i');
    $formatted_end_time = $event->ends_at?->format('H:i');
@endphp
<x-layouts.app class="app">
    <x-page-header
        title="Events"
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title, 'href' => url()->current()]]"
        class="tw:-mt-20 tw:-mb-10"
        details="Everything you need to kow about the event."
    />
    <div class="container tw:grid tw:items-start tw:pb-10 tw:lg:grid-cols-[1fr_16rem]">
        <div class="tw:rounded-sm tw:bg-white tw:p-4 tw:shadow-sm">
            <h1 class="tw:mb-4 tw:text-sm tw:font-semibold tw:text-[#003B5C]">{{$event->title}}</h1>
            <div class="tw:grid tw:gap-4 tw:md:grid-cols-2">
                <div class="tw:flex tw:flex-wrap tw:gap-3 tw:justify-between">
                    <div class="tw:flex tw:flex-col tw:flex-wrap tw:gap-3 tw:gap-y-5 tw:mr-5">
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:gap-x-6 tw:gap-y-2">
                            <div class="tw:flex tw:items-center tw:gap-2">
                                <x-icon name="calendar" size="18" label="Date" />
                                <p class="modal__text tw:text-xs">{{$formatted_date}}</p>
                            </div>
                            <div class="tw:flex tw:items-center tw:gap-2">
                                <x-icon name="clock" size="18" label="Time" />
                                <p class="modal__text tw:text-xs">{{$formatted_start_time}} - {{$formatted_end_time}}</p>
                            </div>
                        </div>
                        <p class="modal__text tw:text-xs">{{$event->location}}</p>
                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                            @foreach ($event->tags as $tag)
                                <x-tag tone="success" icon="check">{{$tag->name}}</x-tag>
                            @endforeach
                        </div>
                    </div>
                    <img class="tw:self-end tw:h-60 tw:w-fit tw:shrink-0 tw:rounded-sm tw:object-cover tw:md:w-1/2" src="{{ Storage::url($event->image_path) }}" alt="{{$event->title}}">
                </div>
                <div class="tw:md:col-span-2">
                    <h2 class="tw:mb-1 tw:text-xs tw:font-semibold tw:text-[#003B5C]">Goal:</h2>
                    <p class="modal__text tw:text-xs">{{$event->goal}}</p>
                </div>
                <div class="tw:md:col-span-2">
                    <h2 class="tw:mb-1 tw:text-xs tw:font-semibold tw:text-[#003B5C]">Impact:</h2>
                    <p class="modal__text tw:text-xs">{{$event->impact}}</p>
                </div>
            </div>
        </div>
        <div class="tw:rounded-sm tw:bg-white tw:p-4 tw:shadow-sm">
            <h2 class="tw:text-center tw:text-xs tw:font-normal tw:uppercase tw:text-[#003B5C]">Participants</h2>
            <hr class="tw:my-2 tw:border-gray-300">
            @foreach($event->participants as $participant)
                <div class="tw:flex tw:items-center tw:justify-between tw:gap-2">
                    <p class="modal__text tw:text-xs">- {{$participant->name}}</p>
                    <p class="modal__text tw:text-xs tw:text-gray-500"> (GUEST or ACCOUNT?)</p>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>
