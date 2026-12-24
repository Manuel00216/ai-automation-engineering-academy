{{-- Drawings of screens that are planned (docs/UX.md), not screenshots of built ones. --}}
@php
    $frame = 'flex h-85 flex-col gap-2 overflow-hidden rounded-[34px] border-6 border-ink px-3 py-4 text-[13px]';
    $figure = 'lift flex-[1_0_200px] snap-start rounded-[34px]';
    $caption = 'block text-lg font-semibold text-brand';
@endphp

<section id="inside" class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]">
    <x-section-heading eyebrow="Inside the course" title="What learning looks like" sub="Drawings of the planned screens." />
    <p class="-mt-4 mb-3.5 hidden text-center text-sm text-muted max-[1110px]:block">Swipe or scroll sideways to see all five.</p>

    <div tabindex="0" role="region" aria-label="Planned screens" class="flex snap-x snap-mandatory gap-4 overflow-x-auto px-0.5 pb-3.5 pt-1.5">
        <figure class="{{ $figure }}">
            <div class="{{ $frame }} bg-tint">
                <strong class="text-lg">Your path</strong>
                <span aria-hidden="true" class="h-2 flex-none rounded-full bg-white"><span class="block h-2 w-2/5 rounded-full bg-brand"></span></span>
                @foreach ([['Session 1', 'Completed', 'text-green-800'], ['Session 2', 'Completed', 'text-green-800'], ['Session 3', 'Next', 'text-brand'], ['Session 4', 'Not started', 'text-muted']] as [$session, $state, $color])
                    <span @class(['rounded-xl bg-white px-2.5 py-1', 'border-3 border-brand' => $state === 'Next'])>{{ $session }}<b class="block {{ $color }}">{{ $state }}</b></span>
                @endforeach
            </div>
            <figcaption class="pt-3"><strong class="{{ $caption }}">See your next step.</strong><span class="text-[15px] text-muted">One clear session at a time.</span></figcaption>
        </figure>

        <figure class="{{ $figure }}">
            <div class="{{ $frame }} bg-white">
                <strong class="text-lg">Lesson</strong>
                <span class="self-start rounded-full bg-indigo-50 px-2.5 py-0.5 font-semibold text-indigo-800">Triggers and data</span>
                <span>A trigger is the event that starts a workflow.</span>
                <span>A record is one item with named fields.</span>
                <span class="mt-auto rounded-xl bg-tint px-2.5 py-2"><b class="block">Free source</b>n8n documentation</span>
                <span class="rounded-xl bg-tint px-2.5 py-2"><b class="block">Backup</b>The lesson itself</span>
            </div>
            <figcaption class="pt-3"><strong class="{{ $caption }}">Read a little.</strong><span class="text-[15px] text-muted">A short lesson with a free source and a backup.</span></figcaption>
        </figure>

        <figure class="{{ $figure }}">
            <div class="{{ $frame }} bg-tint">
                <strong class="text-lg">Practice</strong>
                @foreach (['Add a trigger', 'Set the fields', 'Check the row'] as $task)
                    <span class="flex items-center gap-2 rounded-xl bg-white p-2.5"><x-icon name="check" size="16" stroke="3" class="text-green-800" />{{ $task }}</span>
                @endforeach
                <span class="mt-auto rounded-full bg-brand p-2.5 text-center font-semibold text-white">Mark complete</span>
            </div>
            <figcaption class="pt-3"><strong class="{{ $caption }}">Then build it.</strong><span class="text-[15px] text-muted">Guided steps first, then try alone.</span></figcaption>
        </figure>

        <figure class="{{ $figure }}">
            <div class="{{ $frame }} bg-white">
                <strong class="text-lg">Test</strong>
                <span class="rounded-xl border-2 border-green-300 bg-green-50 p-2.5"><b class="block">Good input</b>Matches what was expected</span>
                <span class="rounded-xl border-2 border-amber-300 bg-amber-50 p-2.5"><b class="block">Bad input</b>Does not match yet</span>
                <span class="self-start rounded-full bg-amber-800 px-2.5 py-0.5 font-semibold text-white">Needs revision</span>
                <span class="text-muted">Fix it and send it again.</span>
            </div>
            <figcaption class="pt-3"><strong class="{{ $caption }}">Break it on purpose.</strong><span class="text-[15px] text-muted">Test good input and bad input.</span></figcaption>
        </figure>

        <figure class="{{ $figure }}">
            <div class="{{ $frame }} bg-tint">
                <strong class="text-lg">Portfolio</strong>
                @foreach (['P01' => 'Product data entry', 'P02' => 'Appointment booking', 'P03' => 'Feedback reports', 'P04' => 'Email support'] as $code => $name)
                    <span class="rounded-xl bg-white p-2.5"><b class="text-brand">{{ $code }}</b> {{ $name }}</span>
                @endforeach
                <span class="text-muted">and six more</span>
            </div>
            <figcaption class="pt-3"><strong class="{{ $caption }}">Keep the proof.</strong><span class="text-[15px] text-muted">Ten projects you can explain.</span></figcaption>
        </figure>
    </div>
</section>
