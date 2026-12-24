<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['case_key', 'expected_status', 'expected_reason', 'reported_status', 'reported_reason', 'matches'])]
class SubmissionCheck extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return ['matches' => 'boolean'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }
}
