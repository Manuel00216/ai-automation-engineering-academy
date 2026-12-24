<?php

namespace App\Actions\Content;

use App\Content\ContentFolder;
use App\Content\CurriculumSnapshot;
use App\Exceptions\InvalidContent;
use App\Exceptions\PublishedContentIsFrozen;
use App\Models\CurriculumVersion;
use App\Models\Program;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Creates or refreshes a draft version from a content folder, all or nothing
 * (docs/BACKEND.md). Unchanged files change nothing, and a published version is
 * never changed (ADR-011).
 */
class ImportContent
{
    public const CREATED = 'created';

    public const UPDATED = 'updated';

    public const UNCHANGED = 'unchanged';

    public function __construct(private ContentFolder $folder) {}

    /**
     * @return array{outcome: string, version: CurriculumVersion, content: array<string, mixed>, repairedLinks: bool}
     *
     * @throws InvalidContent
     * @throws PublishedContentIsFrozen
     */
    public function handle(string $path): array
    {
        $content = $this->folder->read($path);

        return DB::transaction(function () use ($content) {
            $program = Program::firstOrCreate(
                ['key' => $content['program']['key']],
                ['title' => $content['program']['title']],
            );

            $version = $program->versions()->where('number', $content['version'])->lockForUpdate()->first();
            $repairedLinks = false;

            if ($version === null) {
                $outcome = self::CREATED;
                $version = $program->versions()->create(['number' => $content['version']]);
                $program->update(['title' => $content['program']['title']]);
                $this->write($version, $content);
            } else {
                $stored = CurriculumSnapshot::of($version);

                if ($this->same($stored, $content)) {
                    $outcome = self::UNCHANGED;
                } elseif (! $version->isPublished()) {
                    $outcome = self::UPDATED;
                    $program->update(['title' => $content['program']['title']]);
                    $this->clear($version);
                    $this->write($version, $content);
                } elseif ($this->same($this->withoutLinks($stored), $this->withoutLinks($content))) {
                    // A link repaired after publishing (AC-E5) is not a change
                    // to the files, and an import never changes it back.
                    $outcome = self::UNCHANGED;
                    $repairedLinks = true;
                } else {
                    throw new PublishedContentIsFrozen(sprintf(
                        'Version %s is published and cannot change. Different in the files: %s. '
                        .'Give the files a new version number.',
                        $version->number,
                        implode(', ', $this->differences($this->withoutLinks($stored), $this->withoutLinks($content))),
                    ));
                }
            }

            return compact('outcome', 'version', 'content', 'repairedLinks');
        });
    }

    /**
     * @param  array<string, mixed>  $content
     */
    private function write(CurriculumVersion $version, array $content): void
    {
        $lessons = [];

        foreach ($content['courses'] as $courseData) {
            $course = $version->courses()->create(Arr::except($courseData, 'modules'));

            foreach ($courseData['modules'] as $moduleData) {
                $module = $course->modules()->create(Arr::except($moduleData, 'lessons'));

                foreach ($moduleData['lessons'] as $data) {
                    $lesson = $module->lessons()->create([
                        ...Arr::except($data, ['recommended', 'activities', 'resources']),
                        'recommended_lesson_id' => $data['recommended'] ? $lessons[$data['recommended']]->id : null,
                    ]);

                    foreach ($data['activities'] as $activity) {
                        $lesson->activities()->create($activity);
                    }

                    foreach ($data['resources'] as $resource) {
                        $lesson->resources()->create($resource);
                    }

                    $lessons[$lesson->key] = $lesson;
                }
            }
        }

        foreach ($content['projects'] as $data) {
            $project = $version->projects()->create(Arr::except($data, ['criteria', 'cases', 'files']));

            foreach ($data['criteria'] as $criterion) {
                $project->criteria()->create($criterion);
            }

            foreach ($data['cases'] as $case) {
                $project->cases()->create($case);
            }

            foreach ($data['files'] as $file) {
                $project->files()->create($file);
            }
        }

        foreach ($content['prompts'] as $data) {
            $prompt = $lessons[$data['lesson']]->selfCheckPrompts()->make(Arr::except($data, 'lesson'));
            $prompt->version()->associate($version)->save();
        }
    }

    /**
     * Empties a draft. No learner can have used one: enrolling pins a published
     * version. The database removes everything under the rows deleted here.
     */
    private function clear(CurriculumVersion $version): void
    {
        $version->selfCheckPrompts->each->delete();
        $version->projects->each->delete();
        $version->courses->each->delete();
    }

    /** Compares content, ignoring the order of named fields (MySQL reorders JSON). */
    private function same(mixed $first, mixed $second): bool
    {
        return $this->canonical($first) === $this->canonical($second);
    }

    private function canonical(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (! array_is_list($value)) {
            ksort($value);
        }

        return array_map($this->canonical(...), $value);
    }

    /**
     * @param  array<string, mixed>  $content
     * @return array<string, mixed>
     */
    private function withoutLinks(array $content): array
    {
        foreach ($content['courses'] as &$course) {
            foreach ($course['modules'] as &$module) {
                foreach ($module['lessons'] as &$lesson) {
                    foreach ($lesson['resources'] as &$resource) {
                        unset($resource['url']);
                    }
                }
            }
        }

        return $content;
    }

    /**
     * Names of the parts that differ, for the refusal message.
     *
     * @param  array<string, mixed>  $stored
     * @param  array<string, mixed>  $wanted
     * @return list<string>
     */
    private function differences(array $stored, array $wanted): array
    {
        $parts = function (array $content): array {
            $parts = ['the program' => $content['program'], 'the self-check' => $content['prompts']];

            foreach ($content['courses'] as $course) {
                $parts["course {$course['key']}"] = array_diff_key($course, ['modules' => true]);

                foreach ($course['modules'] as $module) {
                    $parts["module {$module['key']}"] = array_diff_key($module, ['lessons' => true]);

                    foreach ($module['lessons'] as $lesson) {
                        $parts[$lesson['key']] = $lesson;
                    }
                }
            }

            foreach ($content['projects'] as $project) {
                $parts["project {$project['key']}"] = $project;
            }

            return $parts;
        };

        $before = $parts($stored);
        $after = $parts($wanted);

        return array_values(array_filter(
            array_keys($before + $after),
            fn (string $name) => ! $this->same($before[$name] ?? null, $after[$name] ?? null),
        ));
    }
}
