<x-layouts.guest title="Log in">
    <form class="form" method="POST" action="{{ route('login') }}">
        @csrf

        <x-field
            name="email"
            type="email"
            label="Email"
            placeholder="name@example.com"
            required
            autofocus
            autocomplete="username"
        />

        <x-field
            name="password"
            type="password"
            label="Password"
            placeholder="Your password"
            required
            autocomplete="current-password"
        />

        <x-checkbox name="remember" id="remember_me" label="Remember me" />

        <div class="form__actions">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif

            <x-button variant="primary" type="submit">
                Log in
            </x-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="card__footer">
            No account yet?
            <a href="{{ route('register') }}">Register</a>
        </p>
    @endif
</x-layouts.guest>
