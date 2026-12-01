<x-layouts.app>
    @guest
        <section>
            <h1>Events</h1>
            <div>
                <x-quick-filters
                    :filters="$active_filters"
                    label="test"
                />
                <x-search-bar

                />
            </div>
        </section>
        <x-event-card
            title="Beach cleanup Hoek van Holland"
            href="/"
            date="Sat 6 December 2026 - 10:00-13:00"
            location="Strandweg, Hoek van Holland"
            image="https://rotterdampartners-rp-website-p01.s3.eu-central-1.amazonaws.com/small_Luchtfoto_Hoek_van_Holland_Guido_Pijper_e75d0a6679.webp"
            alt="https://www.woneninrotterdam.nl/wp-content/uploads/2023/08/21540-Irene-Hoekstra-scaled.jpg"
            tag="Cleanup"
        />
        <section>
            <p class="field__label">Haven't found a suitable event? Make your own</p>
            <button class="button--secondary">
                <a href="/">here</a>
            </button>
        </section>
    @endguest
</x-layouts.app>
