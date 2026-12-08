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

    @if(!$user->billing_address)
        <span>We are still missing some information! Fill this in whenever you want to, and if you dont, dont!</span>
    @endif
    <x-field
        name="billing_address"
        label="Billing address"
        :value="$user->billing_address"
        autocomplete="address"
    />

    @if(!$user->city)
        <span>We are still missing some information! Fill this in whenever you want to, and if you dont, dont!</span>
    @endif
    <x-field
        name="city"
        label="City"
        :value="$user->city"
        autocomplete="city"
    />

    @if(!$user->zip_code)
        <span>We are still missing some information! Fill this in whenever you want to, and if you dont, dont!</span>
    @endif
    <x-field
        name="zip_code"
        label="ZIP code"
        :value="$user->zip_code"
        autocomplete="postal-code"
    />

    @if(!$user->country)
        <span>We are still missing some information! Fill this in whenever you want to, and if you dont, dont!</span>
    @endif
    <x-field
        name="country"
        label="Country"
        :value="$user->country"
        autocomplete="country"
    />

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
