<x-layouts.app title="Sign in">
    <h1 class="text-2xl font-bold">Sign in</h1>

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 max-w-sm space-y-4">
        @csrf

        <x-field label="Email" name="email" type="email" :value="old('email')" autocomplete="username" required autofocus />
        <x-field label="Password" name="password" type="password" autocomplete="current-password" required />

        <button type="submit" class="btn">Sign in</button>
    </form>

    <p class="mt-4">New here? <a href="{{ route('register') }}" class="underline">Create an account</a>.</p>
</x-layouts.app>
