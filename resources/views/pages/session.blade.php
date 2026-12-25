@php
    use App\Learning\StudyCalendar;

    $today = StudyCalendar::today();

    $facts = ['About '.$session['length']];

    if ($session['completed']) {
        $facts[] = 'Completed '.StudyCalendar::label($session['completed']);
    } elseif ($session['planned']) {
        $facts[] = $session['planned'] === $today ? 'Planned for today' : 'Planned '.StudyCalendar::label($session['planned']);
    }

    if ($before) {
        $facts[] = 'Best after '.$before['code'].($before['completed'] ? ', which you completed' : '');
    }
@endphp

<x-layouts.app :title="$session['code'].': '.$lesson->title" :nav="false">
    <div class="mx-auto max-w-205">
        <a href="{{ route('learn') }}" class="inline-flex min-h-11 items-center gap-2 font-bold text-brand underline">
            <x-icon name="arrow" size="18" class="rotate-180" />
            Back to Module {{ $module->position }}
        </a>

        <p class="mt-3 font-bold text-brand">Session {{ $number }} of {{ $count }}</p>
        <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl">{{ $lesson->title }}</h1>

        {{-- Never a lock: the session can be done all the same (AC-L5). --}}
        @if ($before && ! $before['completed'] && ! $completed)
            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-3 rounded-2xl border border-line-strong bg-tint px-5 py-4">
                <p class="min-w-0 flex-[1_1_260px]">{{ $before['code'] }} is recommended before this session. You can still do this one.</p>
                <a href="{{ route('session', $before['key']) }}" class="btn-quiet">Go to {{ $before['code'] }}</a>
            </div>
        @endif

        <section class="mt-5 rounded-[20px] border border-line bg-white p-5 sm:p-7" aria-label="About this session">
            <h2 class="font-bold text-muted">After this session you can</h2>
            <p class="mt-1 text-lg font-bold">{{ $lesson->outcome }}</p>

            <ul class="mt-3 flex flex-wrap gap-x-6 gap-y-1 text-muted">
                @foreach ($facts as $fact)
                    <li>{{ $fact }}</li>
                @endforeach
            </ul>

            <div class="mt-4 border-t border-line pt-4">
                <h3 class="font-bold">{{ $sources->count() === 1 ? 'Source' : 'Sources' }}</h3>
                <ul class="mt-0.5">
                    @foreach ($sources as $resource)
                        <li><x-source :resource="$resource" /></li>
                    @endforeach
                </ul>

                @if ($fallbacks->isNotEmpty())
                    <h3 class="mt-4 font-bold">If a page does not open</h3>
                    <ul class="mt-0.5">
                        @foreach ($fallbacks as $resource)
                            <li><x-source :resource="$resource" /></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <div x-data="stoppingPlace(@js($placeKey))">
            {{-- Offered only after the learner has read past the first part (ADR-035). --}}
            <div x-cloak x-show="offer" class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-3 rounded-2xl bg-[#fff3c4] px-5 py-4">
                <p class="min-w-0 flex-[1_1_220px]">You stopped at <strong x-text="offer"></strong>.</p>
                <button type="button" class="btn-quiet" @click="goBack()">Continue there</button>
            </div>

            <nav aria-label="In this session" class="mt-5">
                <ul class="flex flex-wrap gap-2">
                    @foreach ($sections as $section)
                        <li><a href="#{{ $section['id'] }}" class="btn-quiet">{{ $section['name'] }}</a></li>
                    @endforeach
                    <li><a href="#finish" class="btn-quiet">Finish</a></li>
                </ul>
            </nav>

            @foreach ($sections as $section)
                <section id="{{ $section['id'] }}" data-part="{{ $section['name'] }}" class="mt-8 flex scroll-mt-4 gap-4" aria-labelledby="{{ $section['id'] }}-heading">
                    <div class="hidden w-11 flex-none flex-col items-center sm:flex" aria-hidden="true">
                        <span class="grid size-11 flex-none place-items-center rounded-[15px] border-4 border-line-strong bg-white font-extrabold text-muted">{{ $loop->iteration }}</span>
                        <span class="w-1 flex-1 bg-line-strong"></span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 id="{{ $section['id'] }}-heading" tabindex="-1" class="text-2xl font-extrabold sm:leading-11">{{ $section['name'] }}</h2>
                        <div class="lesson mt-3 max-w-[68ch]">{!! $section['html'] !!}</div>
                    </div>
                </section>
            @endforeach

            @if ($extras->isNotEmpty())
                <section class="mt-8 rounded-[20px] border border-line bg-white p-5 sm:p-6" aria-labelledby="extra-heading">
                    <h2 id="extra-heading" class="text-xl font-extrabold">Extra help</h2>
                    <p class="mt-1 text-muted">Optional. You can complete this session without it.</p>
                    <ul class="mt-1.5">
                        @foreach ($extras as $resource)
                            <li><x-source :resource="$resource" /></li>
                        @endforeach
                    </ul>
                </section>
            @endif

            <div id="finish" data-part="Finish" class="mt-8 scroll-mt-4">
                <h2 id="finish-part-heading" tabindex="-1" class="sr-only">Finish</h2>
                <livewire:lessons.complete-session :lesson-id="$lesson->id" />
            </div>
        </div>
    </div>
</x-layouts.app>
