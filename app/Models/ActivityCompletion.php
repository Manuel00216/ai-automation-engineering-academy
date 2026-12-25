<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['activity_id', 'completed_at', 'review_answer', 'confirmed_checklist', 'run_choice', 'run_note'])]
class ActivityCompletion extends Model
{
    /** How the setup session went (AC-L6): run_choice holds one of these. */
    public const LOCAL_RUN = 'local_run';

    public const PAPER_FALLBACK = 'paper_fallback';

    public $timestamps = false;

    protected function casts(): array
    {
        return ['completed_at' => 'datetime', 'confirmed_checklist' => 'array'];
    }

    /** The day it was saved, in the study time zone (AC-M7). */
    public function completedOn(): string
    {
        return $this->completed_at->copy()->setTimezone(config('app.study_timezone'))->toDateString();
    }

    /**
     * What the completion rests on. The learner said so; nothing was checked,
     * and the paper path is never called a run (AC-L6).
     */
    public function label(): string
    {
        return match ($this->run_choice) {
            self::LOCAL_RUN => 'Self-checked, local run',
            self::PAPER_FALLBACK => 'Self-checked, paper fallback (setup failure)',
            default => 'Self-checked',
        };
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
