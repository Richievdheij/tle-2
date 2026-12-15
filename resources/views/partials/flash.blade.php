{{-- Flash messages from session('status') and session('error'). Breeze's keyed statuses below are shown by their own forms. --}}
@php
    $keyedStatuses = ['profile-updated', 'password-updated', 'verification-link-sent'];
@endphp

@if (session('status') && ! in_array(session('status'), $keyedStatuses, true))
    <x-alert tone="success" title="Done" role="status">
        {{ session('status') }}

        <script type="text/javascript">
            function copyPageUrl() {
                navigator.clipboard.writeText(window.location.href)
                    .then(() => {
                        alert('URL copied to clipboard!');
                    })
                    .catch(() => {
                        alert('Unable to copy URL.');
                    });
            }
        </script>
        <button class="opacity-0" type="button" onclick="copyPageUrl()">
            SHARE
        </button>
    </x-alert>
@endif

@if (session('error'))
    <x-alert tone="error" title="Something went wrong" role="alert">
        {{ session('error') }}
    </x-alert>
@endif
