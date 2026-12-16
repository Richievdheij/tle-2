{{--
    Icon: a line icon in currentColor. Decorative unless you pass label (needed when no text sits next to it).

    <x-icon name="search" size="24" label="Search" />

    Props: name (required): arrow-right|arrow-left|check|close|download|cloud-upload|search|chevron-down|user|users|log-out|calendar|map-pin|menu|spinner|share|clock|edit|trash|plus|more|mail|filter|sort|arrow-up|arrow-down|chart-bars|chart-line|award|heart|facebook|whatsapp|x|linkedin|copy|eye|eye-off, size: 16|24, label.
--}}
@props([
    'name',
    'size' => 16,
    'label' => null,
])

@php
    $maskId = 'icon-mask-'.str()->random(8);
@endphp

<svg
    {{ $attributes->class(['icon', 'icon--24' => (int) $size === 24, 'icon--spinner' => $name === 'spinner']) }}
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 16 16"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    focusable="false"
    @if ($label) role="img" aria-label="{{ $label }}" @else aria-hidden="true" @endif
>
@switch($name)
    @case('arrow-right')
        <path d="M1 8H15M9 14L15 8L9 2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('arrow-left')
        <path d="M13 8H3M7.5 12.5L3 8L7.5 3.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('check')
        <path d="M2 8.5L6 12.5L14 3.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('close')
        <path d="M3 3L13 13M13 3L3 13" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('download')
        <path d="M8 1V11M12.5 6.5L8 11L3.5 6.5M2 15H14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('cloud-upload')
        <path d="M10.75 10.75L8 8L5.25 10.75M8 8V14.25M13.6 12.25A3.35 3.35 0 0 0 12 6H11.15A5.35 5.35 0 1 0 2 10.85" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('search')
        <path d="M10.5 10.5L14 14M11.5 7C11.5 9.48528 9.48528 11.5 7 11.5C4.51472 11.5 2.5 9.48528 2.5 7C2.5 4.51472 4.51472 2.5 7 2.5C9.48528 2.5 11.5 4.51472 11.5 7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('chevron-down')
        <path d="M3.5 6L8 10.5L12.5 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('user')
        <path d="M2.5 14.5C3.2 11.8 5.4 10.5 8 10.5C10.6 10.5 12.8 11.8 13.5 14.5M11 5.5C11 7.15685 9.65685 8.5 8 8.5C6.34315 8.5 5 7.15685 5 5.5C5 3.84315 6.34315 2.5 8 2.5C9.65685 2.5 11 3.84315 11 5.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('users')
        <path d="M1.5 14C2.1 11.7 3.9 10.5 6 10.5C8.1 10.5 9.9 11.7 10.5 14M8.5 5.5C8.5 6.88 7.38 8 6 8C4.62 8 3.5 6.88 3.5 5.5C3.5 4.12 4.62 3 6 3C7.38 3 8.5 4.12 8.5 5.5ZM10.5 3.2C11.6 3.5 12.4 4.4 12.4 5.5C12.4 6.6 11.6 7.5 10.5 7.8M12 10.7C13.3 11.1 14.2 12.3 14.5 14" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('log-out')
        <path d="M6 2.5H3.5V13.5H6M7.5 8H14M11 11L14 8L11 5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('calendar')
        <path d="M2 7H14M5.5 1.5V4.5M10.5 1.5V4.5M3 3.5H13C13.5523 3.5 14 3.94772 14 4.5V13C14 13.5523 13.5523 14 13 14H3C2.44772 14 2 13.5523 2 13V4.5C2 3.94772 2.44772 3.5 3 3.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('map-pin')
        <mask id="{{ $maskId }}" fill="white">
        {{-- One even-odd path: the pin with the dot cut out, so the masked stroke stays inside the pin. --}}
        <path fill-rule="evenodd" d="M8 14.5C8 14.5 13 10.2 13 6.5C13 3.7 10.8 1.5 8 1.5C5.2 1.5 3 3.7 3 6.5C3 10.2 8 14.5 8 14.5ZM8 8.25C8.9665 8.25 9.75 7.4665 9.75 6.5C9.75 5.5335 8.9665 4.75 8 4.75C7.0335 4.75 6.25 5.5335 6.25 6.5C6.25 7.4665 7.0335 8.25 8 8.25Z"/>
        </mask>
        <path d="M8 14.5C8 14.5 13 10.2 13 6.5C13 3.7 10.8 1.5 8 1.5C5.2 1.5 3 3.7 3 6.5C3 10.2 8 14.5 8 14.5ZM8 8.25C8.9665 8.25 9.75 7.4665 9.75 6.5C9.75 5.5335 8.9665 4.75 8 4.75C7.0335 4.75 6.25 5.5335 6.25 6.5C6.25 7.4665 7.0335 8.25 8 8.25Z" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor" mask="url(#{{ $maskId }})"/>
        @break
    @case('menu')
        <path d="M2 4H14M2 8H14M2 12H14" stroke-width="2" stroke-linecap="round" stroke="currentColor"/>
        @break
    @case('spinner')
        <path opacity="0.25" d="M14 8C14 11.3137 11.3137 14 8 14C4.68629 14 2 11.3137 2 8C2 4.68629 4.68629 2 8 2C11.3137 2 14 4.68629 14 8Z" stroke-width="2" stroke="currentColor"/>
        <path d="M8 2C9.5913 2 11.1174 2.63214 12.2426 3.75736C13.3679 4.88258 14 6.4087 14 8" stroke-width="2" stroke-linecap="round" stroke="currentColor"/>
        @break
    @case('share')
        <path d="M13.5 7V2.5H9M13.5 2.5L7.5 8.5M11.5 10V13.5H2.5V4.5H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('clock')
        <path d="M8 4.75V8L10.25 9.5M14 8C14 11.3137 11.3137 14 8 14C4.68629 14 2 11.3137 2 8C2 4.68629 4.68629 2 8 2C11.3137 2 14 4.68629 14 8Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('edit')
        <path d="M9 4L12 7M10.5 2.5L13.5 5.5L6 13H3V10L10.5 2.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('trash')
        <path d="M2.5 4.5H13.5M6 4.5V2.5H10V4.5M4 4.5L4.75 13.5H11.25L12 4.5M6.75 7V11M9.25 7V11" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('plus')
        <path d="M8 3V13M3 8H13" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('more')
        <path d="M3 8H3.01M8 8H8.01M13 8H13.01" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('mail')
        <path d="M2.5 4L8 8.5L13.5 4M2.5 3.5H13.5V12.5H2.5V3.5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('filter')
        <path d="M2.5 4H13.5M4.5 8H11.5M6.5 12H9.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('sort')
        <path d="M5 3V13M7.5 5.5L5 3L2.5 5.5M11 13V3M13.5 10.5L11 13L8.5 10.5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('arrow-up')
        <path d="M8 13V3M12 7L8 3L4 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('arrow-down')
        <path d="M8 3V13M12 9L8 13L4 9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('chart-bars')
        <path d="M3 13V8M8 13V3M13 13V6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('chart-line')
        <path d="M2 12L6 7L9 10L14 3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('award')
        <path d="M5.5 8.7L4.5 14.5L8 12.5L11.5 14.5L10.5 8.7M12 5.5C12 7.70914 10.2091 9.5 8 9.5C5.79086 9.5 4 7.70914 4 5.5C4 3.29086 5.79086 1.5 8 1.5C10.2091 1.5 12 3.29086 12 5.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('heart')
        <path d="M8 13.5C8 13.5 2 10 2 5.75C2 4 3.4 2.5 5.1 2.5C6.3 2.5 7.4 3.2 8 4.2C8.6 3.2 9.7 2.5 10.9 2.5C12.6 2.5 14 4 14 5.75C14 10 8 13.5 8 13.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('copy')
        <path d="M5.5 5.5V3.25C5.5 2.84 5.84 2.5 6.25 2.5H12.75C13.16 2.5 13.5 2.84 13.5 3.25V9.75C13.5 10.16 13.16 10.5 12.75 10.5H10.5M3.25 5.5H9.75C10.16 5.5 10.5 5.84 10.5 6.25V12.75C10.5 13.16 10.16 13.5 9.75 13.5H3.25C2.84 13.5 2.5 13.16 2.5 12.75V6.25C2.5 5.84 2.84 5.5 3.25 5.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('eye')
        <path d="M1.5 8C2.8 5.2 5.2 3.5 8 3.5C10.8 3.5 13.2 5.2 14.5 8C13.2 10.8 10.8 12.5 8 12.5C5.2 12.5 2.8 10.8 1.5 8ZM10 8C10 9.1 9.1 10 8 10C6.9 10 6 9.1 6 8C6 6.9 6.9 6 8 6C9.1 6 10 6.9 10 8Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('eye-off')
        <path d="M2.5 2.5L13.5 13.5M6.6 6.6C6.2 6.95 6 7.45 6 8C6 9.1 6.9 10 8 10C8.55 10 9.05 9.8 9.4 9.4M6.4 3.7C6.9 3.57 7.45 3.5 8 3.5C10.8 3.5 13.2 5.2 14.5 8C14.1 8.85 13.6 9.6 13 10.2M4.3 4.6C3.1 5.4 2.15 6.6 1.5 8C2.8 10.8 5.2 12.5 8 12.5C9.2 12.5 10.35 12.2 11.35 11.6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor"/>
        @break
    @case('facebook')
        <path d="M9.25 14.5V8.75H11.2L11.5 6.5H9.25V5.05C9.25 4.4 9.45 3.95 10.4 3.95H11.6V1.95C11.4 1.92 10.7 1.85 9.9 1.85C8.2 1.85 7 2.9 7 4.8V6.5H5V8.75H7V14.5H9.25Z" fill="currentColor"/>
        @break
    @case('whatsapp')
        <path transform="translate(0.67 0.67) scale(0.611)" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" fill="currentColor"/>
        @break
    @case('x')
        <path transform="translate(0.67 0.67) scale(0.611)" d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" fill="currentColor"/>
        @break
    @case('linkedin')
        <path transform="translate(1.6 1) scale(0.56)" d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.22 8h4.56v14H.22V8zm7.4 0h4.37v1.92h.06c.61-1.15 2.1-2.37 4.32-2.37 4.62 0 5.47 3.04 5.47 7V22h-4.56v-6.6c0-1.58-.03-3.6-2.2-3.6-2.2 0-2.53 1.71-2.53 3.48V22H7.62V8z" fill="currentColor"/>
        @break
    @default
        @php
            throw new InvalidArgumentException("Unknown icon [{$name}]. See resources/views/components/icon.blade.php for the set.");
        @endphp
@endswitch
</svg>
