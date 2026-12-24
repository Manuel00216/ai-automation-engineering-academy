<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['key', 'name', 'check_type', 'position'])]
class ProjectCriterion extends Model
{
    use FrozenOncePublished;

    protected $table = 'project_criteria';

    protected function frozenThrough(): array
    {
        return ['project'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
