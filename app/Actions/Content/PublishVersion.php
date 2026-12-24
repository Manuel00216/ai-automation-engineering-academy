<?php

namespace App\Actions\Content;

use App\Models\AuditLog;
use App\Models\CurriculumVersion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Publishes a draft and records who did it (AC-E3). From then on its content is
 * frozen (ADR-011). There is no way back.
 */
class PublishVersion
{
    /**
     * @param  User|null  $by  Empty for the console command.
     * @return bool False when the version was already published.
     */
    public function handle(CurriculumVersion $version, ?User $by = null): bool
    {
        return DB::transaction(function () use ($version, $by) {
            $version = CurriculumVersion::whereKey($version->getKey())->lockForUpdate()->sole();

            if ($version->isPublished()) {
                return false;
            }

            $version->forceFill([
                'state' => CurriculumVersion::PUBLISHED,
                'published_at' => now(),
                'published_by' => $by?->getKey(),
            ])->save();

            AuditLog::create([
                'actor_id' => $by?->getKey(),
                'action' => 'content.published',
                'subject_type' => $version->getMorphClass(),
                'subject_id' => $version->getKey(),
                'old_values' => ['state' => CurriculumVersion::DRAFT],
                'new_values' => ['state' => CurriculumVersion::PUBLISHED, 'number' => $version->number],
            ]);

            return true;
        });
    }
}
