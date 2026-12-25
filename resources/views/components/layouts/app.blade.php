@props(['title', 'nav' => true, 'wide' => false])

@php
    // Projects joins this list when its page exists, so that no item opens an
    // empty page (UX: shell and navigation).
    $items = [
        ['Home', 'home', 'home'],
        ['Learn', 'learn', 'path'],
        ['Resources', 'resources', 'book'],
        ['Profile', 'profile', 'person'],
    ];

    // Choosing study days comes before the rest, so that page has no menu.
    $sidebar = $nav && ! $wide && auth()->check();
@endphp

<!DOCTYPE html>
<html lang="en">
<x-head :title="$title" />
<body class="min-h-screen bg-[#f8f7ff] text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-20 focus:rounded-md focus:bg-white focus:px-4 focus:py-3 focus:shadow">Skip to content</a>

    <header class="border-b border-line bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-2">
            <a href="{{ auth()->check() ? route('home') : route('welcome') }}" class="flex min-h-11 min-w-0 items-center">
                <img src="{{ asset('brand/logo.svg') }}" alt="{{ config('app.name') }}, home" width="199" height="44">
            </a>

            @auth
                <div class="relative flex-none" x-data="{ open: false }" @keydown.escape.window="open = false">
                    <button type="button" class="btn-quiet" @click="open = ! open" :aria-expanded="open" aria-controls="account-menu">
                        <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                        <span aria-hidden="true">▾</span>
                        <span class="sr-only">Account menu</span>
                    </button>
                    <div id="account-menu" x-cloak x-show="open" @click.outside="open = false" class="absolute right-0 z-10 mt-1 w-48 rounded-md border border-slate-200 bg-white p-1 shadow-lg">
                        <a href="{{ route('profile') }}" class="flex min-h-11 items-center rounded px-3 hover:bg-slate-100">Profile</a>
                        {{-- data-sign-out: the browser removes this learner's drafts (resources/js/session.js). --}}
                        <form method="POST" action="{{ route('logout') }}" data-sign-out="{{ auth()->user()->browserKey() }}">
                            @csrf
                            <button type="submit" class="flex min-h-11 w-full items-center rounded px-3 text-left hover:bg-slate-100">Sign out</button>
                        </form>
                    </div>
                </div>
            @else
                <nav aria-label="Account" class="flex flex-none gap-2">
                    <a href="{{ route('login') }}" class="btn-quiet">Sign in</a>
                    <a href="{{ route('register') }}" class="btn">Register</a>
                </nav>
            @endauth
        </div>
    </header>

    {{-- A wide page draws its own bands across the whole window. --}}
    <div @class(['mx-auto max-w-6xl px-4 py-6' => ! $wide, 'md:flex md:gap-10' => $sidebar, 'pb-24 md:pb-6' => $sidebar])>
        @if ($sidebar)
            {{-- Sidebar on wide screens, bottom bar on narrow ones. --}}
            <nav aria-label="Main" class="fixed inset-x-0 bottom-0 z-10 border-t border-line bg-white md:static md:w-44 md:shrink-0 md:border-0 md:bg-transparent">
                <ul class="flex md:flex-col md:gap-1">
                    @foreach ($items as [$label, $route, $icon])
                        <li class="flex-1 md:flex-none">
                            <a href="{{ route($route) }}"
                               @if (request()->routeIs($route)) aria-current="page" @endif
                               class="flex min-h-16 flex-col items-center justify-center gap-1 px-1 text-[13px] font-semibold text-muted hover:bg-tint aria-[current=page]:bg-[#e6e3ff] aria-[current=page]:font-bold aria-[current=page]:text-[#312e81] md:min-h-12 md:flex-row md:justify-start md:gap-3 md:rounded-[14px] md:px-4 md:text-base">
                                <x-icon :name="$icon" size="22" />
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        <main id="main" tabindex="-1" @class(['w-full min-w-0', 'max-w-3xl' => $sidebar, 'mx-auto max-w-5xl' => ! $sidebar && ! $wide])>
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>
