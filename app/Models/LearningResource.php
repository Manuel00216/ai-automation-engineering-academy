<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A lesson's source link. Named so as not to use the reserved word "Resource". */
#[Fillable(['role', 'title', 'url', 'access_label', 'position'])]
class LearningResource extends Model
{
    use FrozenOncePublished;

    protected $table = 'resources';

    protected function frozenThrough(): array
    {
        return ['lesson'];
    }

    protected function repairableColumns(): array
    {
        return ['url'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
