<x-layouts.app :title="$event->title" flush>
    <x-page-header
        title="Events"
        intro="Everything you need to know about the event."
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title]]"
    />
    <div class="container tw:grid tw:items-start tw:gap-4 tw:pb-10 tw:desktop:grid-cols-[1fr_16rem]">
        <div class="tw:rounded-(--radius-sm) tw:bg-(--color-bg-surface) tw:p-4 tw:shadow-sm">
            <h1 class="tw:mb-4 tw:text-sm tw:font-semibold tw:text-(--color-text-primary)">{{ $event->title }}</h1>
            @if (! in_array($event->status, ['published', 'ended'], true))
                <x-tag :tone="$event->status === 'rejected' ? 'error' : 'warning'" class="tw:mb-4">{{ ucfirst($event->status) }}</x-tag>
            @endif
            @php($canWrapUp = auth()->user()?->can('wrapUp', $event) ?? false)
            @if ($canWrapUp || $event->status === 'ended')
                <div class="tw:mb-4 tw:flex tw:flex-wrap tw:gap-3">
                    @if ($canWrapUp)
                        <x-button variant="primary" :href="route('host.events.wrap-up.edit', $event)">Wrap up your event</x-button>
                    @endif
                    @if ($event->status === 'ended')
                        <x-button variant="secondary" :href="route('events.impact', $event)" arrow>See what we achieved</x-button>
                    @endif
                </div>
            @endif
            <div class="tw:grid tw:gap-4 tw:tablet:grid-cols-2">
                <div class="tw:flex tw:flex-wrap tw:gap-3 tw:justify-between">
                    <div class="tw:flex tw:flex-col tw:flex-wrap tw:gap-3 tw:gap-y-5 tw:mr-5">
                        <div class="tw:flex tw:flex-wrap tw:items-center tw:gap-x-6 tw:gap-y-2">
                            <div class="tw:flex tw:items-center tw:gap-2">
                                <x-icon name="calendar" size="18" label="Date" />
                                <p class="tw:text-xs">{{ $event->starts_at->format('Y-m-d') }}</p>
                            </div>
                            <div class="tw:flex tw:items-center tw:gap-2">
                                <x-icon name="clock" size="18" label="Time" />
                                <p class="tw:text-xs">{{ $event->starts_at->format('H:i') }}@if ($event->ends_at) - {{ $event->ends_at->format('H:i') }}@endif</p>
                            </div>
                        </div>
                        <p class="tw:text-xs">{{ $event->location }}</p>
                        <div class="tw:flex tw:flex-wrap tw:gap-2">
                            @foreach ($event->tags as $tag)
                                <x-tag tone="success" icon="check">{{ $tag->name }}</x-tag>
                            @endforeach
                        </div>
                    </div>
                    @if ($event->image_url)
                        <img class="tw:self-end tw:h-60 tw:w-fit tw:shrink-0 tw:rounded-(--radius-sm) tw:object-cover tw:tablet:w-1/2" src="{{ $event->image_url }}" alt="{{ $event->title }}">
                    @endif
                </div>
                <div class="tw:tablet:col-span-2">
                    <h2 class="tw:mb-1 tw:text-xs tw:font-semibold tw:text-(--color-text-primary)">Goal:</h2>
                    <p class="tw:text-xs">{{ $event->goal }}</p>
                </div>
                <div class="tw:tablet:col-span-2">
                    <h2 class="tw:mb-1 tw:text-xs tw:font-semibold tw:text-(--color-text-primary)">Impact:</h2>
                    <p class="tw:text-xs">{{ $event->impact }}</p>
                </div>
            </div>
        </div>
        <div class="tw:rounded-(--radius-sm) tw:bg-(--color-bg-surface) tw:p-4 tw:shadow-sm">
            <h2 class="tw:text-center tw:text-xs tw:font-normal tw:uppercase tw:text-(--color-text-primary)">Participants</h2>
            <hr class="tw:my-2 tw:border-(--color-border-subtle)">
            <div class="tw:mb-3 tw:flex tw:flex-col tw:items-center tw:gap-3 tw:text-center">
                @php($count = $event->participantCount())
                @php($countText = $event->capacity ? $count.' of '.$event->capacity.' participants' : $count)
                @if ($event->status === 'published' && $event->starts_at->isFuture())
                    <x-participants :count="$countText" :full="$event->isFull()" />
                @else
                    <p class="tw:text-xs">{{ $count }} {{ $count === 1 ? 'participant' : 'participants' }}</p>
                @endif
                @if ($hasJoined)
                    <x-tag tone="success" icon="check">You're signed up</x-tag>
                @elseif ($event->isOpenForSignUp())
                    <x-button variant="accent" :href="route('events.participants.create', $event)" arrow block>Join event</x-button>
                @endif
            </div>
            {{-- Only the first name and an initial, and only for participants who chose to show their name. --}}
            @foreach ($event->participants as $participant)
                @continue(! $participant->status->tookPart())
                <p class="tw:text-xs">- {{ $participant->show_name ? $participant->public_name : 'Anonymous participant' }}</p>
            @endforeach
        </div>
    </div>
</x-layouts.app>
