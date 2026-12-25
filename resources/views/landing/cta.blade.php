<section class="mx-auto max-w-[1160px] px-5 pb-[clamp(56px,7vw,96px)]">
    <div class="flex flex-wrap items-center justify-between gap-7 rounded-[32px] bg-gradient-to-br from-brand to-ink p-[clamp(28px,4.5vw,56px)] text-white">
        <div class="w-27 flex-none"><x-nodi class="h-auto w-full" /></div>

        <div class="min-w-0 flex-[1_1_280px]">
            <h2 class="mb-1.5 text-[clamp(28px,3.6vw,42px)] font-extrabold leading-tight tracking-tight">Ready to start?</h2>
            <p class="text-lg text-indigo-100">
                @auth
                    Your account is ready. {{ $hasModule ? 'Module 1 is open.' : 'Lessons open later.' }}
                @else
                    Create your account now. {{ $hasModule ? 'Module 1 is open.' : 'Lessons open later.' }}
                @endauth
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            @auth
                <a href="{{ route('home') }}" class="btn min-h-14 bg-sun! px-7 text-ink!">Go to Home</a>
            @else
                <a href="{{ route('register') }}" class="btn min-h-14 bg-sun! px-7 text-ink!">Create your account</a>
                <a href="{{ route('login') }}" class="inline-flex min-h-14 items-center rounded-full border-2 border-indigo-300 px-6 font-bold">Sign in</a>
            @endauth
        </div>
    </div>
</section>
