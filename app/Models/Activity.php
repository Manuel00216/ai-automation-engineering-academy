<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['key', 'required', 'kind', 'checklist'])]
class Activity extends Model
{
    use FrozenOncePublished;

    protected function casts(): array
    {
        return ['required' => 'boolean', 'checklist' => 'array'];
    }

    protected function frozenThrough(): array
    {
        return ['lesson'];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
