<div class="flex items-start gap-8">
    <div class="min-w-0 flex-1">
        @if (! $version)
            <h1 class="text-3xl font-extrabold leading-tight">No curriculum is published yet</h1>
            <p class="mt-3 max-w-prose text-muted">There is nothing to choose for now. Come back when the lessons are open.</p>
        @else
            <p class="font-bold text-brand">Module {{ $module->position }}: {{ $module->title }}</p>
            <h1 class="mt-1 text-4xl font-extrabold leading-tight">When do you want to study?</h1>
            <p class="mt-3 max-w-prose text-muted">
                There are {{ $count }} sessions of {{ $length }}. Each study day gets one session. You can change this plan later.
            </p>

            <form wire:submit="save" class="mt-7 rounded-[20px] border border-line bg-white p-5 sm:p-7">
                <x-study-days :problem="$problem" />

                @if ($sessions)
                    <h2 class="mt-7 text-lg font-extrabold">Your sessions</h2>
                    <x-session-dates :sessions="$sessions" class="mt-2.5" />

                    <button type="submit" class="btn mt-6 min-h-12" wire:loading.attr="disabled" wire:target="save">
                        Start Module {{ $module->position }}
                    </button>
                @endif
            </form>

            <p class="mt-4 text-sm text-muted">You will study curriculum version {{ $version->number }}. If the lessons change later, yours stay the same.</p>
        @endif
    </div>

    <div class="hidden w-55 flex-none pt-24 lg:block" aria-hidden="true">
        <x-nodi class="h-auto w-full" />
    </div>
</div>
