<?php

namespace App\Actions\Learning;

use App\Learning\Sessions;
use App\Models\Activity;
use App\Models\ActivityCompletion;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Saves that a learner completed an activity: every checklist item ticked and a
 * written answer (AC-L2), and for the setup session how it went (AC-L6). The
 * learner confirms these; nothing is checked for them. There is one completion
 * for each activity: a repeat returns the first one and changes nothing (AC-L3).
 */
class CompleteActivity
{
    public const ANSWER_LENGTH = 2000;

    public const NOTE_LENGTH = 500;

    /**
     * @throws ValidationException when something is missing; nothing is written.
     * @throws ModelNotFoundException when the activity is not in the learner's version.
     */
    public function handle(
        User $user,
        Activity $activity,
        mixed $ticked,
        mixed $answer,
        mixed $runChoice = null,
        mixed $runNote = null,
    ): ActivityCompletion {
        return DB::transaction(function () use ($user, $activity, $ticked, $answer, $runChoice, $runNote) {
            // Holding the enrollment makes two requests that arrive together
            // take turns. The unique key on completions backs this up.
            $enrollment = $user->enrollments()->lockForUpdate()->firstOrFail();

            // Only a session of the learner's own version can be completed.
            if (! Sessions::of($enrollment->version)->contains('id', $activity->lesson_id)) {
                throw (new ModelNotFoundException)->setModel(Activity::class, [$activity->getKey()]);
            }

            if ($first = $enrollment->completions()->where('activity_id', $activity->getKey())->first()) {
                return $first;
            }

            return $enrollment->completions()->create([
                'activity_id' => $activity->getKey(),
                'completed_at' => now(),
                ...$this->check($activity, $ticked, $answer, $runChoice, $runNote),
            ]);
        });
    }

    /**
     * The values to save. The error keys name the fields of the session page.
     *
     * @return array{review_answer: string, confirmed_checklist: list<string>, run_choice: ?string, run_note: ?string}
     *
     * @throws ValidationException
     */
    private function check(Activity $activity, mixed $ticked, mixed $answer, mixed $runChoice, mixed $runNote): array
    {
        $setup = $activity->kind === Activity::SETUP_CHOICE;
        $items = array_column($activity->checklist, 'key');
        $confirmed = array_values(array_intersect($items, array_filter((array) $ticked, 'is_string')));
        $answer = is_string($answer) ? trim($answer) : '';
        $note = is_string($runNote) ? trim($runNote) : '';

        // In the order the fields appear on the page.
        $problems = [];

        if ($setup && ! in_array($runChoice, [ActivityCompletion::LOCAL_RUN, ActivityCompletion::PAPER_FALLBACK], true)) {
            $problems['runChoice'] = 'Choose how the session went.';
        }

        if ($setup && $note === '') {
            $problems['runNote'] = match ($runChoice) {
                ActivityCompletion::LOCAL_RUN => 'Write a short description of your run.',
                ActivityCompletion::PAPER_FALLBACK => 'Write a short note about what failed.',
                default => 'Write a short note about your run, or about what failed.',
            };
        } elseif ($setup && mb_strlen($note) > self::NOTE_LENGTH) {
            $problems['runNote'] = 'Keep the note to '.number_format(self::NOTE_LENGTH).' characters or fewer.';
        }

        if (count($confirmed) < count($items)) {
            $problems['ticked'] = count($items) === 1
                ? 'Tick the box to confirm what you did.'
                : 'Tick every box to confirm what you did.';
        }

        if ($answer === '') {
            $problems['answer'] = 'Write an answer first.';
        } elseif (mb_strlen($answer) > self::ANSWER_LENGTH) {
            $problems['answer'] = 'Keep your answer to '.number_format(self::ANSWER_LENGTH).' characters or fewer.';
        }

        if ($problems !== []) {
            throw ValidationException::withMessages($problems);
        }

        return [
            'review_answer' => $answer,
            'confirmed_checklist' => $confirmed,
            'run_choice' => $setup ? $runChoice : null,
            'run_note' => $setup ? $note : null,
        ];
    }
}
