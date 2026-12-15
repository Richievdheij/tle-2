<x-layouts.guest title="Choose a new password">
    <form class="form" method="POST" action="{{ route('password.store') }}" data-field-errors>
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        {{-- The link belongs to this one account, so the address is shown but not editable. --}}
        <x-field
            name="email"
            type="email"
            label="Email"
            :value="$email"
            readonly
            autocomplete="username"
        />

        <x-field
            name="password"
            type="password"
            label="New password"
            placeholder="Choose a new password"
            hint="Use at least 8 characters."
            reveal
            required
            autofocus
            minlength="8"
            data-required="Fill in a new password."
            autocomplete="new-password"
        />

        <div class="form__actions">
            <x-button variant="primary" type="submit">
                Save new password
            </x-button>
        </div>
    </form>
</x-layouts.guest>
