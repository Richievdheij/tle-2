<x-layouts.app :title="'Join '.$event->title" flush>
    <x-page-header
        title="Join event"
        :intro="$event->title"
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Events', 'href' => route('events.index')], ['label' => $event->title, 'href' => route('events.show', $event)], ['label' => 'Join']]"
    />
    <div class="container tw:pb-10">
        <div class="tw:flex tw:max-w-2xl tw:flex-col tw:gap-5 tw:rounded-(--radius-sm) tw:bg-(--color-bg-surface) tw:p-5 tw:shadow-sm">
            <p>
                You help clean up at {{ $event->location }} on {{ $event->starts_at->format('Y-m-d') }}, from {{ $event->starts_at->format('H:i') }}@if ($event->ends_at) to {{ $event->ends_at->format('H:i') }}@endif. Taking part is free, and you do not have to donate.
            </p>

            <form class="tw:flex tw:flex-col tw:gap-3" method="POST" action="{{ route('events.participants.store', $event) }}">
                @csrf

                @auth
                    <p>You join as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).</p>
                    @error('email')
                        <x-alert tone="error" :dismissible="false">{{ $message }}</x-alert>
                    @enderror
                @else
                    <x-field name="name" label="Your name" autocomplete="name" required />
                    <x-field name="email" type="email" label="Email address" hint="We send your confirmation here." autocomplete="email" required />
                @endauth

                <x-checkbox name="anonymous" label="Join anonymously: others see 'Anonymous participant' instead of your name" />

                <div class="tw:flex tw:flex-wrap tw:gap-3">
                    <x-button variant="accent" type="submit" arrow>Join event</x-button>
                    <x-button variant="secondary" :href="route('events.show', $event)">Back to the event</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
