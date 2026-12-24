{{-- Stages follow the module table in docs/CURRICULUM.md. --}}
@php
    $stages = [
        ['1–21', 'Foundations', ['Business processes', 'APIs, webhooks and data', 'Workflow logic'], 'Projects P01, P02', 'border-t-brand', 'bg-indigo-50 text-brand', 'bg-brand'],
        ['22–60', 'AI with n8n', ['Prompts and clear output', 'Approvals and assistants', 'Errors, safety, backups'], 'Projects P03 to P07', 'border-t-violet-700', 'bg-violet-50 text-violet-700', 'bg-violet-700'],
        ['61–75', 'Make', ['Scenarios and mapping', 'Routers and filters', 'AI drafts with approval'], 'Project P08', 'border-t-amber-700', 'bg-amber-50 text-amber-800', 'bg-amber-700'],
        ['76–90', 'Zapier and final project', ['Triggers and actions', 'Testing and recovery', 'Portfolio and demo'], 'Projects P09, P10', 'border-t-green-800', 'bg-green-50 text-green-800', 'bg-green-800'],
    ];
@endphp

<section id="roadmap" class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]">
    <x-section-heading eyebrow="Roadmap" title="Four stages, one clear path" sub="90 planned sessions of about 2–3 hours each, on the days you pick." />

    <ol class="grid grid-cols-[repeat(auto-fit,minmax(240px,1fr))] gap-4">
        @foreach ($stages as [$sessions, $title, $topics, $projects, $edge, $chip, $dot])
            <li class="lift flex flex-col gap-3 rounded-2xl border border-t-5 border-line bg-white p-6 {{ $edge }}">
                <span class="flex items-center gap-2.5">
                    <span class="flex size-8 items-center justify-center rounded-full font-extrabold {{ $chip }}">{{ $loop->iteration }}</span>
                    <span class="text-[13px] font-bold text-muted">Sessions {{ $sessions }}</span>
                </span>
                <h3 class="text-xl font-extrabold leading-snug">{{ $title }}</h3>
                <ul class="space-y-1.5 text-[15px] text-muted">
                    @foreach ($topics as $topic)
                        <li class="flex items-baseline gap-2"><span aria-hidden="true" class="size-1.5 flex-none -translate-y-0.5 rounded-full {{ $dot }}"></span>{{ $topic }}</li>
                    @endforeach
                </ul>
                <span class="mt-auto self-start rounded-full px-3 py-1 text-[13px] font-bold {{ $chip }}">{{ $projects }}</span>
            </li>
        @endforeach
    </ol>
</section>
