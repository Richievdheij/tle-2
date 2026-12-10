{{--
    Character counter inside a .field: <x-field> and <x-textarea> add it as soon as they have a maxlength.
    The limit does not cut off text: character-count.js turns the field red and says how much is too long.

    Props: max (required), text (required; the current value).
--}}
@props(['max', 'text'])

<p {{ $attributes->class('field__count') }} data-character-count="{{ $max }}"><span data-character-count-output>{{ number_format(mb_strlen($text)) }}</span> / {{ number_format((int) $max) }}</p>
