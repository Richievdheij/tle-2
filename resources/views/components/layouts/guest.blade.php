{{--
    Signed-out shell (login, register, password reset): <x-layouts.guest title="Log in">…</x-layouts.guest>.
    Props: title (used in <title> and as the card's <h1>), wide (a wider card, for a form with fields side by side).
--}}
@props(['title' => null, 'wide' => false])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
    </head>

    <body>
        <a class="skip-link" href="#main">Skip to content</a>

        <div class="guest">
            <x-logo />

            <main @class(['guest__main', 'guest__main--wide' => $wide, 'card']) id="main" tabindex="-1">
                @if ($title)
                    <header class="card__header">
                        <h1 class="card__title">{{ $title }}</h1>
                    </header>
                @endif

                <div class="guest__flash">
                    @include('partials.flash')
                </div>

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
