<x-layouts.app title="Donate" flush>
    <x-page-header
        title="Make a donation"
        intro="Try a donation and see how it appears in your annual overview."
        :crumbs="[['label' => 'Home', 'href' => route('home')], ['label' => 'Donate']]"
        :back="false"
    >
        <x-slot:actions>
            <x-button variant="secondary" :href="route('donations.index')">My donations</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="container donations donations--create">
        <form class="donations__form" method="POST" action="{{ route('donations.store') }}" data-donation>
            @csrf
            <input type="hidden" name="intent" value="{{ Illuminate\Support\Str::uuid() }}">
            @if ($event)
                <input type="hidden" name="event_id" value="{{ $event->id }}">
            @endif

            @unless ($event)
                <div class="donations__filter">
                    <label for="frequency">Frequency</label>
                    <select class="donations__year" name="frequency" id="frequency">
                        <option value="once">One time</option>
                        <option value="monthly" @selected(old('frequency') === 'monthly')>Monthly</option>
                    </select>
                </div>
                <p class="event-page__hint">Monthly demos start today. You can change, pause or stop them in My donations.</p>
            @endunless

            <h2 class="event-page__title">Choose an amount</h2>

            <div class="donations__choices" hidden data-presets>
                @foreach ([5, 10, 25, 50] as $amount)
                    <button class="donations__choice" type="button" data-amount="{{ $amount }}" aria-pressed="false">€{{ $amount }}</button>
                @endforeach
            </div>

            <x-field name="amount" label="Amount in euros" inputmode="decimal" placeholder="25.00" hint="Enter any amount from €0.01 to €999,999.99." required flush />

            <div class="donations__account">
                <x-avatar :name="auth()->user()->name" size="md" tone="primary" />
                <div>
                    <p class="event-page__hint">Saved to your account</p>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
            </div>

            <x-alert tone="info" title="Demo payment" :dismissible="false">
                No money will be charged. You do not need to enter payment details.
            </x-alert>

            <x-button variant="accent" type="submit" icon="heart" icon-position="start" block>Simulate donation</x-button>
        </form>

        <aside class="donations__cover">
            <img class="donations__photo" src="{{ $event?->image_url ?? asset('images/home/help-donate.webp') }}" alt="">
            <div class="donations__caption">
                <p class="text-overline">{{ $event ? 'Through this event' : 'General donation' }}</p>
                <h2 class="event-page__title">{{ $event?->title ?? 'OceanCleanse' }}</h2>
                <p>{{ $event?->impact ?? 'OceanCleanse brings volunteers together to remove litter from beaches, rivers and waterways.' }}</p>
                <x-wave-edge to="water" />
            </div>
        </aside>
    </div>
</x-layouts.app>
