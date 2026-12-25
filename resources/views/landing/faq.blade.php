@php
    $questions = [
        'Do I need to know how to code?' => 'No. It starts with business steps and data. APIs are taught when you need them.',
        'Which accounts do I need?' => 'n8n runs on your own computer. Later you make free accounts for Make and Zapier.',
        'How long does it take?' => 'About 15 weeks at six sessions a week, or 30 weeks at three. These estimates are not tested yet.',
        'What if my work is not right?' => 'Fix it and try again. The checks are there to help you learn.',
        'Are the lessons ready?' => $hasModule ? 'Module 1 is ready. The other modules are still being written.' : 'Not yet. Module 1 is being built first.',
    ];
@endphp

<section id="faq" class="mx-auto max-w-[760px] px-5 pb-[clamp(56px,7vw,96px)]">
    <x-section-heading eyebrow="FAQ" title="Common questions" />

    <div class="flex flex-col gap-2.5">
        @foreach ($questions as $question => $answer)
            <details class="group rounded-2xl border border-line bg-white px-5">
                <summary class="flex min-h-15 cursor-pointer list-none items-center justify-between gap-3 text-[17px] font-bold [&::-webkit-details-marker]:hidden">
                    {{ $question }}
                    <x-icon name="chevron" stroke="2.6" class="text-brand group-open:rotate-180" />
                </summary>
                <p class="mb-4.5 text-muted">{{ $answer }}</p>
            </details>
        @endforeach
    </div>
</section>
