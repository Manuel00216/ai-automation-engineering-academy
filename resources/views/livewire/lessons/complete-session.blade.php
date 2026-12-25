@php
    use App\Actions\Learning\CompleteActivity;
    use App\Learning\Sessions;
    use App\Learning\StudyCalendar;
    use App\Models\Activity;
    use App\Models\ActivityCompletion;

    $setup = $activity->kind === Activity::SETUP_CHOICE;
    $key = "{$learner}:{$lesson->key}";

    // A red border and a description for a field the last save refused.
    $fieldId = ['runChoice' => 'run-local', 'runNote' => 'run-note', 'ticked' => 'tick-0', 'answer' => 'answer'];
@endphp

{{-- The draft and the messages about a failed save live in the browser (resources/js/session.js). --}}
<div x-data="finishBox(@js([
    'draftKey' => "academy:draft:{$key}",
    'signedOutKey' => "academy:signed-out:{$learner}",
    'signInPath' => route('login', absolute: false),
]))">
    <p class="sr-only" role="status">{{ $result === 'saved' ? 'Saved. The session is completed.' : '' }}</p>

    @if ($completion)
        <section wire:key="saved" x-init="saved(@js($result !== ''))" class="rounded-[20px] border-2 border-brand bg-white p-5 sm:p-7" aria-labelledby="finish-heading">
            <h2 id="finish-heading" x-ref="savedHeading" tabindex="-1" class="text-2xl font-extrabold">
                {{ $result === 'already' ? 'Already completed on' : 'Completed on' }} {{ StudyCalendar::label($completion->completedOn()) }}
            </h2>
            <p class="mt-1 text-muted">{{ $completion->label() }}. That is {{ $done }} of {{ $total }} sessions.</p>

            @if ($completion->run_note !== null)
                <h3 class="mt-5 font-bold">{{ $completion->run_choice === ActivityCompletion::PAPER_FALLBACK ? 'What failed' : 'Your run' }}</h3>
                <p class="mt-1.5 whitespace-pre-wrap rounded-[14px] bg-tint-soft px-4 py-3 [overflow-wrap:anywhere]">{{ $completion->run_note }}</p>
            @endif

            <h3 class="mt-5 font-bold">Your answer</h3>
            <p class="mt-1 text-muted">{{ $lesson->review_prompt }}</p>
            <p class="mt-1.5 whitespace-pre-wrap rounded-[14px] bg-tint-soft px-4 py-3 [overflow-wrap:anywhere]">{{ $completion->review_answer }}</p>

            <div class="mt-6 flex flex-wrap gap-3">
                @if ($next)
                    <a href="{{ route('session', strtolower($next->key)) }}" class="btn">Go to {{ Sessions::code($next) }}</a>
                @else
                    <a href="{{ route('learn') }}" class="btn">Open Module {{ $lesson->module->position }}</a>
                @endif
                <a href="{{ route('home') }}" class="btn-quiet">Finish for today</a>
            </div>
        </section>
    @else
        <form wire:key="form" wire:submit="complete" x-init="restore()" @input="keep()" @change="keep()" novalidate
              class="rounded-[20px] border-2 border-brand bg-white p-5 sm:p-7" aria-labelledby="finish-heading">
            <div class="flex items-center gap-5">
                <div class="min-w-0 flex-1">
                    <h2 id="finish-heading" class="text-2xl font-extrabold">Complete this session</h2>
                    <p class="mt-1 text-muted">Tick what you did. The site does not check these for you.</p>
                </div>
                <div class="hidden w-20 flex-none sm:block" aria-hidden="true">
                    <x-nodi class="h-auto w-full" />
                </div>
            </div>

            @if ($setup)
                <fieldset class="mt-6" @error('runChoice') aria-describedby="run-choice-error" @enderror>
                    <legend class="font-bold">How did the session go?</legend>
                    <div class="mt-2 grid gap-2.5">
                        @foreach (['local' => [ActivityCompletion::LOCAL_RUN, 'I ran n8n on my computer'], 'paper' => [ActivityCompletion::PAPER_FALLBACK, 'I could not run n8n']] as $name => [$value, $label])
                            <label @class(['flex min-h-13 cursor-pointer items-center gap-3 rounded-[14px] border px-4 py-2.5 has-checked:border-brand has-checked:bg-tint-soft', 'border-red-700' => $errors->has('runChoice'), 'border-line-strong' => ! $errors->has('runChoice')])>
                                <input type="radio" id="run-{{ $name }}" name="runChoice" value="{{ $value }}" wire:model="runChoice" autocomplete="off" class="size-6 flex-none accent-brand">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('runChoice')
                        <p id="run-choice-error" x-show="! trouble" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="mt-5">
                    <label for="run-note" class="block font-bold"
                           x-text="{ {{ ActivityCompletion::LOCAL_RUN }}: 'Describe your run in a few words', {{ ActivityCompletion::PAPER_FALLBACK }}: 'What failed?' }[$wire.runChoice] || 'A short note: your run, or what failed'">A short note: your run, or what failed</label>
                    <p id="run-note-hint" class="text-sm text-muted">Up to {{ number_format(CompleteActivity::NOTE_LENGTH) }} characters. Both answers complete the session, and the page says which one you chose.</p>
                    <textarea id="run-note" wire:model="runNote" rows="3" maxlength="{{ CompleteActivity::NOTE_LENGTH }}" autocomplete="off"
                              @error('runNote') aria-invalid="true" aria-describedby="run-note-error run-note-hint" @else aria-describedby="run-note-hint" @enderror
                              @class(['mt-1.5 block w-full rounded-[14px] border bg-white px-3.5 py-2.5', 'border-red-700' => $errors->has('runNote'), 'border-[#8e89bf]' => ! $errors->has('runNote')])></textarea>
                    @error('runNote')
                        <p id="run-note-error" x-show="! trouble" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <fieldset class="mt-6" @error('ticked') aria-describedby="ticked-error" @enderror>
                <legend class="sr-only">Confirm what you did (the LMS does not check these)</legend>
                <div class="grid gap-2.5">
                    @foreach ($activity->checklist as $item)
                        <label @class(['flex min-h-13 cursor-pointer items-center gap-3 rounded-[14px] border px-4 py-2.5 has-checked:border-brand has-checked:bg-tint-soft', 'border-red-700' => $errors->has('ticked'), 'border-line-strong' => ! $errors->has('ticked')])>
                            <input type="checkbox" id="tick-{{ $loop->index }}" value="{{ $item['key'] }}" wire:model="ticked" autocomplete="off" class="size-6 flex-none accent-brand">
                            <span>{{ $item['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('ticked')
                    <p id="ticked-error" x-show="! trouble" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </fieldset>

            <div class="mt-6">
                <label for="answer" class="block font-bold">{{ $lesson->review_prompt }}</label>
                <p id="answer-hint" class="text-sm text-muted">Up to {{ number_format(CompleteActivity::ANSWER_LENGTH) }} characters. Do not enter credentials or real customer data.</p>
                <textarea id="answer" wire:model="answer" rows="4" maxlength="{{ CompleteActivity::ANSWER_LENGTH }}" autocomplete="off"
                          @error('answer') aria-invalid="true" aria-describedby="answer-error answer-hint" @else aria-describedby="answer-hint" @enderror
                          @class(['mt-1.5 block w-full rounded-[14px] border bg-white px-3.5 py-2.5', 'border-red-700' => $errors->has('answer'), 'border-[#8e89bf]' => ! $errors->has('answer')])></textarea>
                @error('answer')
                    <p id="answer-error" x-show="! trouble" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <p role="status" class="mt-2 text-sm text-muted">
                <span x-cloak x-show="draft === 'kept'">Draft kept on this device</span>
                <span x-cloak x-show="draft === 'failed'">This browser cannot keep a draft. Copy your answer before you leave this page.</span>
            </p>

            {{-- The list of what is missing (AC-X4). The box stays, so that new words in it are read out. --}}
            <div role="alert">
                @if ($errors->any())
                    <div x-show="! trouble" class="mt-4 rounded-[14px] border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                        <p class="font-bold">Not saved yet.</p>
                        <ul class="mt-1">
                            @foreach ($fieldId as $field => $id)
                                @error($field)
                                    <li><a href="#{{ $id }}" class="inline-flex min-h-11 items-center underline">{{ $message }}</a></li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- A save that never got an answer: the sign-in ended, the internet dropped, or the server failed. --}}
            <div role="alert">
                <div x-cloak x-show="trouble" class="mt-4 rounded-[14px] border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                    <p class="font-bold">Not saved. Your text is still here.</p>
                    <p x-show="trouble === 'offline'">Check your internet connection, then try again.</p>
                    <p x-show="trouble === 'failed'">Something went wrong. Try again.</p>
                    <p x-show="trouble === 'signed-out'">Your sign-in has ended. Sign in again, then save.</p>
                    <div class="mt-2 flex flex-wrap gap-3">
                        <button type="button" class="btn" x-show="trouble === 'signed-out'" @click="signIn()">Sign in again</button>
                        <button type="button" class="btn-quiet" @click="$wire.complete().catch(() => {})">Try again</button>
                    </div>
                </div>
            </div>

            {{-- wire:submit disables the button while saving. wire:loading.attr here too would leave it
                 disabled after a save that fails. --}}
            <button type="submit" class="btn mt-5 min-h-12 w-full sm:w-auto">
                <span wire:loading.remove wire:target="complete">Mark session complete</span>
                <span wire:loading wire:target="complete">Saving...</span>
            </button>
        </form>
    @endif
</div>
