@props(['title', 'asideLabel', 'switch', 'aside'])

{{-- Sign in and Register: the form beside a panel with Nodi; on a narrow screen the form comes first. --}}
<!DOCTYPE html>
<html lang="en">
<x-head :title="$title" />
<body class="bg-white text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-3 focus:z-20 focus:rounded-xl focus:bg-ink focus:px-4 focus:py-3 focus:font-bold focus:text-white">Skip to content</a>

    <div class="flex min-h-screen flex-row-reverse flex-wrap">
        <div class="flex min-w-0 flex-[1_1_340px] flex-col gap-9 px-5 pb-14 pt-5">
            <header class="flex items-center justify-between gap-3">
                <a href="{{ route('welcome') }}" class="flex min-h-11 min-w-0 items-center">
                    <img src="{{ asset('brand/logo.svg') }}" alt="{{ config('app.name') }}, home" width="199" height="44">
                </a>
                <div class="flex-none">{{ $switch }}</div>
            </header>

            <main id="main" tabindex="-1" class="m-auto flex w-full max-w-100 flex-col gap-4">
                {{ $slot }}
            </main>
        </div>

        <aside aria-label="{{ $asideLabel }}" class="flex min-w-0 flex-[1_1_420px] items-center justify-center bg-gradient-to-br from-brand to-ink px-5 py-12 text-white">
            <div class="flex w-full max-w-105 flex-col gap-6">
                <div class="mx-auto w-37"><x-nodi class="h-auto w-full" /></div>
                {{ $aside }}
            </div>
        </aside>
    </div>

    @livewireScripts
</body>
</html>
