<?php

namespace App\Models;

use App\Models\Concerns\FrozenOncePublished;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['key', 'position', 'title', 'outcome', 'recommended_lesson_id', 'minutes_min', 'minutes_max', 'sections', 'review_prompt'])]
class Lesson extends Model
{
    use FrozenOncePublished;

    protected function casts(): array
    {
        return ['sections' => 'array'];
    }

    protected function frozenThrough(): array
    {
        return ['module'];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function recommendedLesson(): BelongsTo
    {
        return $this->belongsTo(self::class, 'recommended_lesson_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(LearningResource::class)->orderBy('position');
    }

    public function selfCheckPrompts(): HasMany
    {
        return $this->hasMany(SelfCheckPrompt::class)->orderBy('position');
    }
}
