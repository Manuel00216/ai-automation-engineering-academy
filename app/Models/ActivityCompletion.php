<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['activity_id', 'completed_at', 'review_answer', 'confirmed_checklist', 'run_choice', 'run_note'])]
class ActivityCompletion extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['completed_at' => 'datetime', 'confirmed_checklist' => 'array'];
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
