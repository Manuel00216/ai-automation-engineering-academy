{{-- The study plan is not built yet; this is a calculator that runs in the browser only. --}}
@php
    $topics = [
        'Study days' => 'You will pick the days you study. Rest on Sunday if you want. Each session will get a planned date.',
        'No streaks' => 'Your schedule will say ahead, on track or behind. No streaks to lose and no countdowns.',
        'Change any time' => 'Life changes. You will be able to change your study days. Finished sessions keep their dates.',
    ];
    $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
@endphp

<section id="pace" class="bg-tint-soft"
         x-data="{
             topic: 'Study days',
             topics: @js($topics),
             days: [true, true, true, true, true, true, false],
             get plan() {
                 const count = this.days.filter(Boolean).length;

                 return count
                     ? `${count} ${count === 1 ? 'day' : 'days'} a week: about ${Math.ceil(90 / count)} weeks`
                     : 'Pick at least one study day.';
             },
         }">
    <div class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]">
        <x-section-heading eyebrow="Study plan" title="Your days, your pace" sub="Plan around your own life." />

        <div class="flex flex-wrap items-center justify-center gap-12">
            <div class="min-w-0 flex-[1_1_340px] max-[420px]:basis-full">
                <div role="group" aria-label="About the study plan" class="mb-4 flex flex-wrap gap-2">
                    @foreach (array_keys($topics) as $name)
                        <button type="button" class="min-h-11 cursor-pointer rounded-full px-5 font-semibold"
                                @click="topic = @js($name)"
                                :class="topic === @js($name) ? 'bg-ink text-white' : 'bg-white'"
                                :aria-pressed="(topic === @js($name)).toString()"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button>
                    @endforeach
                </div>
                <p class="max-w-[26em] text-[22px]" x-text="topics[topic]">{{ $topics['Study days'] }}</p>
            </div>

            <div class="flex min-w-0 flex-[0_1_320px] flex-col gap-3.5 rounded-[38px] border-6 border-ink bg-white px-4.5 py-5.5 max-[420px]:basis-full">
                <strong class="text-[22px]">Study plan</strong>
                <span class="text-sm text-muted">Tap the days you want to study.</span>
                <div class="grid grid-cols-4 gap-2">
                    @foreach ($days as $day)
                        <button type="button" class="min-h-12 cursor-pointer rounded-2xl border-2 font-semibold"
                                @click="days[{{ $loop->index }}] = ! days[{{ $loop->index }}]"
                                :class="days[{{ $loop->index }}] ? 'border-brand bg-brand text-white' : 'border-[#d5d2f5] bg-white text-muted'"
                                :aria-pressed="days[{{ $loop->index }}].toString()"
                                aria-pressed="{{ $day === 'Sun' ? 'false' : 'true' }}">{{ $day }}</button>
                    @endforeach
                </div>
                <p aria-live="polite" class="rounded-2xl bg-[#fff3c4] p-3.5 text-center font-semibold" x-text="plan">6 days a week: about 15 weeks</p>
                <span class="text-[13px] text-muted">90 sessions of about 2–3 hours. This is an estimate.</span>
            </div>
        </div>
    </div>
</section>
