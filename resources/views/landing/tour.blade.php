@php
    $tools = [
        'n8n' => ['label' => 'n8n', 'title' => 'n8n workflow', 'kinds' => ['Trigger node', 'AI node', 'If node', 'Approval step']],
        'make' => ['label' => 'Make', 'title' => 'Make scenario', 'kinds' => ['Trigger module', 'AI module', 'Router', 'Approval step']],
        'zapier' => ['label' => 'Zapier', 'title' => 'Zapier Zap', 'kinds' => ['Trigger', 'AI step', 'Filter', 'Approval step']],
    ];

    $steps = [
        ['mail', 'text-brand', 'A customer email arrives'],
        ['spark', 'text-violet-600', 'AI sorts it and drafts a reply'],
        ['rule', 'text-amber-700', 'A rule checks for missing facts'],
        ['person', 'text-green-800', 'A person approves before it is sent'],
    ];

    $captions = [['An email', 'arrives', ''], ['AI', 'reads', 'it'], ['A rule', 'checks', 'it'], ['You', 'approve', 'it']];
@endphp

<section id="tour" class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]" x-data="{ tool: 'n8n', tools: @js($tools) }">
    <x-section-heading eyebrow="How it works" title="Watch one automation run" sub="Pick a tool. The idea stays the same, only the words change." />

    <div role="group" aria-label="Tool" class="mb-4 flex flex-wrap justify-center gap-2">
        @foreach ($tools as $key => $tool)
            <button type="button" class="min-h-11 cursor-pointer rounded-full px-6 font-bold"
                    @click="tool = '{{ $key }}'"
                    :class="tool === '{{ $key }}' ? 'bg-ink text-white' : 'bg-tint'"
                    :aria-pressed="(tool === '{{ $key }}').toString()"
                    aria-pressed="{{ $key === 'n8n' ? 'true' : 'false' }}">{{ $tool['label'] }}</button>
        @endforeach
    </div>

    <div class="rounded-[30px] border-6 border-ink bg-tint p-[clamp(16px,3vw,36px)]">
        <div class="relative min-h-24 text-center text-[clamp(26px,3.6vw,42px)] font-semibold leading-tight">
            @foreach ($captions as [$before, $word, $after])
                <p class="cap" style="animation-delay: {{ $loop->index * 3 }}s">{{ $before }} <span class="rounded-lg bg-sun px-2">{{ $word }}</span> {{ $after }}.</p>
            @endforeach
        </div>

        <ol class="flex items-stretch max-[820px]:flex-col">
            @foreach ($steps as [$icon, $color, $text])
                <li class="node flex flex-col gap-2 rounded-2xl bg-white p-4" style="animation-delay: {{ $loop->index * 3 }}s">
                    <x-icon :name="$icon" size="40" class="{{ $color }}" />
                    <span class="text-[13px] font-semibold text-brand" x-text="tools[tool].kinds[{{ $loop->index }}]">{{ $tools['n8n']['kinds'][$loop->index] }}</span>
                    <strong class="text-[17px] font-semibold leading-snug">{{ $text }}</strong>
                </li>
                @unless ($loop->last)
                    <li class="wire" aria-hidden="true"><i></i></li>
                @endunless
            @endforeach
        </ol>

        <p class="mt-5 text-sm text-muted"><strong class="font-semibold text-ink" x-text="tools[tool].title">n8n workflow</strong> · a drawing of the idea, not a screenshot</p>
    </div>
</section>
