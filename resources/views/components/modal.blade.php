{{--
    Modal: a native <dialog> for confirming an irreversible action. Open/close with invoker commands; resources/js/app.js adds a fallback and backdrop click.

    <x-button command="show-modal" commandfor="delete-event">Delete</x-button>
    <x-modal name="delete-event" title="Delete event?" text="This cannot be undone.">
        <x-slot:actions>
            <x-button variant="secondary" command="close" commandfor="delete-event">Cancel</x-button>
            <x-button variant="danger" icon="trash" type="submit" form="delete-event-form">Delete</x-button>
        </x-slot:actions>
    </x-modal>

    Props: name (required; the dialog id), title, text, show (open on load, e.g. after a failed submit), fit (never taller than the screen; the content scrolls inside), stack (the buttons full width under each other on a phone, the main one on top), $actions slot.
    A dialog holding a form puts the whole form in the slot, with its buttons in a .modal__actions div.
--}}
@props([
    'name',
    'show' => false,
    'title' => null,
    'text' => null,
    'fit' => false,
    'stack' => false,
])

<dialog
    {{ $attributes->class(['modal', 'modal--fit' => $fit, 'modal--stack' => $stack]) }}
    id="{{ $name }}"
    closedby="any"
    data-modal
    @if ($title) aria-labelledby="{{ $name }}-title" @endif
    @if ($text) aria-describedby="{{ $name }}-text" @endif
    @if ($show) open data-modal-show @endif
>
    <div class="modal__body">
        @if ($title)
            <h2 class="modal__title" id="{{ $name }}-title">{{ $title }}</h2>
        @endif

        @if ($text)
            <p class="modal__text" id="{{ $name }}-text">{{ $text }}</p>
        @endif

        {{ $slot }}

        @isset($actions)
            <div class="modal__actions">{{ $actions }}</div>
        @endisset
    </div>
</dialog>
