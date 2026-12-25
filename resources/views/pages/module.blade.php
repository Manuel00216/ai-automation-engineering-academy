@php
    use App\Learning\Sessions;

    $name = 'Module '.$module->position;
    $numbers = $lessons->pluck('id')->flip();
@endphp

{{-- For anyone: what the module covers, never a lesson or a link to one (ADR-020, ADR-035). --}}
<x-layouts.app :title="$name.': '.$module->title" :wide="true">
    <div class="bg-brand text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10 md:flex-row md:items-center md:gap-8 md:py-12">
            <div class="min-w-0 flex-1">
                <p class="font-bold text-sun">{{ $name }}</p>
                <h1 class="mt-1 text-4xl font-extrabold leading-tight">{{ $module->title }}</h1>
                @if ($module->key === 'M01')
                    <p class="mt-4 max-w-[52ch] text-lg text-[#e6e3ff]">Learn to explain a business process, decide what is safe to automate, and build a small n8n workflow on your own computer.</p>
                @endif

                <a href="{{ route($enrolled ? 'home' : (auth()->check() ? 'enroll' : 'register')) }}" class="btn mt-7 min-h-12 bg-sun! px-6 text-ink!">
                    {{ $enrolled ? 'Go to Home' : 'Start '.$name }}
                    <x-icon name="arrow" stroke="2.4" />
                </a>
                @guest
                    <p class="mt-3.5 text-[#e6e3ff]">You need a free account to open the full lessons.</p>
                @endguest
            </div>

            <div class="grid size-52 flex-none place-items-center self-center rounded-full bg-[#d9d5ff] md:size-64" aria-hidden="true">
                <div class="w-32 md:w-40"><x-nodi class="h-auto w-full" /></div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-4 py-12">
        <h2 class="text-3xl font-extrabold">{{ $lessons->count() }} sessions</h2>
        <p class="mt-1.5 text-muted">Each session takes {{ Sessions::length($lessons->min('minutes_min'), $lessons->max('minutes_max')) }}. The order is recommended, not locked.</p>

        <ol class="mt-6 flex flex-col gap-3">
            @foreach ($lessons as $lesson)
                <li class="flex items-start gap-4 rounded-[20px] border border-line bg-white p-5 sm:gap-5 sm:px-6">
                    <span class="grid size-12 flex-none place-items-center rounded-2xl bg-[#e6e3ff] text-lg font-extrabold text-[#312e81]" aria-hidden="true">{{ $loop->iteration }}</span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-[19px] font-extrabold leading-snug">{{ $lesson->title }}</h3>
                        <p class="mt-1 text-muted">{{ $lesson->outcome }}</p>

                        <p class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1 text-[15px] text-muted">
                            <span class="inline-flex items-center gap-1.5"><x-icon name="clock" size="18" />{{ Sessions::length($lesson->minutes_min, $lesson->minutes_max) }}</span>
                            @if ($lesson->recommendedLesson && $numbers->has($lesson->recommended_lesson_id))
                                <span>Best after session {{ $numbers[$lesson->recommended_lesson_id] + 1 }}</span>
                            @endif
                        </p>

                        {{-- Names and cost only: the links are in the lesson and in Resources. --}}
                        <ul class="mt-2 flex flex-col gap-1.5 text-[15px]" aria-label="Sources">
                            @foreach ($lesson->resources->where('role', 'primary') as $resource)
                                <li class="flex items-start gap-1.5">
                                    <x-icon name="book" size="18" class="mt-0.5 text-muted" />
                                    <span class="min-w-0">
                                        <span class="mr-1">{{ $resource->title }}</span>
                                        <span class="inline-block rounded-full bg-green-100 px-2.5 text-sm font-bold text-green-800">{{ $resource->access_label }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </li>
            @endforeach
        </ol>

        @if ($project)
            <section class="mt-10 rounded-3xl bg-[#fff3c4] p-6 sm:p-7" aria-labelledby="project-heading">
                <h2 id="project-heading" class="text-2xl font-extrabold">The project you start here</h2>
                <p class="mt-2 font-bold">{{ $project->key }}: {{ $project->title }} ({{ strtolower($project->scope) }})</p>
                @if ($module->key === 'M01')
                    <p class="mt-2 max-w-[64ch]">A small shop gets product rows from a supplier. Some rows have a blank SKU or a wrong price. Your workflow finds them before anyone writes a listing. All shop data is made up.</p>
                @endif
                <h3 class="mt-4 font-bold">What your work should show</h3>
                <ul class="mt-1 list-disc pl-6">
                    @foreach ($project->criteria as $criterion)
                        <li>{{ $criterion->name }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts.app>
