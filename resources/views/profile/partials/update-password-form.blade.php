{{-- Uses the `updatePassword` error bag and prefixed ids: the delete form on this page has its own password field. --}}
<header class="card__header">
    <h2 class="card__title" id="update-password-title">Update Password</h2>

    <p class="card__intro">
        Ensure your account is using a long, random password to stay secure.
    </p>
</header>

<form class="form" method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <x-field
        name="current_password"
        id="update_password_current_password"
        type="password"
        bag="updatePassword"
        label="Current Password"
        placeholder="Your current password"
        required
        autocomplete="current-password"
    />

    <x-field
        name="password"
        id="update_password_password"
        type="password"
        bag="updatePassword"
        label="New Password"
        placeholder="Choose a new password"
        required
        autocomplete="new-password"
    />

    <x-field
        name="password_confirmation"
        id="update_password_password_confirmation"
        type="password"
        bag="updatePassword"
        label="Confirm Password"
        placeholder="Repeat your new password"
        required
        autocomplete="new-password"
    />

    <div class="form__actions form__actions--start">
        <x-button variant="primary" type="submit">Save</x-button>

        @if (session('status') === 'password-updated')
            <p class="form__saved" role="status" data-transient>Saved.</p>
        @endif
    </div>
</form>
