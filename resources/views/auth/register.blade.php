<x-layouts.app title="Register">
    <h1 class="text-2xl font-bold">Create an account</h1>

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 max-w-sm space-y-4">
        @csrf

        <x-field label="Display name" name="name" :value="old('name')" hint="A nickname is fine." maxlength="80" autocomplete="nickname" required autofocus />
        <x-field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" required />
        <x-field label="Password" name="password" type="password" hint="8 characters or more. There is no email reset yet." autocomplete="new-password" required />
        <x-field label="Repeat password" name="password_confirmation" type="password" autocomplete="new-password" required />

        <button type="submit" class="btn">Create account</button>
    </form>

    <p class="mt-4">Already have an account? <a href="{{ route('login') }}" class="underline">Sign in</a>.</p>
</x-layouts.app>
