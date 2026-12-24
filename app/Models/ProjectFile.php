<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['label', 'filename', 'content'])]
class ProjectFile extends Model
{
    use FrozenOncePublished;

    protected function frozenThrough(): array
    {
        return ['project'];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
