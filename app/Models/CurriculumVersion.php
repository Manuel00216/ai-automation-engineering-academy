<?php

namespace App\Models;

use App\Exceptions\PublishedContentIsFrozen;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// state, published_at and published_by are set only by publishing.
#[Fillable(['number'])]
class CurriculumVersion extends Model
{
    public const DRAFT = 'draft';

    public const PUBLISHED = 'published';

    protected $attributes = [
        'state' => self::DRAFT,
    ];

    protected static function booted(): void
    {
        // A published version is never edited or deleted. The draft-to-published
        // step passes because the stored state is still "draft" at that moment.
        $refuse = function (self $version): void {
            if ($version->getOriginal('state') === self::PUBLISHED) {
                throw PublishedContentIsFrozen::for($version);
            }
        };

        static::updating($refuse);
        static::deleting($refuse);
    }

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function isPublished(): bool
    {
        return $this->state === self::PUBLISHED;
    }

    /** The version a new learner starts on. */
    public static function latestPublished(): ?self
    {
        return self::query()
            ->where('state', self::PUBLISHED)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();
    }

    /** Whether the newest published version has this module, so pages can say it is open. */
    public static function hasPublishedModule(string $key): bool
    {
        return self::latestPublished()?->findModule($key) !== null;
    }

    /** The module with this key, such as "M01", if this version has one. */
    public function findModule(string $key): ?Module
    {
        return Module::query()
            ->where('key', $key)
            ->whereRelation('course', 'curriculum_version_id', $this->getKey())
            ->first();
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class)->orderBy('position');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function selfCheckPrompts(): HasMany
    {
        return $this->hasMany(SelfCheckPrompt::class)->orderBy('position');
    }
}
