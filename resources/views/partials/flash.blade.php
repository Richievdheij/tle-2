{{-- Flash messages from session('status') and session('error'); session('share_url') adds a button that copies that link. Breeze's keyed statuses below are shown by their own forms. --}}
@php
    $keyedStatuses = ['profile-updated', 'password-updated', 'verification-link-sent'];
@endphp

@if (session('status') && ! in_array(session('status'), $keyedStatuses, true))
    <x-alert tone="success" title="Done" role="status">
        {{ session('status') }}

        @if (session('share_url'))
            <x-slot:actions>
                <x-button variant="link" :data-copy-link="session('share_url')" hidden>
                    <span data-copy-label>Share</span>
                </x-button>
            </x-slot:actions>
        @endif
    </x-alert>
@endif

@if (session('error'))
    <x-alert tone="error" title="Something went wrong" role="alert">
        {{ session('error') }}
    </x-alert>
@endif
