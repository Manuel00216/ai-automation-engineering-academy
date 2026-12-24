@php
    $answers = [
        'Money' => 'The required work needs no payment card, paid trial or AI subscription.',
        'Certificate' => 'There is no certificate. You get work you can show and explain.',
        'Jobs' => 'No job, client or income is promised.',
        'Practice data' => 'All practice data is made up. You never need real customer data.',
        'AI mistakes' => 'AI can be wrong. So rules and people check what matters.',
        'The tools' => 'Free plans and their limits can change. Each lesson will have a backup.',
    ];
@endphp

<section class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]" x-data="{ topic: 'Money', answers: @js($answers) }">
    <x-section-heading eyebrow="Before you join" title="Straight answers" sub="Tap a topic and Nodi will answer." />

    <div class="mx-auto flex max-w-[860px] flex-wrap items-center gap-6 rounded-3xl bg-[#e8f8ee] p-[clamp(18px,3vw,32px)]">
        <div class="mx-auto w-29 flex-none"><x-nodi glasses class="h-auto w-full" /></div>

        <div class="flex min-w-0 flex-[1_1_320px] flex-col gap-3.5 max-[480px]:basis-full">
            <p aria-live="polite" class="min-h-[3.2em] rounded-2xl bg-white px-5 py-4 text-lg font-semibold" x-text="answers[topic]">{{ $answers['Money'] }}</p>
            <div role="group" aria-label="Questions for Nodi" class="flex flex-wrap gap-2">
                @foreach (array_keys($answers) as $name)
                    <button type="button" class="min-h-11 cursor-pointer rounded-full px-4.5 font-bold"
                            @click="topic = @js($name)"
                            :class="topic === @js($name) ? 'bg-green-900 text-white' : 'bg-white text-green-900'"
                            :aria-pressed="(topic === @js($name)).toString()"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button>
                @endforeach
            </div>
        </div>
    </div>
</section>
