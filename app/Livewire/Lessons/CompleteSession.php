<?php

namespace App\Livewire\Lessons;

use App\Actions\Learning\CompleteActivity;
use App\Learning\Sessions;
use App\Models\Activity;
use App\Models\Enrollment;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * The finish box at the end of a session page (SC-L4). It shows the form until
 * the session is completed, and after that the saved answer, read only. The
 * draft of a half-written form is kept by the browser, not here.
 */
class CompleteSession extends Component
{
    #[Locked]
    public int $lessonId;

    /** Who the page was shown to. */
    #[Locked]
    public int $learnerId;

    /** @var list<string> */
    public array $ticked = [];

    public string $answer = '';

    public string $runChoice = '';

    public string $runNote = '';

    /** What the last save did: "saved", or "already" when it was done before. */
    #[Locked]
    public string $result = '';

    public function mount(int $lessonId): void
    {
        $this->lessonId = $lessonId;
        $this->learnerId = Auth::id();
    }

    /**
     * On a shared computer the sign-in can change under an open page. What one
     * learner typed there is never saved for another, and nothing of the other
     * learner's is sent to it.
     */
    public function hydrate(): void
    {
        abort_unless(Auth::id() === $this->learnerId, 403);
    }

    public function complete(CompleteActivity $complete): void
    {
        abort_unless(Auth::check(), 403);
        $this->resetValidation();

        $completion = $complete->handle(
            Auth::user(),
            $this->activity($this->lesson(Auth::user()->enrollments()->firstOrFail())),
            $this->ticked,
            $this->answer,
            $this->runChoice,
            $this->runNote,
        );

        $this->result = $completion->wasRecentlyCreated ? 'saved' : 'already';
        $this->reset('ticked', 'answer', 'runChoice', 'runNote');
    }

    public function render()
    {
        $enrollment = Auth::user()->enrollments()->firstOrFail();
        $lesson = $this->lesson($enrollment);
        $activity = $this->activity($lesson);
        $completion = $enrollment->completions()->where('activity_id', $activity->getKey())->first();

        $data = [
            'lesson' => $lesson,
            'activity' => $activity,
            'completion' => $completion,
            'learner' => Auth::user()->browserKey(),
        ];

        if ($completion) {
            $lessons = Sessions::of($enrollment->version);
            $completed = Sessions::completed($enrollment);

            $data += [
                'done' => count($completed),
                'total' => Sessions::requiredCount($lessons),
                'next' => $lessons->whereNotIn('id', $completed)->first(),
            ];
        }

        return view('livewire.lessons.complete-session', $data);
    }

    /** The session, looked for in the learner's own version only. */
    private function lesson(Enrollment $enrollment): Lesson
    {
        return Sessions::of($enrollment->version)->firstWhere('id', $this->lessonId)
            ?? throw (new ModelNotFoundException)->setModel(Lesson::class, [$this->lessonId]);
    }

    /** Each session has one required activity (ADR-015). */
    private function activity(Lesson $lesson): Activity
    {
        return $lesson->activities()->where('required', true)->sole();
    }
}
