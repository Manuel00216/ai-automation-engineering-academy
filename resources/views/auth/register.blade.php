<x-layouts.auth title="Register" aside-label="What is planned">
    <x-slot:switch>
        <a href="{{ route('login') }}" class="btn-quiet text-sm">Sign in</a>
    </x-slot:switch>

    <div>
        <h1 class="mb-1.5 text-[32px] font-extrabold leading-tight tracking-tight">Create your account</h1>
        <p class="text-muted">Only a name, an email and a password.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <x-field label="Display name" name="name" :value="old('name')" hint="A nickname is fine." maxlength="80" autocomplete="nickname" required autofocus />
        <x-field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" placeholder="you@example.com" required />
        <x-field label="Password" name="password" type="password" hint="8 characters or more." autocomplete="new-password" required />
        <x-field label="Repeat password" name="password_confirmation" type="password" autocomplete="new-password" required />

        <p class="text-sm text-muted">The app keeps your name, email and progress. There is no email reset yet, so keep your password safe.</p>
        <button type="submit" class="btn min-h-13 w-full text-[17px]">Create account</button>
    </form>

    <p class="text-center">Already have an account? <a href="{{ route('login') }}" class="font-bold text-brand underline">Sign in</a></p>

    <x-slot:aside>
        <p class="text-center text-[28px] font-extrabold leading-tight tracking-tight">Learn by building, one step at a time.</p>
        <ul class="flex flex-col gap-3">
            @foreach ([['rule', 'A clear path', 'You will always see your next session.'], ['calendar', 'Your own schedule', 'You will pick your start date and study days.'], ['check', 'Honest progress', 'It will count work you did, not clicks.']] as [$icon, $name, $text])
                <li class="flex items-center gap-3.5 rounded-2xl border border-indigo-500 bg-white/5 px-4 py-3.5">
                    <span class="flex size-10 flex-none items-center justify-center rounded-xl bg-white/10 text-sun"><x-icon :name="$icon" size="22" /></span>
                    <span><strong class="block">{{ $name }}</strong><span class="block text-sm text-indigo-200">{{ $text }}</span></span>
                </li>
            @endforeach
        </ul>
        <p class="text-center text-sm text-indigo-200">{{ \App\Models\CurriculumVersion::hasPublishedModule('M01') ? 'Module 1 is open.' : 'Lessons are not open yet.' }}</p>
    </x-slot:aside>
</x-layouts.auth>
