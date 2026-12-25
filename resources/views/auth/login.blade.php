<x-layouts.auth title="Sign in" aside-label="Your learning path">
    <x-slot:switch>
        <a href="{{ route('register') }}" class="btn-quiet text-sm">Register</a>
    </x-slot:switch>

    <div>
        <h1 class="mb-1.5 text-[32px] font-extrabold leading-tight tracking-tight">Welcome back</h1>
        <p class="text-muted">Sign in to your account.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <x-field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" placeholder="you@example.com" required autofocus />
        <x-field label="Password" name="password" type="password" autocomplete="current-password" required />

        <button type="submit" class="btn min-h-13 w-full text-[17px]">Sign in</button>
    </form>

    <p class="text-center">New here? <a href="{{ route('register') }}" class="font-bold text-brand underline">Create an account</a></p>
    <p class="rounded-xl bg-tint px-4 py-3 text-sm">Forgot your password? There is no email reset yet. Ask the person who runs this site.</p>

    <x-slot:aside>
        <p class="text-center text-[28px] font-extrabold leading-tight tracking-tight">Your path, one step at a time.</p>
        <ol class="flex flex-col gap-4">
            @foreach ([['What an automation engineer does', 'Completed'], ['Discover the problem first', 'Next'], ['Triggers, actions, and data', 'Not started']] as [$session, $state])
                <li @class(['flex items-center gap-3.5 rounded-2xl border bg-white/5 px-4 py-3.5', 'border-sun' => $state === 'Next', 'border-indigo-500' => $state !== 'Next'])>
                    <span @class(['flex size-9 flex-none items-center justify-center rounded-full font-extrabold', 'bg-green-600' => $state === 'Completed', 'bg-sun text-ink' => $state === 'Next', 'border-2 border-indigo-300' => $state === 'Not started'])>
                        @if ($state === 'Completed')
                            <x-icon name="check" size="18" stroke="3" />
                        @else
                            {{ $loop->iteration }}
                        @endif
                    </span>
                    <span><strong class="block">{{ $session }}</strong><span class="block text-sm text-indigo-200">{{ $state }}</span></span>
                </li>
            @endforeach
        </ol>
        <p class="text-center text-sm text-indigo-200">Example path. {{ \App\Models\CurriculumVersion::hasPublishedModule('M01') ? 'Module 1 is open.' : 'Lessons are not open yet.' }}</p>
    </x-slot:aside>
</x-layouts.auth>
