<x-layouts.app title="Event submitted">
    <x-slot:header>
        <h1>Your event is in review</h1>
    </x-slot:header>

    <section class="card tw:flex tw:flex-col tw:items-start tw:gap-4">
        <p>Support checks your event within 72 hours. Once it is approved, it goes on the events page and anyone can join. You can follow its status on your dashboard.</p>
        <div class="tw:flex tw:flex-wrap tw:gap-3">
            <x-button variant="accent" :href="route('dashboard')" arrow>Go to your dashboard</x-button>
            <x-button variant="secondary" :href="route('events.index')">View other events</x-button>
        </div>
    </section>
</x-layouts.app>
