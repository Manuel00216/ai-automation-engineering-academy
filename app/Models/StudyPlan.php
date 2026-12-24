<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['number', 'start_date', 'weekdays'])]
class StudyPlan extends Model
{
    // A plan is never edited: a change makes the next one (ADR-025).
    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['start_date' => 'date', 'weekdays' => 'array'];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(PlannedSession::class)->orderBy('planned_date');
    }
}
