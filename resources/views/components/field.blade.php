{{--
    Text field: label, input, and hint or validation error, with aria-invalid/aria-describedby wired up.

    <x-field name="email" type="email" label="Email address" hint="We send your receipts here." required />

    Props: name (required), label (defaults to name), type (default text), value (old($name) wins), hint, error (defaults to the bag's error for name), id (defaults to name), bag (error bag, for validateWithBag; old($name) then only counts when that bag has errors), mark (a red star: required), maxlength (adds the character counter, red at the limit), flush (no space below). Type password always gets a button that shows what was typed.
    Other attributes (required, autocomplete, placeholder, disabled) land on the <input>. Clearing a saved value shows that value as the placeholder.
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'error' => null,
    'id' => null,
    'bag' => 'default',
    'mark' => false,
    'maxlength' => null,
    'flush' => false,
])

@php
    $id ??= $name;
    $fieldErrors = $errors->getBag($bag);
    $message = $error ?? ($fieldErrors->has($name) ? $fieldErrors->first($name) : null);
    $hasError = $message !== null;
    // A form with its own bag takes back its old input only when that form failed.
    $text = $bag === 'default' || $fieldErrors->any() ? old($name, $value) : $value;
    $placeholder = filled($value) && $type !== 'password' ? $value : $attributes->get('placeholder');
    $describedBy = array_filter([
        $hint && ! $hasError ? $id.'-hint' : null,
        $hasError ? $id.'-error' : null,
        $maxlength ? $id.'-count' : null,
    ]);
@endphp

<div @class(['field', 'field--invalid' => $hasError, 'field--flush' => $flush])>
    <div class="field__top">
        <label class="field__label" for="{{ $id }}">{{ $label ?? $name }}@if ($mark)<span class="field__star" aria-hidden="true">*</span><span class="sr-only"> (required)</span>@endif</label>

        @if ($maxlength)
            <x-character-count id="{{ $id }}-count" :max="$maxlength" :text="(string) $text" />
        @endif
    </div>

    <div class="field__box">
        <input
            {{ $attributes->except('placeholder')->class('field__control') }}
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $text }}"
            @if (filled($placeholder)) placeholder="{{ $placeholder }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
        >

        @if ($type === 'password')
            {{-- Hidden until password-reveal.js runs: without script the button does nothing. --}}
            <span class="field__reveal" data-password-reveal hidden>
                <button class="icon-button" type="button" aria-controls="{{ $id }}" aria-label="Show password">
                    <span data-when="hidden"><x-icon name="eye" /></span>
                    <span data-when="shown" hidden><x-icon name="eye-off" /></span>
                </button>
            </span>
        @endif
    </div>

    @if ($hasError)
        <p class="field__error" id="{{ $id }}-error">{{ $message }}</p>
    @endif

    @if ($hint)
        <p class="field__hint" id="{{ $id }}-hint" @if ($hasError) hidden @endif>{{ $hint }}</p>
    @endif
</div>
