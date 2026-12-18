<x-layouts.app title="Welcome">
    <h1 class="text-3xl font-bold">{{ config('app.name') }}</h1>

    <p class="mt-4">A project-based course for people learning to build AI automations with n8n, Make and Zapier.</p>
    <p class="mt-2">It is being built. You can create an account now; lessons are not available yet.</p>

    <div class="mt-6 flex flex-wrap gap-3">
        @auth
            <a href="{{ route('home') }}" class="btn">Go to Home</a>
        @else
            <a href="{{ route('register') }}" class="btn">Create an account</a>
            <a href="{{ route('login') }}" class="btn-quiet">Sign in</a>
        @endauth
    </div>
</x-layouts.app>
