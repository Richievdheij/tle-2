{{--
    Textarea: a heading as label, a hint, the text and a character counter that turns red at the limit.

    <x-textarea name="message" label="Say thank you" hint="Everyone can read this." maxlength="2000" required />

    Props: name (required), label (required), maxlength (required), hint, value (old($name) wins), large (room for a longer text). Other attributes (required adds a red star, placeholder) land on the <textarea>. Clearing a saved text shows that text as the placeholder.
--}}
@props([
    'name',
    'label',
    'maxlength',
    'hint' => null,
    'value' => null,
    'large' => false,
])

@php
    $text = old($name, $value);
    $text = is_string($text) ? $text : '';
    $placeholder = filled($value) ? $value : $attributes->get('placeholder');
    $message = $errors->first($name);
@endphp

<div @class(['field', 'field--flush', 'textarea', 'textarea--large' => $large, 'field--invalid' => $message])>
    <div>
        <h2 class="textarea__title"><label for="{{ $name }}">{{ $label }}@if ($attributes->get('required'))<span class="field__star" aria-hidden="true">*</span>@endif</label></h2>
        @if ($hint)
            <p class="field__hint" id="{{ $name }}-hint">{{ $hint }}</p>
        @endif
    </div>

    <textarea
        {{ $attributes->except('placeholder')->class('field__control textarea__control') }}
        id="{{ $name }}"
        name="{{ $name }}"
        @if (filled($placeholder)) placeholder="{{ $placeholder }}" @endif
        aria-describedby="{{ $hint ? $name.'-hint ' : '' }}{{ $name }}-error {{ $name }}-count"
        @if ($message) aria-invalid="true" @endif
    >{{ $text }}</textarea>

    <div class="textarea__footer">
        <p class="field__error" id="{{ $name }}-error">{{ $message }}</p>
        <x-character-count id="{{ $name }}-count" :max="$maxlength" :text="$text" />
    </div>
</div>
