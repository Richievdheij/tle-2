<x-layouts.guest title="Confirm Password">
    <p class="card__intro">
        This is a secure area of the application. Please confirm your password before continuing.
    </p>

    <form class="form" method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <x-field
            name="password"
            type="password"
            label="Password"
            placeholder="Your password"
            required
            autofocus
            autocomplete="current-password"
        />

        <div class="form__actions">
            <x-button variant="primary" type="submit">
                Confirm
            </x-button>
        </div>
    </form>
</x-layouts.guest>
