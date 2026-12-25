@php
    use App\Learning\Schedule;
    use App\Learning\StudyCalendar;

    // Only the signed-in learner's own records are read; the request names none.
    $progress = \App\Learning\ModuleProgress::for(auth()->user()->enrollments()->firstOrFail());
    $next = $progress->next();
    $overdue = $progress->overdue();

    $plannedFor = match (true) {
        ($next['planned'] ?? null) === null => '',
        $next['planned'] === $progress->today => ', planned for today',
        default => ', planned for '.StudyCalendar::label($next['planned']),
    };
@endphp

<x-layouts.app title="Home">
    <h1 class="text-3xl font-extrabold">Welcome back, {{ auth()->user()->name }}</h1>
    <p class="mt-1 text-muted">{{ StudyCalendar::longLabel($progress->today) }}</p>

    <div role="status">
        @if (session('status') === 'study-plan-saved')
            <p class="mt-4 rounded-xl border border-green-700 bg-green-50 px-4 py-3">Your study plan is saved.</p>
        @elseif (session('status') === 'study-plan-changed')
            <p class="mt-4 rounded-xl border border-green-700 bg-green-50 px-4 py-3">Your new dates are saved.</p>
        @endif
    </div>

    @if ($next)
        <section class="mt-6 flex flex-col gap-5 rounded-[28px] bg-brand p-6 text-white sm:flex-row sm:items-center sm:gap-8 sm:p-8" aria-labelledby="next-heading">
            <div class="min-w-0 flex-1">
                <p class="font-bold text-sun">Your next session{{ $plannedFor }}</p>
                <h2 id="next-heading" class="mt-2 text-[28px] font-extrabold leading-tight">{{ $next['code'] }}: {{ $next['title'] }}</h2>
                <p class="mt-3 max-w-[46ch] text-[#e6e3ff]">{{ $next['outcome'] }}</p>
                <p class="mt-1 text-[#e6e3ff]">About {{ $next['length'] }}</p>
                <a href="{{ route('session', strtolower($next['key'])) }}" class="btn mt-5 min-h-12 bg-sun px-7 text-ink">
                    Continue<span class="sr-only"> {{ $next['code'] }}</span>
                    <x-icon name="arrow" size="20" stroke="2.5" />
                </a>
            </div>
            <div class="grid size-44 flex-none place-items-center self-center rounded-full bg-[#d9d5ff]" aria-hidden="true">
                <x-nodi class="h-auto w-27" />
            </div>
        </section>
    @else
        <section class="mt-6 rounded-[20px] border border-line bg-white p-6 sm:p-8" aria-labelledby="finished-heading">
            <h2 id="finished-heading" class="text-2xl font-extrabold">Module {{ $progress->module->position }} finished</h2>
            <p class="mt-2 text-muted">You completed every session.</p>
            <a href="{{ route('learn') }}" class="btn mt-5">Open Module {{ $progress->module->position }}</a>
        </section>
    @endif

    <div class="mt-5 grid grid-cols-[repeat(auto-fit,minmax(min(100%,260px),1fr))] gap-5">
        <section class="rounded-[20px] border border-line bg-white p-6" aria-labelledby="learning-heading">
            <h2 id="learning-heading" class="font-bold text-muted">Learning</h2>
            <p class="mt-1.5 text-2xl font-extrabold">{{ $progress->done }} of {{ $progress->total }}</p>
            <x-progress-bar :done="$progress->done" :total="$progress->total" class="mt-4" />
            <p class="mt-3 text-muted">required sessions completed ({{ $progress->percent() }}%)</p>
        </section>

        <section class="rounded-[20px] border border-line bg-white p-6" aria-labelledby="schedule-heading">
            <h2 id="schedule-heading" class="font-bold text-muted">Schedule</h2>
            <p class="mt-1.5 text-2xl font-extrabold">{{ Schedule::label($progress->difference) }}</p>

            @if (! $next)
                <p class="mt-3 text-muted">No sessions are left to plan.</p>
            @else
                @if ($progress->difference < 0 && $overdue)
                    <p class="mt-3 text-muted">{{ $overdue['code'] }} was planned for {{ StudyCalendar::label($overdue['planned']) }}.</p>
                @else
                    <p class="mt-3 text-muted">
                        You study {{ $progress->studyDays }}. The last session of Module {{ $progress->module->position }} is planned for {{ StudyCalendar::label($progress->lastPlanned()) }}.
                    </p>
                @endif
                <a href="{{ route('profile') }}" class="mt-1 inline-flex min-h-11 items-center font-bold text-brand underline">Change study plan</a>
            @endif
        </section>
    </div>

    @if ($coming = $progress->comingUp())
        <section class="mt-5 rounded-[20px] border border-line bg-white px-6 pb-2.5 pt-6" aria-labelledby="coming-heading">
            <h2 id="coming-heading" class="mb-3.5 text-xl font-extrabold">Coming up</h2>
            <ul>
                @foreach ($coming as $session)
                    <li class="flex justify-between gap-4 border-t border-line py-3.5">
                        <span class="min-w-0"><strong>{{ $session['code'] }}</strong> {{ $session['title'] }}</span>
                        @if ($session['planned'])
                            <span class="flex-none text-muted">{{ StudyCalendar::label($session['planned']) }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.app>
