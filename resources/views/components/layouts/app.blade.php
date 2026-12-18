@props(['title'])

@php
    // Learn, Projects and Resources join this list when their pages exist,
    // so that no item opens an empty page (UX: shell and navigation).
    $nav = [
        ['Home', 'home'],
        ['Profile', 'profile'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-20 focus:rounded-md focus:bg-white focus:px-4 focus:py-3 focus:shadow">Skip to content</a>

    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2">
            <a href="{{ auth()->check() ? route('home') : route('welcome') }}" class="flex min-h-11 items-center font-semibold">{{ config('app.name') }}</a>

            @auth
                <div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
                    <button type="button" class="btn-quiet" @click="open = ! open" :aria-expanded="open" aria-controls="account-menu">
                        <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                        <span aria-hidden="true">▾</span>
                        <span class="sr-only">Account menu</span>
                    </button>
                    <div id="account-menu" x-cloak x-show="open" @click.outside="open = false" class="absolute right-0 z-10 mt-1 w-48 rounded-md border border-slate-200 bg-white p-1 shadow-lg">
                        <a href="{{ route('profile') }}" class="flex min-h-11 items-center rounded px-3 hover:bg-slate-100">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex min-h-11 w-full items-center rounded px-3 text-left hover:bg-slate-100">Sign out</button>
                        </form>
                    </div>
                </div>
            @else
                <nav aria-label="Account" class="flex gap-2">
                    <a href="{{ route('login') }}" class="btn-quiet">Sign in</a>
                    <a href="{{ route('register') }}" class="btn">Register</a>
                </nav>
            @endauth
        </div>
    </header>

    <div @class(['mx-auto max-w-6xl px-4 py-6', 'md:flex md:gap-8' => auth()->check(), 'pb-24 md:pb-6' => auth()->check()])>
        @auth
            {{-- Sidebar on wide screens, bottom bar on narrow ones. --}}
            <nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-10 border-t border-slate-200 bg-white md:static md:w-44 md:shrink-0 md:border-0 md:bg-transparent">
                <ul class="flex md:flex-col md:gap-1">
                    @foreach ($nav as [$label, $route])
                        <li class="flex-1">
                            <a href="{{ route($route) }}"
                               @if (request()->routeIs($route)) aria-current="page" @endif
                               class="flex min-h-12 items-center justify-center px-3 md:justify-start md:rounded-md aria-[current=page]:font-semibold aria-[current=page]:underline md:aria-[current=page]:bg-slate-200">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endauth

        <main id="main" tabindex="-1" class="w-full min-w-0 max-w-2xl">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
