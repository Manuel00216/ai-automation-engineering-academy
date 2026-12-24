<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'title', 'scope', 'brief', 'allowed_statuses', 'allowed_reasons'])]
class Project extends Model
{
    use FrozenOncePublished;

    protected function casts(): array
    {
        return ['allowed_statuses' => 'array', 'allowed_reasons' => 'array'];
    }

    protected function frozenThrough(): array
    {
        return ['version'];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(CurriculumVersion::class, 'curriculum_version_id');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(ProjectCriterion::class)->orderBy('position');
    }

    public function cases(): HasMany
    {
        return $this->hasMany(ProjectCase::class)->orderBy('position');
    }

    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class);
    }
}
