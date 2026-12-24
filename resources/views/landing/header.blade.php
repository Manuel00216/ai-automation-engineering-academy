@php
    $links = [
        '#tour' => 'How it works',
        '#try' => 'Try the demo',
        '#roadmap' => 'Roadmap',
        '#projects' => 'Projects',
        '#faq' => 'Questions',
    ];
@endphp

<div id="top" class="bg-tint">
    <header class="relative mx-auto flex max-w-[1160px] items-center justify-between gap-2.5 px-5 py-4"
            x-data="{ menu: false }" @keydown.escape.window="menu = false">
        <a href="{{ route('welcome') }}" class="flex min-h-11 min-w-0 items-center">
            <img src="{{ asset('brand/logo.svg') }}" alt="{{ config('app.name') }}, home" width="199" height="44">
        </a>

        <div class="flex flex-none items-center gap-1.5">
            <nav aria-label="Page" class="mr-2 flex items-center max-[960px]:hidden">
                @foreach ($links as $href => $label)
                    <a href="{{ $href }}" class="inline-flex min-h-11 items-center whitespace-nowrap px-2.5 text-[15px] font-semibold underline-offset-4 hover:underline">{{ $label }}</a>
                @endforeach
            </nav>

            @auth
                <a href="{{ route('home') }}" class="btn bg-ink!">Go to Home</a>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center whitespace-nowrap px-2.5 text-[15px] font-bold underline-offset-4 hover:underline max-[960px]:hidden">Sign in</a>
                <a href="{{ route('register') }}" class="btn bg-ink!">Register</a>
            @endauth

            <button type="button" class="hidden size-11 cursor-pointer items-center justify-center rounded-full border border-line-strong bg-white max-[960px]:inline-flex"
                    @click="menu = ! menu" :aria-expanded="menu.toString()" aria-expanded="false" aria-controls="page-menu" aria-label="Menu">
                <x-icon name="menu" size="22" stroke="2.4" />
            </button>
        </div>

        <nav id="page-menu" aria-label="Menu" x-cloak x-show="menu" @click.outside="menu = false"
             class="absolute inset-x-5 top-full z-10 flex flex-col rounded-2xl border border-line bg-white p-2.5 shadow-xl">
            @foreach ($links as $href => $label)
                <a href="{{ $href }}" @click="menu = false" class="flex min-h-12 items-center rounded-xl px-3.5 font-semibold hover:bg-tint">{{ $label }}</a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" class="flex min-h-12 items-center border-t border-line px-3.5 font-bold text-brand">Sign in</a>
            @endguest
        </nav>
    </header>
</div>
