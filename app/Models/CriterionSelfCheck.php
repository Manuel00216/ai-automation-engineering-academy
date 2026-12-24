<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_criterion_id', 'checked', 'note'])]
class CriterionSelfCheck extends Model
{
    protected function casts(): array
    {
        return ['checked' => 'boolean'];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(ProjectCriterion::class, 'project_criterion_id');
    }
}
