<x-layouts.guest title="Register">
    <form class="form" method="POST" action="{{ route('register') }}">
        @csrf

        <x-field
            name="first_name"
            label="First name"
            required
            autofocus
            autocomplete="name"
        />

        <x-field
            name="last_name"
            label="Last name"
            required
            autofocus
            autocomplete="name"
        />

        <x-field
            name="email"
            type="email"
            label="Email"
            required
            autocomplete="username"
        />

        <x-field
            name="password"
            type="password"
            label="Password"
            required
            autocomplete="new-password"
        />

        <x-field
            name="password_confirmation"
            type="password"
            label="Confirm Password"
            required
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
