<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? __('Farm Eggs') }}</title>
        <link rel="icon" href="{{ asset('favicon.png') }}?v=2" type="image/png">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|trirong:500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-cream font-sans text-soil antialiased">
        <div class="flex min-h-screen flex-col">
            @php($menuLabels = ['open' => __('Open menu'), 'close' => __('Close menu')])
            <header x-data='{ open: false, labels: @json($menuLabels) }' class="sticky top-0 z-40 border-b border-soil/10 bg-cream/95 backdrop-blur">
                <div class="border-b border-soil/10">
                    <div class="mx-auto flex h-9 max-w-6xl items-center justify-end px-4 sm:px-6 lg:px-8">
                        <x-language-switcher />
                    </div>
                </div>
                <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-semibold tracking-tight text-soil">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="h-12 w-auto">
                        {{ __('Farm Eggs') }}
                    </a>

                    <nav class="hidden items-center gap-7 text-sm font-medium lg:flex" aria-label="{{ __('Primary') }}">
                        <a href="{{ route('packages.index') }}" @class(['nav-link hover:text-olive', 'text-olive' => request()->routeIs('packages.index')])>{{ __('Packages') }}</a>
                        <a href="{{ route('subscribe') }}" @class(['nav-link hover:text-olive', 'text-olive' => request()->routeIs('subscribe')])>{{ __('Subscription') }}</a>
                        <a href="{{ route('farm') }}" @class(['nav-link hover:text-olive', 'text-olive' => request()->routeIs('farm')])>{{ __('The farm') }}</a>
                        <a href="{{ route('questions') }}" @class(['nav-link hover:text-olive', 'text-olive' => request()->routeIs('questions')])>{{ __('Questions') }}</a>
                    </nav>

                    <div class="hidden items-center gap-4 lg:flex">
                        <a href="{{ route('cart.show') }}" @class(['nav-link text-sm font-semibold hover:text-olive', 'text-olive' => request()->routeIs('cart.show'), 'text-soil' => ! request()->routeIs('cart.show')])>
                            {{ __('Cart') }}@if ($cartCount > 0) ({{ $cartCount }})@endif
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-olive">{{ __('Account') }}</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-link text-sm font-semibold text-soil hover:text-olive">{{ __('Log in') }}</a>
                            <a href="{{ route('register') }}" class="btn-olive">{{ __('Register') }}</a>
                        @endauth
                    </div>

                    <div class="flex items-center gap-2 lg:hidden">
                        <a href="{{ route('cart.show') }}" class="text-sm font-semibold text-soil hover:text-olive">
                            {{ __('Cart') }}@if ($cartCount > 0) ({{ $cartCount }})@endif
                        </a>
                        <button
                            type="button"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-full text-soil hover:bg-cream-deep"
                            @click="open = ! open"
                            :aria-expanded="open.toString()"
                            aria-controls="mobile-menu"
                            :aria-label="open ? labels.close : labels.open"
                        >
                            <svg x-show="! open" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="mobile-menu" x-show="open" x-cloak class="border-t border-soil/10 bg-cream lg:hidden">
                    <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-3 text-base font-medium sm:px-6" aria-label="{{ __('Mobile') }}">
                        <a href="{{ route('packages.index') }}" class="rounded-lg px-3 py-3 hover:bg-cream-deep" @click="open = false">{{ __('Packages') }}</a>
                        <a href="{{ route('subscribe') }}" class="rounded-lg px-3 py-3 hover:bg-cream-deep" @click="open = false">{{ __('Subscription') }}</a>
                        <a href="{{ route('farm') }}" class="rounded-lg px-3 py-3 hover:bg-cream-deep" @click="open = false">{{ __('The farm') }}</a>
                        <a href="{{ route('questions') }}" class="rounded-lg px-3 py-3 hover:bg-cream-deep" @click="open = false">{{ __('Questions') }}</a>
                        <div class="mt-2 flex flex-col gap-2 border-t border-soil/10 pt-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn-olive">{{ __('Account') }}</a>
                            @else
                                <a href="{{ route('login') }}" class="btn-outline">{{ __('Log in') }}</a>
                                <a href="{{ route('register') }}" class="btn-olive">{{ __('Register') }}</a>
                            @endauth
                        </div>
                    </nav>
                </div>
            </header>

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-soil/10 bg-soil text-cream">
                <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
                    <div>
                        <p class="flex items-center gap-2 font-display text-xl font-semibold">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="h-10 w-auto">
                            {{ __('Farm Eggs') }}
                        </p>
                        <p class="mt-3 text-sm leading-6 text-cream/80">{{ __('Free-range eggs from our farm. Order a box once, or keep them coming.') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-yolk">{{ __('Visit') }}</p>
                        <ul class="mt-3 space-y-2 text-sm">
                            <li><a href="{{ route('packages.index') }}" class="hover:text-yolk">{{ __('Packages') }}</a></li>
                            <li><a href="{{ route('cart.show') }}" class="hover:text-yolk">{{ __('Cart') }}</a></li>
                            <li><a href="{{ route('subscribe') }}" class="hover:text-yolk">{{ __('Subscription') }}</a></li>
                            <li><a href="{{ route('farm') }}" class="hover:text-yolk">{{ __('The farm') }}</a></li>
                            <li><a href="{{ route('questions') }}" class="hover:text-yolk">{{ __('Questions') }}</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-yolk">{{ __('Contact') }}</p>
                        <p class="mt-3 text-sm leading-6 text-cream/80">hello@example.com<br>{{ __('Phone number coming soon') }}</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
