{{-- A demo that runs only in the browser (resources/js/app.js). It calls no AI and stores nothing. --}}
<section id="try" class="bg-tint-soft" x-data="workflowDemo">
    <div class="mx-auto max-w-[1160px] px-5 py-[clamp(56px,7vw,96px)]">
        <x-section-heading eyebrow="Try it" title="Now you run it" sub="Pick a product row and run the workflow. Rules like these will be part of your first module." />

        <div class="flex flex-wrap items-start gap-7">
            <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-3">
                <p class="text-xl font-semibold">1. Pick a row</p>
                <template x-for="(item, index) in rows" :key="index">
                    <button type="button" class="flex min-h-16 cursor-pointer flex-col rounded-2xl border-3 bg-white px-4 py-2.5 text-left"
                            :class="row === index ? 'border-brand' : 'border-white'"
                            :aria-pressed="(row === index).toString()"
                            @click="pick(index)">
                        <strong class="font-semibold" x-text="item.name"></strong>
                        <span class="text-sm text-muted" x-text="detail(item)"></span>
                    </button>
                </template>

                <p class="mt-2 text-xl font-semibold">2. Run it</p>
                <button type="button" class="btn min-h-14 text-lg" @click="run">Run workflow</button>
                <button type="button" class="btn-quiet border-2" x-cloak x-show="ran" @click="reset">Start again</button>
                <p class="text-sm text-muted">A demo on this page only. No AI is called and nothing is sent.</p>
                <noscript><p class="text-sm font-semibold">Turn on JavaScript to run the demo.</p></noscript>
            </div>

            <div class="flex min-w-0 flex-[2_1_420px] flex-col rounded-[30px] border-6 border-ink bg-white bg-[radial-gradient(#d5d2f5_1.2px,transparent_1.2px)] bg-[length:22px_22px] p-5">
                <template x-for="(step, index) in steps" :key="index">
                    <div class="flex flex-col">
                        <span aria-hidden="true" class="ml-9 h-4.5 w-1 bg-indigo-300" x-show="index > 0"></span>
                        <div class="flex flex-wrap items-center justify-between gap-2.5 rounded-2xl border-3 px-4 py-3.5"
                             :class="[looks[step.look], ran && ! approved ? (runs % 2 ? 'pop-a' : 'pop-b') : '']"
                             :style="'animation-delay: ' + index * 0.5 + 's'">
                            <span>
                                <strong class="block font-semibold" x-text="step.title"></strong>
                                <span class="block text-sm text-muted" x-text="step.text"></span>
                            </span>
                            <button type="button" class="min-h-11 cursor-pointer rounded-full bg-green-800 px-5 font-semibold text-white"
                                    x-show="index === 3 && waiting" @click="approve">Approve draft</button>
                        </div>
                    </div>
                </template>
                <p aria-live="polite" class="mt-4 rounded-3xl bg-ink px-4 py-3 text-center font-medium text-white" x-text="result">Pick a row, then press Run workflow.</p>
            </div>
        </div>
    </div>
</section>
