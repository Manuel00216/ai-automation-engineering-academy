@php
    $columns = [
        'Learn' => ['#tour' => 'How it works', '#try' => 'Try the demo', '#roadmap' => 'Roadmap', '#projects' => 'Projects'],
        'Account' => auth()->check()
            ? [route('home') => 'Home', route('profile') => 'Profile']
            : [route('login') => 'Sign in', route('register') => 'Register'],
        'Help' => ['#faq' => 'Questions', '#top' => 'Back to top'],
    ];
@endphp

<footer class="overflow-hidden bg-tint-soft">
    <div class="mx-auto flex w-full max-w-[1160px] flex-wrap gap-8 px-5 pb-4 pt-14">
        <div class="flex min-w-0 flex-[2_1_300px] flex-col gap-3.5 max-[380px]:basis-full">
            <img src="{{ asset('brand/logo.svg') }}" alt="{{ config('app.name') }}" width="199" height="44" class="self-start">
            <p class="text-[clamp(24px,2.8vw,32px)] font-extrabold leading-tight tracking-tight">Small steps.<br>Real automations.</p>
        </div>

        @foreach ($columns as $title => $links)
            <nav aria-label="{{ $title }}" class="min-w-0 flex-[1_1_150px]">
                <p class="mb-1 text-[13px] font-extrabold uppercase tracking-widest text-muted">{{ $title }}</p>
                <ul>
                    @foreach ($links as $href => $label)
                        <li><a href="{{ $href }}" class="inline-flex min-h-11 items-center font-medium underline-offset-4 hover:underline">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        <p class="basis-full border-t border-line pt-5 text-[13px] text-muted">Code: MIT. Lessons: CC BY 4.0. n8n, Make and Zapier are names of their owners. This course is not made or endorsed by them.</p>
    </div>

    {{-- textLength makes the word fill the width with any font; the viewBox is tall enough to show the whole letters. --}}
    <svg viewBox="0 0 1000 168" aria-hidden="true" class="block w-full fill-brand px-2 font-extrabold tracking-tighter">
        <text x="0" y="158" font-size="220" textLength="1000" lengthAdjust="spacingAndGlyphs">Automate</text>
    </svg>
</footer>
