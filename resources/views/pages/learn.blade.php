@php
    use App\Learning\ModuleProgress;
    use App\Learning\Schedule;
    use App\Learning\StudyCalendar;

    // Only the signed-in learner's own records are read; the request names none.
    $progress = ModuleProgress::for(auth()->user()->enrollments()->firstOrFail());
    $sessions = $progress->sessions;
@endphp

<x-layouts.app title="Learn">
    <p class="font-bold text-brand">Module {{ $progress->module->position }}</p>
    <h1 class="text-3xl font-extrabold leading-tight">{{ $progress->module->title }}</h1>

    <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-3">
        <x-progress-bar :done="$progress->done" :total="$progress->total" class="max-w-105 flex-[1_1_260px]" />
        <p>{{ $progress->done }} of {{ $progress->total }} required sessions completed ({{ $progress->percent() }}%). <strong>{{ Schedule::label($progress->difference) }}.</strong></p>
    </div>
    {{-- One ordered list with state words, drawn as a path (AC-X3, ADR-035). --}}
    <ol class="mt-7">
        @foreach ($sessions as $session)
            @php
                $completed = $session['state'] === ModuleProgress::COMPLETED;
                $next = $session['state'] === ModuleProgress::NEXT;
                $leadsToNext = $completed && ($sessions[$loop->index + 1]['state'] ?? null) === ModuleProgress::NEXT;

                $facts = [];

                if ($session['planned']) {
                    $facts[] = ! $completed && $session['planned'] === $progress->today
                        ? 'Planned for today, '.StudyCalendar::label($session['planned']).'.'
                        : 'Planned '.StudyCalendar::label($session['planned']).'.';
                }

                if ($session['completed']) {
                    $facts[] = 'Completed '.StudyCalendar::label($session['completed']).'.';
                }

                $facts[] = 'About '.$session['length'].'.';
            @endphp

            <li class="flex gap-3 sm:gap-5">
                <div class="flex w-11 flex-none flex-col items-center sm:w-15" aria-hidden="true">
                    <span @class([
                        'grid size-11 flex-none place-items-center rounded-[15px] border-4 font-extrabold sm:size-15 sm:rounded-[20px] sm:text-xl',
                        'border-brand bg-brand text-white' => $completed,
                        'border-ink bg-sun text-ink' => $next,
                        'border-line-strong bg-white text-muted' => ! $completed && ! $next,
                    ])>
                        @if ($completed)
                            <x-icon name="check" size="26" stroke="3" />
                        @else
                            {{ $loop->iteration }}
                        @endif
                    </span>
                    @unless ($loop->last)
                        <span @class(['relative min-h-7 w-1 flex-1', 'bg-brand' => $completed, 'bg-line-strong' => ! $completed])>
                            @if ($leadsToNext)
                                <i class="path-dot absolute -left-1 top-0 size-3 rounded-full bg-[#f59e0b]"></i>
                            @endif
                        </span>
                    @endunless
                </div>

                <div @class([
                    'mb-5 flex min-w-0 flex-1 items-center gap-6 rounded-[20px] bg-white',
                    'border-2 border-brand p-5 sm:p-6' => $next,
                    'border border-line px-5 py-4 sm:px-6' => ! $next,
                ])>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                            <span class="font-bold text-muted">{{ $session['code'] }}</span>
                            <span @class([
                                'inline-flex min-h-7 items-center whitespace-nowrap rounded-full px-3 text-sm font-bold',
                                'bg-green-100 text-green-800' => $completed,
                                'bg-sun text-ink' => $next,
                                'bg-[#efedfa] text-muted' => ! $completed && ! $next,
                            ])>{{ $completed ? 'Completed' : ($next ? 'Next' : 'Not started') }}</span>
                        </div>
                        <h2 @class(['mt-1.5 font-extrabold leading-snug', 'text-2xl' => $next, 'text-[19px]' => ! $next])>{{ $session['title'] }}</h2>
                        <p class="mt-1 text-muted">{{ implode(' ', $facts) }}</p>

                        @php($url = route('session', strtolower($session['key'])))

                        @if ($next)
                            <a href="{{ $url }}" class="btn mt-3">Continue<span class="sr-only"> {{ $session['code'] }}</span></a>
                        @else
                            <a href="{{ $url }}" class="inline-flex min-h-11 items-center font-bold text-brand underline">
                                @if ($completed)
                                    Read<span class="sr-only"> {{ $session['code'] }}</span>&nbsp;again
                                @else
                                    Open<span class="sr-only"> {{ $session['code'] }}</span>
                                @endif
                            </a>
                        @endif
                    </div>

                    @if ($next)
                        <div class="hidden w-30 flex-none md:block" aria-hidden="true">
                            <x-nodi class="h-auto w-full" />
                        </div>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</x-layouts.app>
