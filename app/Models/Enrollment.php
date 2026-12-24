<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// The owner (user_id) is set through the relation, never from input.
#[Fillable(['program_id', 'curriculum_version_id', 'enrolled_at'])]
class Enrollment extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['enrolled_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class, 'curriculum_version_id');
    }

    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class)->orderBy('number');
    }

    public function completions(): HasMany
    {
        return $this->hasMany(ActivityCompletion::class);
    }

    public function submissionDrafts(): HasMany
    {
        return $this->hasMany(SubmissionDraft::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function criterionSelfChecks(): HasMany
    {
        return $this->hasMany(CriterionSelfCheck::class);
    }

    public function selfCheckAttempts(): HasMany
    {
        return $this->hasMany(SelfCheckAttempt::class);
    }
}
