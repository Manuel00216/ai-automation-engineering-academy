<?php

namespace App\Content;

use App\Models\Course;
use App\Models\CurriculumVersion;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Project;
use App\Models\SelfCheckPrompt;

/** What a version holds in the database, in the shape ContentFolder reads. */
class CurriculumSnapshot
{
    /**
     * @return array<string, mixed>
     */
    public static function of(CurriculumVersion $version): array
    {
        $version->load([
            'program',
            'courses.modules.lessons.activities',
            'courses.modules.lessons.resources',
            'courses.modules.lessons.recommendedLesson',
            'projects' => fn ($query) => $query->orderBy('id'),
            'projects.criteria',
            'projects.cases',
            'projects.files' => fn ($query) => $query->orderBy('id'),
            'selfCheckPrompts.lesson',
        ]);

        return [
            'program' => $version->program->only('key', 'title'),
            'version' => $version->number,
            'courses' => $version->courses->map(fn (Course $course) => [
                ...$course->only('key', 'title', 'position'),
                'modules' => $course->modules->map(fn (Module $module) => [
                    ...$module->only('key', 'title', 'position'),
                    'lessons' => $module->lessons->map(self::lesson(...))->all(),
                ])->all(),
            ])->all(),
            'projects' => $version->projects->map(fn (Project $project) => [
                ...$project->only('key', 'title', 'scope', 'brief', 'allowed_statuses', 'allowed_reasons'),
                'criteria' => $project->criteria->map->only('key', 'name', 'check_type', 'position')->all(),
                'cases' => $project->cases->map->only('case_key', 'expected_status', 'expected_reason', 'position')->all(),
                'files' => $project->files->map->only('label', 'filename', 'content')->all(),
            ])->all(),
            'prompts' => $version->selfCheckPrompts->map(fn (SelfCheckPrompt $prompt) => [
                'lesson' => $prompt->lesson->key,
                ...$prompt->only('position', 'prompt', 'explanation'),
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson(Lesson $lesson): array
    {
        return [
            ...$lesson->only('key', 'position', 'title', 'outcome'),
            'recommended' => $lesson->recommendedLesson?->key,
            ...$lesson->only('minutes_min', 'minutes_max', 'sections', 'review_prompt'),
            'activities' => $lesson->activities->sortBy('id')->values()
                ->map->only('key', 'required', 'kind', 'checklist')->all(),
            'resources' => $lesson->resources->map->only('role', 'title', 'url', 'access_label', 'position')->all(),
        ];
    }
}
