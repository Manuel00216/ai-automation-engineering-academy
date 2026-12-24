@props(['problem' => null])

{{-- Start date and study days. The component holding these uses ChoosesStudyDays. --}}
<div>
    <label for="start-date" class="block font-bold">Start date</label>
    <input id="start-date" type="date" wire:model.live.debounce.400ms="startDate"
           min="{{ \App\Learning\StudyCalendar::today() }}" max="{{ \App\Learning\StudyCalendar::latestStart() }}"
           @if ($problem) aria-describedby="plan-problem" @endif
           class="mt-2 block min-h-13 w-full max-w-65 rounded-[14px] border border-[#8e89bf] bg-white px-3.5">

    <fieldset class="mt-6 min-w-0" @if ($problem) aria-describedby="plan-problem" @endif>
        <legend class="mb-2 font-bold">Study days</legend>
        <div class="grid grid-cols-[repeat(auto-fit,minmax(82px,1fr))] gap-2.5">
            @foreach (\App\Learning\StudyCalendar::WEEKDAYS as $number => $name)
                <label class="flex min-h-13 cursor-pointer items-center justify-center gap-2.5 rounded-[14px] border-2 border-line-strong bg-white px-1.5 font-bold has-checked:border-brand has-checked:bg-[#e6e3ff] has-checked:text-[#312e81]">
                    <input type="checkbox" value="{{ $number }}" wire:model.live="weekdays" class="size-5.5 accent-brand">
                    <span>{{ $name }}</span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <div role="alert">
        @if ($problem)
            <p id="plan-problem" class="mt-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 font-semibold text-red-800">{{ $problem }}</p>
        @endif
    </div>
</div>
