@php($version = auth()->user()->enrollments()->first()?->version)

<x-layouts.app title="Profile">
    <h1 class="text-3xl font-extrabold">Profile</h1>

    <div role="status" class="mt-4">
        @if (session('status') === 'name-updated')
            <p class="rounded-xl border border-green-700 bg-green-50 px-4 py-3">Name saved.</p>
        @elseif (session('status') === 'password-updated')
            <p class="rounded-xl border border-green-700 bg-green-50 px-4 py-3">Password changed. Other sessions were signed out.</p>
        @endif
    </div>

    <section class="mt-6 rounded-[20px] border border-line bg-white p-5 sm:p-7" aria-labelledby="plan-heading">
        <h2 id="plan-heading" class="text-[22px] font-extrabold">Study plan</h2>
        <livewire:profile.edit-study-plan />
    </section>

    <section class="mt-5 rounded-[20px] border border-line bg-white p-5 sm:p-7" aria-labelledby="account-heading">
        <h2 id="account-heading" class="text-[22px] font-extrabold">Account</h2>

        <dl class="mt-4 grid grid-cols-[max-content_minmax(0,1fr)] gap-x-6 gap-y-2">
            <dt class="text-muted">Email</dt>
            <dd class="break-all font-bold">{{ auth()->user()->email }}</dd>
            @if ($version)
                <dt class="text-muted">Lessons</dt>
                <dd class="font-bold">Version {{ $version->number }}</dd>
            @endif
        </dl>
        <p class="mt-1 text-sm text-muted">The email cannot be changed.</p>

        <div class="mt-7">
            <livewire:profile.update-name />
        </div>

        <h3 id="password-heading" class="mb-3 mt-7 text-lg font-extrabold">Password</h3>

        <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4" aria-labelledby="password-heading">
            @csrf
            @method('PUT')

            <x-field label="Current password" name="current_password" type="password" bag="updatePassword" autocomplete="current-password" required />
            <x-field label="New password" name="password" type="password" bag="updatePassword" hint="8 characters or more." autocomplete="new-password" required />
            <x-field label="Repeat new password" name="password_confirmation" type="password" bag="updatePassword" autocomplete="new-password" required />

            <button type="submit" class="btn">Change password</button>
        </form>
    </section>
</x-layouts.app>
