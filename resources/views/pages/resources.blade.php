@php
    $card = 'mt-3 rounded-[20px] border border-line bg-white px-5 py-2 sm:px-6';
    $row = 'py-1.5';
@endphp

<x-layouts.app title="Resources">
    <h1 class="text-3xl font-extrabold leading-tight">Resources</h1>
    <p class="mt-2 max-w-[62ch] text-muted">Everything Module {{ $module->position }} uses, in session order. If a link stops working, the lesson text on this site is enough to continue.</p>

    @foreach ($sessions as $session)
        <section class="mt-7" aria-labelledby="{{ $session['code'] }}-heading">
            <h2 id="{{ $session['code'] }}-heading" class="text-xl font-extrabold">{{ $session['code'] }}: {{ $session['title'] }}</h2>
            <div class="{{ $card }}">
                <ul class="divide-y divide-line">
                    @foreach ($session['sources'] as $resource)
                        <li class="{{ $row }}"><x-source :resource="$resource" /></li>
                    @endforeach
                </ul>

                @if ($session['fallbacks']->isNotEmpty())
                    <h3 class="mt-2 border-t border-line pt-3 font-bold">If a page does not open</h3>
                    <ul class="divide-y divide-line">
                        @foreach ($session['fallbacks'] as $resource)
                            <li class="{{ $row }}"><x-source :resource="$resource" /></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    @endforeach

    @if ($files->isNotEmpty())
        <section class="mt-7" aria-labelledby="files-heading">
            <h2 id="files-heading" class="text-xl font-extrabold">Project files</h2>
            <div class="{{ $card }}">
                <ul class="divide-y divide-line">
                    @foreach ($files as $resource)
                        <li class="{{ $row }}"><x-source :resource="$resource" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($extras->isNotEmpty())
        <section class="mt-7" aria-labelledby="extras-heading">
            <h2 id="extras-heading" class="text-xl font-extrabold">Extra help (optional)</h2>
            <p class="mt-1 text-muted">You can complete every session without these.</p>
            <div class="{{ $card }}">
                <ul class="divide-y divide-line">
                    @foreach ($extras as $extra)
                        <li class="{{ $row }}"><x-source :resource="$extra['resource']" :prefix="$extra['code']" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-layouts.app>
