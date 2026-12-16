{{-- Shared <head> for both layouts. Expects $title (string|null), and $preview (title, text, image) on a page people share. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>

<meta name="description" content="{{ $preview['text'] ?? 'OceanCleanse brings people together to clean up beaches, rivers and seas. Join an event, host your own or donate.' }}">

{{-- The icon for browser tabs, an iPhone home screen and an Android home screen. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#ffffff">

@isset($preview)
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
