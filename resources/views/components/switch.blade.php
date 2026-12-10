{{--
    Switch: a checkbox that turns one setting on or off, with a title and a hint.

    <x-switch name="donations_open" label="Keep your donation link open" hint="You can close it any time." checked />

    Props: name (required), label (required), hint, checked (old($name) wins after a failed submit).
--}}
@props([
    'name',
    'label',
    'hint' => null,
    'checked' => false,
])

<div class="switch">
    <input
        {{ $attributes->class('switch__control') }}
        id="{{ $name }}"
        type="checkbox"
        role="switch"
        name="{{ $name }}"
        value="1"
        @if ($hint) aria-describedby="{{ $name }}-hint" @endif
        @checked(old() === [] ? $checked : (bool) old($name))
    >

    <div class="switch__text">
        <label class="switch__label" for="{{ $name }}">{{ $label }}</label>
        @if ($hint)
            <p class="switch__hint" id="{{ $name }}-hint">{{ $hint }}</p>
        @endif
    </div>
</div>
