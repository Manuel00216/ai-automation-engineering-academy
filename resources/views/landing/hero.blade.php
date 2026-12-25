@php
    $stickers = [
        ['Email', 'mail', 'text-brand', 'left-0 top-[20%]', '0s'],
        ['Booking', 'calendar', 'text-amber-700', 'right-0 top-[18%]', '-1s'],
        ['Invoice', 'receipt', 'text-green-800', 'left-0 bottom-[14%]', '-2s'],
        ['Chat', 'chat', 'text-pink-700', 'right-0 bottom-[15%]', '-3s'],
    ];

    // Linked once there is a published module to show, so it never leads to an empty page.
    $hasModule = \App\Models\CurriculumVersion::latestPublished()?->findModule('M01') !== null;

    $wires = [
        ['M62 108C110 110 110 170 160 190', '#4338CA'],
        ['M338 100C290 105 290 170 240 190', '#F59E0B'],
        ['M62 304C110 304 110 250 160 240', '#16A34A'],
        ['M338 300C290 304 290 250 240 240', '#DB2777'],
    ];
@endphp

<section class="bg-gradient-to-b from-tint to-[#f8f7ff]">
    <div class="mx-auto flex max-w-[1160px] flex-wrap items-center gap-10 px-5 pb-18 pt-8">
        <div class="flex min-w-0 flex-[1_1_460px] flex-col items-start gap-5 max-[520px]:basis-full">
            <p class="flex items-center gap-2.5 rounded-full bg-[#fff3c4] px-4 py-1.5 text-sm font-bold">
                <span aria-hidden="true" class="size-2.5 flex-none rounded-full bg-amber-700"></span>In development. Lessons are not open yet.
            </p>

            <h1 class="text-[clamp(40px,5.6vw,66px)] font-extrabold leading-[1.08] tracking-tight">Learn AI automation<br><span class="text-brand">by building it.</span></h1>

            <p class="max-w-[32em] text-[19px] text-muted">Start from zero. Learn n8n, Make and Zapier step by step, build ten small projects with made-up data, and keep a portfolio you can explain.</p>

            <div class="flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('home') }}" class="btn min-h-14 px-7 text-[17px] shadow-lg shadow-brand/30">Go to Home<x-icon name="arrow" stroke="2.4" /></a>
                @else
                    <a href="{{ route('register') }}" class="btn min-h-14 px-7 text-[17px] shadow-lg shadow-brand/30">Create your account<x-icon name="arrow" stroke="2.4" /></a>
                @endauth
                <a href="#try" class="btn-quiet min-h-14 border-2 text-[17px]">Try the demo</a>
            </div>

            @if ($hasModule)
                <a href="{{ route('module', 'm01') }}" class="-my-2 inline-flex min-h-11 items-center gap-2 font-bold text-brand underline">See the sessions of Module 1<x-icon name="arrow" size="18" /></a>
            @endif

            <ul class="flex flex-wrap gap-x-5 gap-y-1.5 text-[15px] font-semibold">
                @foreach (['No payment card', 'No paid trial', 'No AI subscription'] as $promise)
                    <li class="flex items-center gap-1.5"><x-icon name="check" size="18" stroke="3" class="text-green-800" />{{ $promise }}</li>
                @endforeach
            </ul>

            <div class="mt-1.5 self-stretch border-t border-line pt-4">
                <p class="text-sm font-bold text-muted">The planned course</p>
                <dl class="mt-1 flex flex-wrap gap-x-11 gap-y-3">
                    @foreach (['sessions' => 90, 'modules' => 16, 'projects' => 10] as $unit => $count)
                        <div class="flex flex-col-reverse">
                            <dt class="text-sm text-muted">{{ $unit }}</dt>
                            <dd class="text-[32px] font-extrabold leading-tight">{{ $count }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        <div class="min-w-0 flex-[1_1_380px] max-[520px]:basis-full">
            <div class="relative mx-auto aspect-square w-full max-w-[480px]">
                <svg viewBox="0 0 400 400" aria-hidden="true" class="absolute inset-0 size-full overflow-visible">
                    <circle cx="200" cy="206" r="138" fill="#FFFFFF" />
                    <circle class="flow-orbit" cx="200" cy="200" r="176" fill="none" stroke="#C7D2FE" stroke-width="2" stroke-dasharray="3 14" stroke-linecap="round" />
                    @foreach ($wires as [$path, $color])
                        <path class="flow-dash" d="{{ $path }}" fill="none" stroke="#A5B4FC" stroke-width="3" />
                        <path class="flow-run" pathLength="100" d="{{ $path }}" fill="none" stroke="{{ $color }}" stroke-width="11" style="animation-delay: -{{ $loop->index * 0.55 }}s" />
                    @endforeach
                </svg>

                <div role="img" aria-label="Nodi, the course robot, waving" class="absolute left-[19%] top-[16%] h-[72%] w-[62%]">
                    <x-nodi class="size-full" />
                </div>

                @foreach ($stickers as [$label, $icon, $color, $position, $delay])
                    <div class="bob absolute {{ $position }} flex w-[72px] flex-col items-center gap-0.5 rounded-2xl bg-white px-1.5 py-2.5 text-[13px] font-bold shadow-lg shadow-ink/10" style="animation-delay: {{ $delay }}">
                        <x-icon :name="$icon" size="28" class="{{ $color }}" />{{ $label }}
                    </div>
                @endforeach

                <p aria-hidden="true" class="absolute inset-x-[14%] top-0 h-[46px] rounded-full border-2 border-ink bg-white text-center text-[15px] font-bold">
                    @foreach (["Hi, I'm Nodi!", 'I carry data between steps.', 'AI drafts. Rules check.', 'You approve. Then it sends.'] as $line)
                        <span @class(['say', 'say-first' => $loop->first]) style="animation-delay: {{ $loop->index * 3 }}s">{{ $line }}</span>
                    @endforeach
                </p>

                <div class="absolute inset-x-0 -bottom-[2%] flex flex-wrap justify-center gap-2">
                    @foreach (['n8n', 'Make', 'Zapier', '+ AI'] as $tool)
                        <span @class(['bob rounded-full px-3.5 py-1.5 text-sm font-bold shadow-md shadow-ink/10', 'bg-sun' => $loop->last, 'bg-white' => ! $loop->last]) style="animation-delay: -{{ $loop->index }}s">{{ $tool }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
