{{--
    Page shell: <x-layouts.app title="Profile">…</x-layouts.app>.
    Props: title (prepended to the app name in <title>), flush (full-width sections with their own container), preview (title, text and image that apps show for a shared link).
    Optional $header slot renders a band above the content.
--}}
@props(['title' => null, 'flush' => false, 'preview' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title, 'preview' => $preview])
    </head>

    <body>
        {{-- First focusable element, so keyboard users can skip the navigation. --}}
        <a class="skip-link" href="#main">Skip to content</a>

        <div class="site">
            {{-- Header and content fill at least one screen; the footer starts below it. --}}
            <div class="site__screen">
                @include('partials.header')

                <main class="site__main" id="main" tabindex="-1">
                    @isset($header)
                        <div class="site__intro">
                            <div class="container">
                                {{ $header }}
                            </div>
                        </div>
                    @endisset

                    @if ($flush)
                        <div class="container site__flash">
                            @include('partials.flash')
                        </div>

                        {{ $slot }}
                    @else
                        <div class="container site__content">
                            @include('partials.flash')

                            {{ $slot }}
                        </div>
                    @endif
                </main>
            </div>

            @include('partials.footer')
        </div>
    </body>
</html>
