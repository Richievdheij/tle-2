{{--
    Select: a dropdown with a label and our own chevron, as high as a text field. Browsers that know `appearance: base-select` also open it as our own menu.

    <x-select name="frequency" label="Frequency" :options="['once' => 'One time', 'monthly' => 'Monthly']" flush />

    Props: name (required), label (required), options (value => text, required), value (the chosen one; old($name) wins), flush (no space below).
    Other attributes (required, disabled) land on the <select>.
--}}
@props([
    'name',
    'label',
    'options',
    'value' => null,
    'flush' => false,
])

@php
    $chosen = old($name, $value);
    $message = $errors->first($name);
@endphp

<div @class(['field', 'select', 'field--invalid' => $message, 'field--flush' => $flush])>
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>

    <div class="field__box">
        <select
            {{ $attributes->class('field__control select__control') }}
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($message) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        >
            @foreach ($options as $option => $text)
                <option value="{{ $option }}" @selected((string) $option === (string) $chosen)>{{ $text }}</option>
            @endforeach
        </select>
        <x-icon class="select__chevron" name="chevron-down" />
    </div>

    @if ($message)
        <p class="field__error" id="{{ $name }}-error">{{ $message }}</p>
    @endif
</div>
