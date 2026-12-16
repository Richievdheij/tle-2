<header class="card__header">
    <h2 class="card__title" id="profile-information-title">Profile Information</h2>

    <p class="card__intro">
        Update your account's profile information and email address.
    </p>
</header>

{{-- Separate form (forms cannot nest), submitted by a button in the profile form via the `form` attribute. --}}
<form id="send-verification" method="POST" action="{{ route('verification.send') }}">
    @csrf
</form>

<form class="form" method="POST" action="{{ route('profile.update') }}" novalidate>
    @csrf
    @method('patch')

    <x-field
        name="first_name"
        label="First name"
        :value="$user->first_name"
        required
        autofocus
        autocomplete="name"
    />

    <x-field
        name="last_name"
        label="Last name"
        :value="$user->last_name"
        required
        autofocus
        autocomplete="name"
    />

    <x-field
        name="email"
        type="email"
        label="Email"
        :value="$user->email"
        required
        autocomplete="username"
    />

    <fieldset aria-labelledby="profile-billing-address-title">
        <h3 class="card__title" id="profile-billing-address-title">Billing address</h3>

        <p class="card__intro">
            Here you can leave your address information, but only if you want to! You can remove this information at any
            time. Below you can see the status of your profile:
        </p>

        @php
            $missingFields = collect([
                'Billing address' => $user->billing_address,
                'City' => $user->city,
                'ZIP code' => $user->zip_code,
                'Country' => $user->country,
            ])
                ->filter(fn ($value) => blank($value))
                ->keys();
        @endphp

        @if ($missingFields->isNotEmpty())
            <p class="card__intro">
                Some information you may want us to have to make some processes faster
                later: {{ $missingFields->join(', ') }}.
            </p>
        @else
            <p class="card__intro">
                You already submitted all the information we may need!
            </p>
        @endif

        <x-field
            name="billing_address"
            label="Billing address"
            placeholder="Street and house number"
            :value="$user->billing_address"
            autocomplete="street-address"
        />

        <x-field
            name="city"
            label="City"
            placeholder="Your town or city"
            :value="$user->city"
            autocomplete="address-level2"
        />

        <x-field
            name="zip_code"
            label="ZIP code"
            placeholder="Your ZIP or postal code"
            :value="$user->zip_code"
            autocomplete="postal-code"
        />

        <x-field
            name="country"
            label="Country"
            placeholder="Your country"
            :value="$user->country"
            autocomplete="country-name"
        />
    </fieldset>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <x-alert role="status" :dismissible="false">
            Your email address is unverified.

            <x-button variant="link" type="submit" form="send-verification">
                Click here to re-send the verification email.
            </x-button>

            @if (session('status') === 'verification-link-sent')
                <p class="form__notice">
                    A new verification link has been sent to your email address.
                </p>
            @endif
        </x-alert>
    @endif

    <div class="form__actions form__actions--start">
        <x-button variant="primary" type="submit">Save</x-button>

        @if (session('status') === 'profile-updated')
            <p class="form__saved" role="status" data-transient>Saved.</p>
        @endif
    </div>
</form>
