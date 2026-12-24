@props(['sessions'])

<ol {{ $attributes->class('grid grid-cols-[repeat(auto-fit,minmax(125px,1fr))] gap-2') }}>
    @foreach ($sessions as $session)
        <li class="rounded-xl bg-tint px-3 py-2.5">
            <span class="block text-sm text-muted">{{ $session['code'] }}<span class="sr-only">, {{ $session['title'] }}</span></span>
            <strong class="block whitespace-nowrap">{{ $session['date'] }}</strong>
            @if ($session['completed'])
                <span class="block text-sm font-bold text-green-800">Completed</span>
            @endif
        </li>
    @endforeach
</ol>
