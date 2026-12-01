{{-- Homepage. Links use url() until other / route pages gets added. --}}

<x-layouts.app flush>
    <x-hero wave="accent" title="Join the largest ocean cleanup in history" image="images/home/hero-ocean.webp"
        intro="OceanCleanse brings people together to clean up beaches, rivers and seas. Join a clean-up, host your own for a cause you care about, or donate. You make an impact, even without giving money.">
        <x-slot:actions>
            <x-button variant="accent" :href="url('events')" arrow>Find a clean-up</x-button>
            <x-button variant="inverse" :href="url('donate')">Donate</x-button>
        </x-slot:actions>
    </x-hero>
</x-layouts.app>
