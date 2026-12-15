<x-layouts.guest title="Register" wide>
    <form class="form" method="POST" action="{{ route('register') }}" data-field-errors>
        @csrf

        <div class="form__row">
            <x-field
                name="first_name"
                label="First name"
                placeholder="Your first name"
                required
                autofocus
                data-required="Fill in your first name."
                autocomplete="given-name"
            />

            <x-field
                name="last_name"
                label="Last name"
                placeholder="Your last name"
                required
                data-required="Fill in your last name."
                autocomplete="family-name"
            />
        </div>

        <x-field
            name="email"
            type="email"
            label="Email"
            placeholder="name@example.com"
            required
            data-required="Fill in your email address."
            autocomplete="username"
        />

        <x-field
            name="password"
            type="password"
            label="Password"
            placeholder="Choose a password"
            hint="Use at least 8 characters."
            reveal
            required
            minlength="8"
            data-required="Choose a password."
            autocomplete="new-password"
        />

        <div class="form__actions">
            <a href="{{ route('login') }}">
                Already registered?
            </a>

            <x-button variant="primary" type="submit">
                Register
            </x-button>
        </div>
    </form>
</x-layouts.guest>
