@props(['title'])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<x-head :title="$title">
    <meta name="description" content="A project-based course for people learning to build AI automations with n8n, Make and Zapier.">
</x-head>
<body class="overflow-x-clip bg-white text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-3 focus:z-20 focus:rounded-xl focus:bg-ink focus:px-4 focus:py-3 focus:font-bold focus:text-white">Skip to content</a>

    {{ $slot }}

    @livewireScripts
</body>
</html>
