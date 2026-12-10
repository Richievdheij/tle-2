<x-layouts.app title="Event submitted">
    <x-slot:header>
        <h1>Your event will be checked within 72 hours.</h1>
    </x-slot:header>

    <h2>You will get an email with either a link to your live event page, or feedback on how to improve your event to make it go live.</h2>

    <x-button variant="secondary" :href="route('events.index')">View other events</x-button>
</x-layouts.app>
