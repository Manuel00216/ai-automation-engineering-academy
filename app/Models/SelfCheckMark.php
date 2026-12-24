<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['self_check_prompt_id', 'mark'])]
class SelfCheckMark extends Model
{
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(SelfCheckAttempt::class, 'self_check_attempt_id');
    }

    public function prompt(): BelongsTo
    {
        return $this->belongsTo(SelfCheckPrompt::class, 'self_check_prompt_id');
    }
}
