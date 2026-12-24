{{-- Projects follow the table in docs/CURRICULUM.md. --}}
@php
    $projects = [
        ['P01', 'Product data entry', 'n8n', 'Check product rows, stop bad ones, and approve drafts.'],
        ['P02', 'Appointment booking', 'n8n', 'Check free times, confirm, remind, and handle clashes.'],
        ['P03', 'Feedback reports', 'n8n + AI', 'Sort customer feedback with AI and check how accurate it is.'],
        ['P04', 'Email support', 'n8n + AI', 'Sort emails, draft replies, and pass hard ones to a person.'],
        ['P05', 'Invoices and reminders', 'n8n + AI', 'Read invoice data and send only justified reminders.'],
        ['P06', 'Knowledge assistant', 'n8n + AI', 'Answer from approved documents, or say it does not know.'],
        ['P07', 'IT help desk', 'n8n + AI', 'Use limited tools, look things up, and escalate safely.'],
        ['P08', 'Lead follow-up', 'Make', 'Check leads, respect opt-outs, and approve each draft.'],
        ['P09', 'Request intake', 'Zapier', 'Collect requests and handle questions from approved answers.'],
        ['P10', 'Final project', 'Capstone', 'From first question to booking, follow-up and report.'],
    ];

    $tags = [
        'n8n' => 'bg-indigo-50 text-indigo-800',
        'n8n + AI' => 'bg-violet-50 text-violet-700',
        'Make' => 'bg-amber-50 text-amber-800',
        'Zapier' => 'bg-orange-50 text-orange-800',
        'Capstone' => 'bg-green-50 text-green-800',
    ];

    // "n8n" also shows the projects that add AI to it.
    $counts = collect(['all' => 'All', 'n8n' => 'n8n', 'Make' => 'Make', 'Zapier' => 'Zapier'])
        ->map(fn ($label, $key) => $key === 'all' ? count($projects) : collect($projects)->filter(fn ($project) => str_starts_with($project[2], $key))->count());
@endphp

<section id="projects" class="bg-tint-soft" x-data="{ filter: 'all', counts: @js($counts) }">
    <div class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]">
        <x-section-heading eyebrow="Projects" title="Ten projects you will build" sub="All practice data is made up. Each project is for learning." />

        <div role="group" aria-label="Filter projects by tool" class="mb-2.5 flex flex-wrap justify-center gap-2">
            @foreach (['all' => 'All', 'n8n' => 'n8n', 'Make' => 'Make', 'Zapier' => 'Zapier'] as $key => $label)
                <button type="button" class="min-h-11 cursor-pointer rounded-full border px-5 font-bold"
                        @click="filter = '{{ $key }}'"
                        :class="filter === '{{ $key }}' ? 'border-ink bg-ink text-white' : 'border-line-strong bg-white'"
                        :aria-pressed="(filter === '{{ $key }}').toString()"
                        aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>
        <p aria-live="polite" class="mb-5 text-center text-sm text-muted" x-text="`Showing ${counts[filter]} of ${counts.all} projects`">Showing {{ count($projects) }} of {{ count($projects) }} projects</p>

        <ul class="grid grid-cols-5 gap-3.5 max-[1110px]:grid-cols-3 max-[820px]:grid-cols-2">
            @foreach ($projects as [$code, $name, $tool, $text])
                <li class="lift flex min-w-0 flex-col gap-2.5 rounded-2xl border border-line bg-white px-3.5 py-4.5" x-show="filter === 'all' || '{{ $tool }}'.startsWith(filter)">
                    <span class="flex flex-wrap items-center justify-between gap-1.5">
                        <span class="text-[13px] font-extrabold text-brand">{{ $code }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $tags[$tool] }}">{{ $tool }}</span>
                    </span>
                    <h3 class="text-[17px] font-extrabold leading-snug">{{ $name }}</h3>
                    <p class="text-sm text-muted">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
