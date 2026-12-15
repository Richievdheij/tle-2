{{-- Shared <head> for both layouts. Expects $title (string|null), and $preview (title, text, image) on a page people share. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>

@isset($preview)
    <meta name="description" content="{{ $preview['text'] }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="OceanCleanse">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $preview['title'] }} | OceanCleanse">
    <meta property="og:description" content="{{ $preview['text'] }}">
    <meta property="og:image" content="{{ $preview['image'] }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
@endisset

@vite(['resources/scss/main.scss', 'resources/css/tailwind.css', 'resources/js/app.js'])
