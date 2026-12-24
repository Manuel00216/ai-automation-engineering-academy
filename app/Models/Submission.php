<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// state and checked_at are set only by the server's check (ADR-010).
#[Fillable(['project_id', 'revision', 'method', 'rows', 'limitation', 'content_hash', 'submitted_at'])]
class Submission extends Model
{
    public const SUBMITTED = 'submitted';

    public const SELF_CHECKED = 'self_checked';

    public const NEEDS_REVISION = 'needs_revision';

    public const AUTOMATICALLY_VALIDATED = 'automatically_validated';

    public $timestamps = false;

    protected $attributes = [
        'state' => self::SUBMITTED,
    ];

    protected function casts(): array
    {
        return ['rows' => 'array', 'submitted_at' => 'datetime', 'checked_at' => 'datetime'];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function checks(): HasMany
    {
        return $this->hasMany(SubmissionCheck::class);
    }
}
