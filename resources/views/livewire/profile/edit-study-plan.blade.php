{{-- Opening and closing the form replaces the button that had the focus. Without this the next Tab
     would skip the form. --}}
<div x-data x-init="$watch('$wire.editing', (editing) => $nextTick(() => $root.querySelector(editing ? '#start-date' : '#change-plan')?.focus()))">
    @if (! $plan)
        <p class="mt-2 text-muted">You have not chosen study days yet.</p>
        <a href="{{ route('enroll') }}" class="btn mt-4">Choose study days</a>
    @else
        <p class="mt-1.5 text-muted">{{ $days }}. Started {{ $starts }}.</p>

        @unless ($editing)
            <x-session-dates :sessions="$current" class="mt-4" />

            @if ($finished)
                <p class="mt-5">You have completed every session, so there are no new dates to set.</p>
            @else
                <button type="button" id="change-plan" class="btn-quiet mt-5" wire:click="edit">Change study plan</button>
            @endif
        @else
            <form wire:submit="save" class="mt-5">
                <p class="mb-5 max-w-prose text-muted">Only sessions you have not completed get new dates. Completed sessions keep theirs.</p>

                <x-study-days :problem="$problem" />

                @if ($same)
                    <p class="mt-5">This is your plan now. Change the start date or a study day to see new dates.</p>
                @elseif ($new)
                    <h3 class="mt-7 text-lg font-extrabold">New dates</h3>
                    <x-session-dates :sessions="$new" class="mt-2.5" />
                @endif

                <div class="mt-6 flex flex-wrap gap-3">
                    @if ($new)
                        <button type="submit" class="btn">Save new dates</button>
                    @endif
                    <button type="button" class="btn-quiet" wire:click="cancel">Cancel</button>
                </div>
            </form>
        @endunless
    @endif

    <x-save-trouble />
</div>
