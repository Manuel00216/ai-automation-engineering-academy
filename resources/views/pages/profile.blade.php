<x-layouts.app title="Profile">
    <h1 class="text-2xl font-bold">Profile</h1>

    <div role="status" class="mt-4">
        @if (session('status') === 'name-updated')
            <p class="rounded-md border border-green-700 bg-green-50 px-3 py-2">Name saved.</p>
        @elseif (session('status') === 'password-updated')
            <p class="rounded-md border border-green-700 bg-green-50 px-3 py-2">Password changed. Other sessions were signed out.</p>
        @endif
    </div>

    <dl class="mt-4">
        <dt class="font-medium">Email</dt>
        <dd class="break-all">{{ auth()->user()->email }}</dd>
        <dd class="text-sm text-slate-600">The email cannot be changed.</dd>
    </dl>

    <section class="mt-8" aria-labelledby="name-heading">
        <h2 id="name-heading" class="mb-3 text-lg font-semibold">Display name</h2>
        <livewire:profile.update-name />
    </section>

    <section class="mt-8" aria-labelledby="password-heading">
        <h2 id="password-heading" class="mb-3 text-lg font-semibold">Password</h2>

        <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field label="Current password" name="current_password" type="password" bag="updatePassword" autocomplete="current-password" required />
            <x-field label="New password" name="password" type="password" bag="updatePassword" hint="8 characters or more." autocomplete="new-password" required />
            <x-field label="Repeat new password" name="password_confirmation" type="password" bag="updatePassword" autocomplete="new-password" required />

            <button type="submit" class="btn">Change password</button>
        </form>
    </section>
</x-layouts.app>
