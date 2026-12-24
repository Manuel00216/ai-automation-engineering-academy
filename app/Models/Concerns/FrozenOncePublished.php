<?php

namespace App\Models\Concerns;

use App\Exceptions\PublishedContentIsFrozen;

/**
 * The one place that refuses changes to published content (ADR-011, AC-E4).
 * The database cannot express the rule, so content must be written through
 * these models, never with a query-builder update or delete.
 */
trait FrozenOncePublished
{
    public static function bootFrozenOncePublished(): void
    {
        static::saving(function (self $model): void {
            // Repairing a resource's address is the one permitted change.
            if ($model->exists && $model->changesOnlyRepairableColumns()) {
                return;
            }

            $model->refuseIfPublished();
        });

        static::deleting(fn (self $model) => $model->refuseIfPublished());
    }

    /**
     * Names of the belongs-to relations that decide whether this row is frozen.
     *
     * @return list<string>
     */
    abstract protected function frozenThrough(): array;

    /**
     * @return list<string>
     */
    protected function repairableColumns(): array
    {
        return [];
    }

    public function isPublished(): bool
    {
        foreach ($this->frozenThrough() as $name) {
            if ($this->{$name}()->first()?->isPublished()) {
                return true;
            }
        }

        return false;
    }

    protected function changesOnlyRepairableColumns(): bool
    {
        $changed = array_diff(array_keys($this->getDirty()), ['updated_at']);

        return $changed !== [] && array_diff($changed, $this->repairableColumns()) === [];
    }

    protected function refuseIfPublished(): void
    {
        foreach ($this->frozenThrough() as $name) {
            $relation = $this->{$name}();
            $key = $relation->getForeignKeyName();

            // Check where the row is now and where it came from, so that a row
            // cannot be moved out of, or into, a published version.
            foreach (array_unique(array_filter([$this->getOriginal($key), $this->getAttribute($key)])) as $id) {
                if ($relation->getRelated()->newQuery()->find($id)?->isPublished()) {
                    throw PublishedContentIsFrozen::for($this);
                }
            }
        }
    }
}
