{{--
    Copy field: a read-only link with a button that copies it. resources/js/components/copy-link.js shows the button.

    <x-copy-field id="friend-link" label="Link to share" :value="route('events.show', $event)" />

    Props: id (required), label (required; for screen readers), value (required).
--}}
@props([
    'id',
    'label',
    'value',
])

<div {{ $attributes->class('copy-field') }}>
    <label class="sr-only" for="{{ $id }}">{{ $label }}</label>
    <input class="copy-field__input" id="{{ $id }}" type="text" value="{{ $value }}" readonly>
    <button class="copy-field__button" type="button" data-copy-link="{{ $value }}" data-copied-label="Copied" data-failed-label="Not copied" hidden>
        <x-icon name="copy" />
        <span data-copy-label>Copy</span>
    </button>
</div>
